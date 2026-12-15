// Real compiled components, intercepted visits only. Run with --workflow manual|result|planner|turn|setup|confirm.
import { fixture, routes } from './frontend-lab-fixtures.mjs';

export const task = process.argv[process.argv.indexOf('--workflow') + 1];
import { cockpit } from './frontend-lab-career.mjs';

const corrections = {turn:'Career/TurnEdit',setup:'Career/Snapshot/Setup',confirm:'Career/Snapshot/Review'};
export function prepare(pages) {
    if (Object.hasOwn(corrections,task)) {
        const key = corrections[task];
        routes[key] = pages[key];
        pages[corrections.turn][1].turn.energy_state = 'unknown';
        pages[corrections.turn][1].energy_states = ['unknown','exact','band'];
        Object.assign(pages[corrections.setup][1],{
            roster:[{umamusumeId:1,trainee:'Fixture',traineeJa:null,cards:[]}],
            scenarios:{ura_finale:'URA Finale'}, years:[{value:1,label:'Junior'}], phases:[{value:'Early',label:'Early'}],
            draft:{umamusume_id:1,scenario:'ura_finale',career_year:1,career_month:7,career_phase:'Early'},
        });
        routes[corrections.confirm] = pages[corrections.confirm];
        routes['Career/Cockpit'] = ['/training-runs/1/cockpit',cockpit()];
        Object.assign(routes['Career/Cockpit'][1].run,{umamusume_id:1,scenario:'ura_finale'});
        Object.assign(pages[corrections.confirm][1].fields[0],{value:0,state:'known',state_label:'Known',display:'0'});
        Object.assign(pages[corrections.confirm][1],{has_draft:true,payload:{
            ...pages[corrections.setup][1].draft,
            speed:0,field_states:{speed:'known',wit:'unknown'},notes:'Fixture note',
        }});
        return key;
    }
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
    if (Object.hasOwn(corrections,task)) return correctionProbe({page,component,mode,theme,url,origin,issues,output,name,errors});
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

async function correctionProbe({page,component,mode,theme,url,origin,issues,output,name,errors}) {
    const checks = [];
    page.setDefaultTimeout(5000);
    const turn = task === 'turn', review = task === 'confirm';
    const label = turn ? 'Save correction' : review ? 'Record snapshot' : 'Review snapshot';
    const endpoint = origin + '/fixture';
    const frames = () => page.evaluate(() => new Promise(done => requestAnimationFrame(() => requestAnimationFrame(done))));
    for (const step of ['first','second','disconnect','cancel','contradiction','mismatch',...(review ? ['missing','changed'] : []),'confirmed']) {
        if (!['first','second'].includes(step)) await page.goto(origin + url);
        const button = await page.getByRole('button',{name:label,exact:true}).elementHandle();
        const field = page.locator(turn ? '#sp' : '#snapshot-speed');
        if (step !== 'second') {
            if (review) {
                if (await button.isEnabled()) issues.push('missing acknowledgement gate');
                await page.locator('#snapshot-acknowledged').check();
            }
            else await field.fill('0');
            if (!turn && !review) {
                await page.locator('#snapshot-unknown-wit').check();
                await page.locator('#snapshot-notes').fill('Fixture note');
            }
        }
        console.log(name,step);
        const gate = Promise.withResolvers(), writes = [];
        await page.route(endpoint,async route => {
            const req = route.request(), body = req.postDataJSON();
            writes.push({method:req.method(),body});
            await gate.promise;
            if (step === 'disconnect' || step === 'cancel') return route.abort('connectionreset');
            const props = structuredClone(fixture(component,mode,theme,null,url));
            if (step === 'changed') {
                props.errors.speed = 'Check speed';
                props.payload.speed = 10;
                Object.assign(props.fields[0],{value:10,display:'10'});
            }
            if (step === 'first' || step === 'second') props.errors.speed = 'Check speed ' + step;
            if (['contradiction','mismatch','missing','confirmed'].includes(step)) {
                if (turn) {
                    props.flash.status = 'Turn 1 updated.';
                    if (step === 'contradiction') props.run.id = 91;
                    if (step === 'mismatch') props.flash.error = 'Fixture error';
                } else if (step !== 'contradiction') {
                    const target = review ? 'Career/Cockpit' : 'Career/Snapshot/Review';
                    const next = structuredClone(fixture(target,mode,theme,null,routes[target][0]));
                    if (review) next.flash.status = step==='missing'?null:'Snapshot recorded.';
                    else Object.assign(next,{payload:structuredClone(body),has_draft:true});
                    if(step==='mismatch') {
                        if(review) next.run.umamusume_id=2;
                        else next.payload.speed=null;
                    }
                    return route.fulfill({headers:{'X-Inertia':'true'},json:{component:target,props:next,url:routes[target][0],version:'lab'}});
                } else props.flash.status = 'Snapshot recorded.';
            }
            return route.fulfill({headers:{'X-Inertia':'true'},json:{component,props,url,version:'lab'}});
        });
        try {
            await page.evaluate(()=>{window.finished=false;document.addEventListener('inertia:finish',e=>{window.cancelled=e.detail.visit.cancelled;window.finished=true},{once:true});});
            await Promise.all([page.waitForRequest(endpoint),button.press('Enter')]);
            await frames();
            if (review) await button.evaluate(b=>b.dispatchEvent(new MouseEvent('click',{bubbles:true})));
            else await button.evaluate(b=>b.form.requestSubmit());
            await frames();
            if (step==='cancel') await page.evaluate(()=>document.querySelector('#app').__vue_app__.config.globalProperties.$inertia.cancelAll());
        } finally { gate.resolve(); }
        await page.waitForFunction(()=>window.finished);
        await frames();
        await page.unroute(endpoint);
        const data=writes[0].body;
        if(writes.length!==1 || writes[0].method!==(turn?'PUT':'POST')) issues.push(step+' duplicate or wrong verb');
        if(turn ? data.sp!==0 || data.fans!==null : String(data.speed)!=='0' || data.field_states.wit!=='unknown' ||
            data.field_states.speed!=='known' || data.notes!=='Fixture note') issues.push(step+' changed payload');
        const alert = await page.locator('[role=alert]:focus').allTextContents();
        const flash = await page.getByText(/^(Snapshot recorded\.|Turn 1 updated\.|Saved\.)$/).count();
        const result = await page.evaluate(()=>document.querySelector('#app').__vue_app__.config.globalProperties.$page.component);
        const cancelled=await page.evaluate(()=>window.cancelled);
        if(step==='cancel' && !cancelled) issues.push('cancellation not observed');
        checks.push({step,writes,alert,flash,result,cancelled});
        if(step==='changed') {
            if (!alert.join(' ').includes('draft changed') || await page.locator('#snapshot-acknowledged').isChecked()
                || await button.isEnabled()) issues.push('changed draft accepted');
            continue;
        }
        if(!turn && ['mismatch','missing'].includes(step)) {
            if(!review) await page.locator('#snapshot-acknowledged').check();
            if(flash || !(await page.getByText(/not confirmed/).count()) ||
                (!review && await page.getByRole('button',{name:'Record snapshot'}).isEnabled())) issues.push('contradictory destination');
            continue;
        }
        if (step === 'confirmed') {
            if ((turn || review) && !(await page.getByText(turn?'Turn 1 updated.':'Snapshot recorded.',{exact:true}).isVisible())) issues.push('missing receipt');
            if (!turn && !review && !(await page.locator('#snapshot-acknowledged').isEnabled())) issues.push('missing draft');
            if (turn ? !flash || await button.isEnabled() : result!==(review?'Career/Cockpit':'Career/Snapshot/Review')) issues.push('unexpected destination or receipt');
        } else {
            const refused = ['first','second'].includes(step);
            if (flash || !alert.join(' ').includes(refused?'Check speed '+step:'not confirmed')) issues.push(step+' feedback');
            if (!review && await field.inputValue()!=='0') issues.push(step+' draft');
            if (!refused && review && await page.locator('#snapshot-acknowledged').isChecked()) issues.push('stale acknowledgement');
            if (!refused && (turn || review) && await button.isEnabled()) issues.push(step+' unsafe retry');
        }
        if (step==='disconnect') {
            const n=errors.indexOf('Failed to load resource: net::ERR_CONNECTION_RESET');
            if(n<0) issues.push('expected disconnect'); else errors.splice(n,1);
            await page.screenshot({path:output+'/'+name+'-disconnect.png'});
        }
    }
    return checks;
}
