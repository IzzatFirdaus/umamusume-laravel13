// Real compiled components, intercepted visits only. Run with --workflow manual|result|planner.
import { fixture, routes } from './frontend-lab-fixtures.mjs';

export const task = process.argv[process.argv.indexOf('--workflow') + 1];
export function prepare(pages) {
    const component = task === 'planner' ? 'Career/RacePlanner' : 'Career/RaceDecision';
    const data = pages['Career/RaceDecision'][1];
    data.entry.action = '/fixture/race';
    data.manual_defaults = { month:'3', half:'Early', tier:'', status:'Completed' };
    data.race_statuses = ['NotOffered','Skipped','Entered','Completed'];
    const races = Array.from({length:5}, (_,i) => ({
        ...data.races[0], id:i+1, title:'Fixture Mile '+(i+1), is_mandatory:false,
        comparison:[{key:'fans',label:'Fans',value:null,title:'Unavailable'}], alignment:[],
    }));
    data.races = races.slice(0,2);
    const planner = pages['Career/RacePlanner'][1];
    planner.nextTurn = data.nextTurn;
    planner.comparison.rows = [{key:'fans',label:'Fans'}];
    planner.groups = Object.fromEntries(['mandatory','upcoming','optional','rival'].map(key => {
        const rows = key === 'optional' ? races : [];
        return [key,{key,label:key,definition:'Fixture calendar',races:rows,total:rows.length,
            truncated:null,empty:rows.length ? null : 'None'}];
    }));
    if (!['planner','manual','result'].includes(task)) throw Error('Unknown workflow');
    routes[component] = pages[component];
    return component;
}

export async function probe({page,component,mode,theme,url,origin,issues,output,name,errors}) {
    const checks = [];
    const propsFor = () => structuredClone(fixture(component,mode,theme,null,url));
    const reply = (route,props) => route.fulfill({headers:{'X-Inertia':'true'},json:{component,props,url,version:'lab'}});
    const capture = step => page.screenshot({path:output+'/'+task+'-'+name+'-'+step+'.png'});
    page.setDefaultTimeout(4000);
    if (task === 'planner') {
        const actions = page.getByRole('button',{name:/Compare/});
        for (let i=0;i<4;i++) await actions.nth(i).press('Enter');
        for (const remove of [true,false]) {
            const props = propsFor();
            if (remove) props.groups.optional.races.shift();
            await page.route(origin+url,route=>reply(route,props),{times:1});
            await page.evaluate(() => new Promise(resolve => {
                document.querySelector('#app').__vue_app__.config.globalProperties.$inertia.reload({onFinish:()=>resolve()});
            }));
            const states = await actions.evaluateAll(nodes=>nodes.map(n=>[n.innerText,n.disabled,n.getAttribute('aria-pressed')]));
            checks.push({remove,states});
            if (states.length !== (remove?4:5) || states.at(-1)[1] || states.filter(s=>s[2]==='true').length!==3 ||
                (!remove && states[0][2]!=='false')) issues.push('stale comparison '+remove);
        }
        await actions.last().press('Enter');
        if (!await page.locator('#compare-limit-hint').count()) issues.push('missing limit');
        await capture('comparison');
        await page.getByRole('button',{name:'Clear selection'}).press('Enter');
        if (await page.locator('tr.is-current').count()) issues.push('clear selection');
        return checks;
    }
    const manual = task==='manual';
    const summary = page.locator('summary').filter({hasText:manual?'Race not on the calendar':'Record the result'});
    await summary.press('Enter');
    const form = summary.locator('..').locator('form');
    const placement = form.locator('input[name=placement]');
    const button = form.locator('button[type=submit]');
    if (manual) await form.locator('input[name=title]').fill('Fixture Spring');
    await placement.fill('11');
    if (!manual) {
        await page.getByText('Fixture Mile 2',{exact:true}).first().click();
        if (await placement.inputValue()!=='') issues.push('placement followed selection');
        await page.getByText('Fixture Mile 1',{exact:true}).first().click();
        if (await placement.inputValue()!=='11') issues.push('lost original placement');
    }
    const writes = [];
    for (const [i,step] of ['first','second','contradiction','disconnect','confirmed'].entries()) {
        const gate = Promise.withResolvers();
        await page.route(origin+'/fixture/race',async route=>{
            const request=route.request(), data=request.postDataJSON();
            writes.push(data);
            await gate.promise;
            if(step==='disconnect') return route.abort('connectionreset');
            const props=propsFor();
            if(i<2) props.errors.placement='Check placement '+step;
            if(step==='contradiction') {
                props.flash.status='Race recorded.';
                Object.assign(props.races[0],{status:'Completed',placement:'11.5'});
            }
            if(step==='confirmed') {
                props.flash.status='Race recorded.';
                if(manual) props.manual_slots.push({id:99,title:'Fixture Spring'});
                else Object.assign(props.races[0],{status:'Completed',placement:'11th'});
            }
            return reply(route,props);
        });
        try {
            await Promise.all([page.waitForRequest(r=>r.method()==='POST'),button.press('Enter')]);
            await page.waitForFunction(el=>el.disabled,await button.elementHandle());
            await form.evaluate(f=>f.requestSubmit());
            await page.evaluate(()=>new Promise(done=>requestAnimationFrame(()=>requestAnimationFrame(done))));
            if (step==='contradiction') await summary.press('Enter');
        } finally { gate.resolve(); }
        await page.waitForFunction(el=>!el.disabled,await button.elementHandle());
        await page.evaluate(()=>new Promise(done=>requestAnimationFrame(()=>requestAnimationFrame(done))));
        await page.unroute(origin+'/fixture/race');
        const current = writes.at(-1);
        if (writes.length!==i+1 || Number(current.placement)!==11 || current.status!=='Completed' ||
            (manual ? current.title!=='Fixture Spring' || current.entry_mode!=='manual' : current.race_catalog_slot_id!=='1'))
            issues.push(step+' payload or duplicate');
        const message=await form.locator('[role=alert]:focus').evaluateAll(nodes=>nodes.map(el=>{
            const r=el.getBoundingClientRect();
            return [el.innerText,el.contains(document.elementFromPoint(r.left+r.width/2,r.top+r.height/2))];
        }));
        if (step==='contradiction' && await page.getByText('Race recorded.',{exact:true}).count())
            issues.push('contradictory success flash');
        const value=await placement.inputValue();
        checks.push({step,message,value,writes:writes.length,current});
        if(step==='confirmed') {
            if (value!=='' || message.length) issues.push('confirmation');
        } else if (value!=='11' || !message[0]?.[1] || !message[0][0].includes(i<2?'Check placement '+step:'not confirmed'))
            issues.push(step+' feedback or draft');
        if(step==='disconnect') {
            const n=errors.indexOf('Failed to load resource: net::ERR_CONNECTION_RESET');
            if(n<0) issues.push('missing disconnect'); else errors.splice(n,1);
            await capture(step);
            if (!manual) {
                for (const race of [2,1]) await page.getByRole('button',{name:'Fixture Mile '+race,exact:true}).press('Enter');
                if (!await form.getByText(/not confirmed/).count() || await placement.inputValue()!=='11')
                    issues.push('lost interruption on reselection');
            }
        }
    }
    if (!manual) {
        await placement.fill('9');
        const props=propsFor();
        props.races.shift();
        props.flash.status='Race recorded.';
        await page.route(origin+'/fixture/race',route=>reply(route,props),{times:1});
        await button.press('Enter');
        await page.locator('[role=alert]:focus').filter({hasText:'Placement entered 9'}).waitFor();
        checks.push({withdrawn:true});
    }
    return checks;
}
