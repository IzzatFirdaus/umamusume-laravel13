import { rescueFixture, retryPerformance } from './frontend-rescue.mjs';
import {records, prepareRecords, recordProbe} from './frontend-records.mjs';
import {captureStep} from './frontend-capture.mjs';
import {runInputs,prepareRunInputs,runInputProbe} from './frontend-run-input.mjs';
import {teamAddProbe} from './frontend-team-add.mjs';
import {tableTasks, prepareTables, tableProbe} from './frontend-tables.mjs';
import { prepareHistory, probeHistory } from "./frontend-history.mjs";
import { prepareHelp, helpProbe } from "./frontend-help.mjs";
import { preparePaging, pagingProbe } from "./frontend-paging.mjs";
import {prepareTeam,teamProbe} from './frontend-team.mjs';
import {prepareUnity,unityProbe} from './frontend-team-unity.mjs';
import {creation,prepareCreation,creationProbe} from "./frontend-creation.mjs";
import { transfers, prepareTransfers, transferProbe } from './frontend-transfers.mjs';
import { lifecycle, prepareLifecycle, lifecycleProbe } from './frontend-lifecycle.mjs';
import { prepareReview, reviewProbe, reviews } from './frontend-review.mjs';
// Real compiled components, intercepted visits only. Run with --workflow manual|result|planner|turn|setup|confirm|legacy|veterans|builder|ledger|catalog|support|skill.
import { fixture, routes } from './frontend-lab-fixtures.mjs';

export const task = process.argv[process.argv.indexOf('--workflow') + 1];
import { cockpit } from './frontend-lab-career.mjs';
import { prepareReference, referenceProbe, references } from './frontend-reference.mjs';

const corrections = {turn:'Career/TurnEdit',setup:'Career/Snapshot/Setup',confirm:'Career/Snapshot/Review'};
export function prepare(pages) {
    if (task === 'retry-performance' || task === 'load-performance') return rescueFixture();
    if (records.includes(task)) return prepareRecords(task,pages);
    if (runInputs.includes(task)) return prepareRunInputs(task,pages);
    if(tableTasks.includes(task)) return prepareTables(pages,task);
    if (creation.includes(task)) return prepareCreation(task,pages);
    if(task==='unity-siblings') return prepareUnity(pages);
    if(task.startsWith('team-')) return prepareTeam(pages);
    if (task.startsWith("page-")) return preparePaging(pages, task);
    if(task==="help-ledger") return prepareHelp(pages);
    if(task.startsWith("history")) return prepareHistory(pages,task);
    if (transfers.includes(task)) return prepareTransfers(task,pages);
    if (lifecycle.includes(task)) return prepareLifecycle(task,pages);
    if (reviews.includes(task)) return prepareReview(pages,task);
    if (Object.hasOwn(references,task)) return prepareReference(pages,task);
    if(task==='builder'||task==='builder-clear') {
        const key='Legacy/Builder';
        routes[key]=pages[key];
        const props=routes[key][1];
        props.roster=[{id:71,name:'First candidate'},{id:72,name:'Second candidate'}];
        props.sparkKinds={blue:'Blue'};
        props.sparkTargets.Stat=['Speed','Power'];
        props.hasSelection=true;
        props.graph.parents=['A','B'].map((letter,i)=>({
            slot:'parent_'+letter.toLowerCase(),label:'Parent '+letter,assigned:null,
            name:i?'Archived candidate':null,rank:null,rank_letter:null,rank_label:'Rank not recorded',is_guest:false,
            ancestors:[1,2].map(n=>({slot:letter+n,name:null,label:null,rank:null,rank_letter:null,
                rank_label:'Rank not recorded',sparks:[],sparks_label:'Not recorded'})),
            sparks:i?[]:['Speed','Power'].map(target=>({kind:'blue',kind_label:'Blue',target,stars:2})),
            spark_counts:[],pick:i?null:1,probability:{value:null,title:'Unknown'},
        }));
        return key;
    }
    if (task === 'legacy') {
        const key = 'Legacy/Compare';
        const comparable = [11,12,13,14,15].map(id=>({id,label:'Run '+id}));
        const columns = comparable.slice(0,2).map(({id})=>({
            veteran_id:null, run_id:id, trainee:'Fixture', tags:[], notes:null, hasSelection:true,
            caps:[{stat:'speed',label:'Speed',value:null,note:null}],
            graph:{trainee:{name:'Fixture'},parents:[{
                slot:'parent_a',label:'Parent A',name:'Shared',rank:null,is_guest:id===11,
                ancestors:[{slot:'a',name:'Ancestor '+id}], sparks:[{kind:'Stat',kind_label:'Stat',target:'Speed',stars:2}],
                spark_counts:[{kind:'Stat',kind_label:'Stat',count:1}],probability:{value:null,title:'Unknown'},
            },{
                slot:'parent_b',label:'Parent B',name:'Second',rank:null,is_guest:id===12,
                ancestors:[],sparks:[],spark_counts:[],probability:{value:null,title:'Unknown'},
            }]},
        }));
        routes[key]=['/legacy/compare?runs%5B0%5D=11&runs%5B1%5D=12',
            {...pages[key][1],maxRuns:4,comparable:comparable.slice(1),columns,sparkKinds:{Stat:'Stat'}}];
        return key;
    }
    if (task === 'veterans') {
        const key='Veterans/Index', props=routes[key][1];
        const data=[21,22,23,24,25,26,27].map(id=>({
            id,run_id:id+100,label:'Career '+id,trainee:'Fixture '+id,scenario_label:'URA Finale',status_label:'Completed',
            tags:['Fixture'],veteran_url:'/veterans/'+id,portrait_url:null,saved_at:null,blue:0,pink:1,unique:0,
            used_as_parent_count:0,transfer_url:null,
        }));
        routes['Veterans/Compare']=['/veterans/compare',pages['Veterans/Compare'][1]];
        props.compare_max=6;
        props.totalCount=data.length+1;
        props.veterans={...props.veterans,data,total:data.length+1,from:1,to:data.length,current_page:1,last_page:2,per_page:data.length};
        return key;
    }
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
        Object.assign(pages[corrections.confirm][1].fields[0],{value:0,state:'known',state_label:'Known',display:'Known · Speed 0'});
        pages[corrections.confirm][1].fields.push(
            {key:'wit',label:'Wit',state:'unknown',state_label:'Unknown',value:null,display:'Unknown · Wit'},
            {key:'guts',label:'Guts',state:'not_provided',state_label:'Not provided',value:null,display:'Not provided · Guts'},
        );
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
    if (task === 'retry-performance') return retryPerformance({page,component,url,origin,issues,output,name});
    if (records.includes(task)) return recordProbe({task,page,origin,issues,output,name});
    if (runInputs.includes(task)) return runInputProbe({task,page,component,mode,theme,url,origin,issues,output,name,errors});
    if (creation.includes(task)) return creationProbe({task,page,component,mode,theme,url,origin,issues,output,name,errors});
    if(task==='unity-siblings') return unityProbe({task,page,component,mode,theme,url,origin,issues,output,name,errors});
    if(tableTasks.includes(task)) return tableProbe({task,page,issues,output,name});
    if(task.startsWith('team-add-')) return teamAddProbe({task,page,component,mode,theme,url,origin,issues,output,name,errors});
    if(task.startsWith('team-')) return teamProbe({task,page,component,mode,theme,url,origin,issues,output,name,errors});
    if (task.startsWith("page-")) return pagingProbe({page,component,mode,theme,url,origin,issues,output,name});
    if(task==="help-ledger") return helpProbe({page,mode,theme,origin,issues,name,output});
    if(task.startsWith("history")) return probeHistory({page,component,issues,output,name});
    if (transfers.includes(task)) return transferProbe({task,page,component,mode,theme,url,origin,issues,output,name,errors});
    if (lifecycle.includes(task)) return lifecycleProbe({task,page,component,mode,theme,url,origin,issues,output,name,errors});
    if (reviews.includes(task)) return reviewProbe({task,page,component,mode,theme,url,origin,issues,output,name,errors});
    if (Object.hasOwn(references,task)) return referenceProbe({page,component,mode,theme,origin,issues,name,output});
    if(task==='builder'||task==='builder-clear') return builderProbe(page,issues,output,name,origin);
    if (task==='legacy'||task==='veterans') return comparisonProbe({page,component,mode,theme,url,origin,issues,output,name});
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
    for (const [i,step] of ['first','second','contradiction','disconnect',...(manual ? [] : ['wrong-suffix']),'confirmed'].entries()) {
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
            if (step==='wrong-suffix') {
                props.flash.status='Race recorded.';
                Object.assign(props.races[0],{status:'Completed',placement:'11st'});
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
        if (['contradiction','wrong-suffix'].includes(step) && await page.getByText('Race recorded.',{exact:true}).count())
            issues.push('contradictory success flash');
        const value=await placement.inputValue();
        checks.push({step,message,value,writes:writes.length,current});
        if(step==='confirmed') {
            if (value!=='' || message.length) issues.push('confirmation');
        } else if (value!=='11' || !message[0]?.[1] || !message[0][0].includes(i<2?'Check placement '+step:'not confirmed'))
            issues.push(step+' feedback or draft');
        if (step==='wrong-suffix') {
            await capture(step);
            if (value!=='11') await placement.fill('11'); // keep the following positive control independent
        }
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
                await page.locator('#snapshot-acknowledged').press('Space');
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
                Object.assign(props.fields[0],{value:10,display:'Known · Speed 10'});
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
            if (review) {
                const bounds=await page.locator('[role=alert]:focus').evaluate(el=>{
                    const r=el.getBoundingClientRect();
                    const clear=y=>el.contains(document.elementFromPoint(r.left+r.width/2,y));
                    return {height:innerHeight,top:r.top,bottom:r.bottom,clear:clear(r.top+2)&&clear(r.bottom-2)};
                });
                if (!bounds.clear || bounds.top<4 || bounds.bottom+4>bounds.height) issues.push('snapshot warning clearance');
                checks.at(-1).bounds=bounds;
            }
            await captureStep(page,{path:output+'/'+name+'-disconnect.png'});
        }
    }
    return checks;
}

async function comparisonProbe({page,component,mode,theme,url,origin,issues,output,name}) {
    page.setDefaultTimeout(4500);
    const checks=[];
    const legacy=task==='legacy';
    const box=id=>page.locator((legacy?'#legacy-compare-run-':'#compare-')+id);
    const selection=async(step,expected)=>{
        const checked=await page.locator(legacy?'[id^=legacy-compare-run-]:checked':'input[id^=compare-]:checked')
            .evaluateAll(nodes=>nodes.map(n=>Number(n.id.split('-').at(-1))).sort());
        checks.push({step,checked});
        if (String(checked)!==String(expected)) issues.push(step);
    };
    if (legacy) {
        await selection('indexed URL',[11,12]);
        const rental=await page.locator('tr').filter({hasText:'Rented from a friend'}).locator('td').allTextContents();
        checks.push({rental});
        if(!rental.at(-1)?.includes('differs')) issues.push('rented parent identity');
        if (await page.getByText(/Nothing decisive: all/).count()) issues.push('false agreement');
        for(const id of [11,12]) {
            await page.getByText('Ancestor '+id,{exact:true}).first().waitFor();
            if(!await box(id).isChecked()) await box(id).press('Space');
        }
        for(const id of [13,14]) await box(id).press('Space');
        if(!await box(15).isDisabled()) issues.push('fifth choice available');
        await box(11).press('Space');
        await box(15).press('Space');
        await selection('replacement',[12,13,14,15]);
    } else {
        for(const id of [22,21,23,25,26,27]) await box(id).press('Space');
        if(!await box(24).isDisabled()) issues.push('seventh choice available');
        await box(21).press('Space');
        await box(24).press('Space');
        await selection('replacement',[22,23,24,25,26,27]);
        await page.route(origin+url+'?*',async route=>{
            const u=new URL(route.request().url());
            const props=structuredClone(fixture(component,mode,theme,null,url));
            props.filters.search=u.searchParams.get('search');
            props.order=u.searchParams.get('order');
            if(props.filters.search==='Fixture 22') {
                props.veterans.data=props.veterans.data.filter(v=>v.id===22);
                props.veterans.last_page=props.veterans.total=props.veterans.to=1;
            }
            if(props.order==='oldest') props.veterans.data.reverse();
            if(u.searchParams.has('page')) {
                if(props.order!=='oldest'||props.filters.search!=='Fixture')issues.push('pager dropped query');
                if(u.searchParams.get('page')==='2')Object.assign(props.veterans,{
                    current_page:2,from:8,to:8,data:[{...props.veterans.data[0],id:28,run_id:128,
                        label:'Career 28',trainee:'Fixture 28',veteran_url:'/veterans/28'}],
                });
            }
            checks.push({query:u.search});
            if(!['Fixture','Fixture 22'].includes(props.filters.search)) issues.push('lost search');
            await route.fulfill({headers:{'X-Inertia':'true'},json:{component,props,url:u.pathname+u.search,version:'lab'}});
        });
        await page.locator('#veteran-filter-search').fill('Fixture 22');
        await page.getByRole('button',{name:'Filter',exact:true}).press('Enter');
        await box(23).waitFor({state:'detached'});
        await selection('narrowed',[22]);
        await page.route(origin+url,route=>route.fulfill({headers:{'X-Inertia':'true'},json:{
            component,props:fixture(component,mode,theme,null,url),url,version:'lab',
        }}));
        await page.getByRole('link',{name:'Clear',exact:true}).press('Enter');
        await box(23).waitFor();
        await selection('clear filter',[22,23,24,25,26,27]);
        if(await page.locator('#veteran-filter-search').inputValue()) issues.push('clear search');
        await page.locator('#veteran-filter-search').fill('Fixture');
        for(const name of ['Filter','Oldest first']) {
            await page.evaluate(()=>{window.done=false;document.addEventListener('inertia:finish',()=>window.done=true,{once:true});});
            await page.getByRole('button',{name,exact:true}).press('Enter');
            await page.waitForFunction(()=>window.done);
            await selection(name,[22,23,24,25,26,27]);
            if(name==='Oldest first' && await page.locator('input[id^=compare-]').first().getAttribute('id')!=='compare-27') issues.push('sort order');
        }
        await page.getByRole('button',{name:'Next',exact:true}).press('Enter');
        await box(28).waitFor();
        if(!await box(28).isDisabled())issues.push('lost off-page limit');
        await selection('second page',[]);
        await page.screenshot({path:output+'/'+name+'-second.png'});
        await page.getByRole('button',{name:'Previous',exact:true}).press('Enter');
        await box(22).waitFor();
        await selection('returned',[22,23,24,25,26,27]);
    }
    let attempts=0;
    const target=legacy?'Legacy/Index':'Veterans/Index';
    const key=legacy?'runs':'veterans';
    const expected=legacy?[12,13,14,15]:[22,23,25,26,27,24];
    const refusal=legacy?'That run is not in this library.':'That career is not in the library.';
    await page.route(origin+(legacy?'/legacy':'/veterans')+'/compare**',async route=>{
        const ids=[...new URL(route.request().url()).searchParams]
            .filter(([k])=>k.startsWith(key+'[')).map(([,id])=>Number(id));
        checks.push({ids});
        if(String(ids)!==String(expected)) issues.push('wrong submission order');
        if(++attempts>=2) {
            const destination=legacy?'Legacy/Compare':'Veterans/Compare';
            const next=new URL(route.request().url());
            const props=structuredClone(fixture(destination,mode,theme,null,next.pathname));
            if(legacy) {
                const same=props.columns[0];
                props.columns=ids.map(run_id=>({...structuredClone(same),run_id}));
                if(attempts===3) props.columns[0].graph.parents[0].ancestors[0].name='Different ancestor';
                if(attempts===4) {
                    props.comparable=props.comparable.filter(option=>option.id!==12);
                    Object.assign(props.columns[0],{hasSelection:false,graph:{trainee:{name:null},parents:[]}});
                }
            } else {
                props.selected=ids;
                props.columns=ids.map((id,i)=>({
                    ...routes[component][1].veterans.data.find(v=>v.id===id),
                    trainee_ja:null,notes:null,hasSelection:i!==1,builder_url:null,
                    career:{turns:4,energy:i===0?0:null,fans:null},stats:{Speed:30,Stamina:null,Power:null,Guts:null,Wit:null},
                    counts:{skills:0,races:0},aptitudes:[],
                })).reverse();
            }
            return route.fulfill({headers:{'X-Inertia':'true'},json:{component:destination,props,url:next.pathname+next.search,version:'lab'}});
        }
        const back=routes[target][0];
        const props=structuredClone(fixture(target,mode,theme,null,back));
        props.errors[key+'.0']=refusal;
        await route.fulfill({headers:{'X-Inertia':'true'},json:{component:target,props,url:back,version:'lab'}});
    });
    await page.evaluate(()=>{window.done=false;document.addEventListener('inertia:finish',()=>window.done=true,{once:true});});
    const compare=page.getByRole('button',{name:'Compare',exact:true});
    if(await compare.isEnabled()) {
        await compare.press('Enter');
        await page.waitForFunction(()=>window.done);
        const alert=await page.locator('[role=alert]:focus').allTextContents();
        checks.push({alert});
        if(!alert.join(' ').includes(refusal)) issues.push('missing refusal');
        if(legacy) {
            const blank='/legacy/compare';
            const props=structuredClone(fixture(component,mode,theme,null,blank));
            props.columns=[];
            await page.route(origin+blank,route=>route.fulfill({headers:{'X-Inertia':'true'},json:{
                component,props,url:blank,version:'lab',
            }}));
            await page.getByRole('link',{name:'Compare two pairs'}).press('Enter');
            await box(12).waitFor();
            for(const id of [12,13,14,15]) await box(id).press('Space');
        } else {
            await selection('refusal',[22,23,24,25,26,27]);
            if(await page.locator('#veteran-filter-search').inputValue()) issues.push('stale refusal filter');
        }
        await compare.press('Enter');
        if(legacy) {
            await page.getByText(/Nothing decisive: all/).waitFor();
            await selection('identical columns',[12,13,14,15]);
            await compare.press('Enter');
            await page.getByText('Different ancestor',{exact:true}).waitFor();
            if(await page.getByText(/Nothing decisive: all/).count()) issues.push('ancestry ignored');
        } else {
            const row=page.getByRole('row',{name:/^Energy/});
            await row.waitFor();
            const energy=await row.locator('td').allTextContents();
            const sparks=await page.locator('tr').filter({has:page.getByText('Blue Sparks',{exact:true})}).locator('td').allTextContents();
            if(sparks[0]?.trim()!=='0'||!sparks[1]?.includes('N/A')) issues.push('unknown Spark set conflated with zero');
            checks.push({sparks});
            const labels=await page.locator('table thead a').allTextContents();
            checks.push({labels,energy});
            if(String(labels)!==String(expected.map(id=>'Career '+id)) ||
                energy[0].trim()!=='0'||energy[1].trim()==='0') issues.push('career order or missing value');
            if(page.viewportSize().width<1024) {
                await page.getByRole('button',{name:'Next career'}).press('Enter');
                await page.getByText('Fixture 23 (2 of 6)',{exact:true}).waitFor();
                if(!await row.locator('td').nth(1).isVisible()) issues.push('pager');
            }
        }
        await page.screenshot({path:output+'/'+name+'-success.png'});
        if(legacy) {
            await compare.press('Enter');
            await page.getByText(/run #12 .*no recorded selection/).first().waitFor();
            await box(12).press('Space');
            await selection('remove unrecorded linked run',[13,14,15]);
        }
        if(await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth)) issues.push('destination overflow');
    } else issues.push('lost compare action');
    return checks;
}

async function builderProbe(page,issues,output,name,origin) {
    page.setDefaultTimeout(5000);
    const checks=[];
    const select=page.getByLabel('Assign to Parent A',{exact:true});
    const card=page.locator('.card').filter({has:select}).last();
    const check=async (value,expected)=>{
        const displayed=await card.locator('p').nth(1).innerText();
        const label=await page.locator('ul[aria-label^="Sparks for"]').first().getAttribute('aria-label');
        checks.push({value,displayed,label});
        if(displayed.trim()!==expected || await select.inputValue()!==value) issues.push('stale name '+value);
        if(!label.includes(value?expected:'Parent A')) issues.push('stale Spark group '+value);
    };
    await select.selectOption('71');
    await check('71','First candidate');
    await select.press('ArrowDown');
    await check('72','Second candidate');
    await page.screenshot({path:output+'/'+name+'-replace.png'});
    await select.selectOption('');
    await check('','Not chosen');
    await page.getByRole('button',{name:'Remove Spark from Parent A',exact:true}).first().press('Enter');
    if(!await page.locator('#spark-pick-parent_a-0').isChecked()) issues.push('lost primary');
    await page.getByRole('radio',{name:/Primary spark for Parent A: blue Power/i,checked:true}).waitFor();
    const second=page.getByLabel('Assign to Parent B',{exact:true});
    if(await second.inputValue()!=='recorded') issues.push('archived name presented as absent');
    await second.selectOption('71');
    await second.selectOption('');
    if(await page.getByText('Archived candidate',{exact:true}).first().isVisible()) issues.push('cleared archive revived');
    await page.getByRole('button',{name:'Discard',exact:true}).press('Enter');
    await check('','Not chosen');
    if(!await page.locator('#spark-pick-parent_a-1').isChecked()) issues.push('lost original pick');
    if(await second.inputValue()!=='recorded' || !await page.getByText('Archived candidate',{exact:true}).first().isVisible()) issues.push('lost historical name');
    await page.getByRole('radio',{name:/Primary spark for Parent A: blue Power/i,checked:true}).waitFor();
    await select.selectOption('72');
    await page.getByRole('radio',{name:/Primary spark for Second candidate: blue Power/i,checked:true}).waitFor();
    const writes=[];
    await page.route(origin+'/legacy/1',async route=>{
        const req=route.request();
        writes.push({method:req.method(),legacies:req.postDataJSON().legacies});
        await route.fulfill({status:204});
    });
    if(task==='builder-clear') {
        await select.selectOption('');
        await second.selectOption('');
        await check('','Not chosen');
    }
    await select.evaluate(el=>el.form.requestSubmit());
    await page.waitForFunction(()=>document.querySelector('dialog[open]') || !document.querySelector('form[aria-busy=true]'));
    if(!await page.getByRole('dialog').isVisible()) {
        issues.push('implicit submit bypassed confirmation');
        return [...checks,{writes}];
    }
    await page.keyboard.press('Escape');
    await page.getByRole('button',{name:'Save legacy',exact:true}).press('Enter');
    await page.getByRole('dialog').waitFor();
    if(writes.length) issues.push('early write');
    await Promise.all([page.waitForRequest(origin+'/legacy/1'),page.getByRole('button',{name:'Confirm',exact:true}).press('Enter')]);
    await page.waitForFunction(()=>!document.querySelector('dialog[open]'));
    checks.push({writes});
    const [a,b]=writes[0].legacies;
    if(task==='builder-clear') {
        if(writes.length!==1||writes[0].method!=='PUT'||[a,b].some(p=>p.legacy_id!==null||p.name!=null)
            ||a.sparks[a.pick]?.target!=='Power')issues.push('cleared parent or Spark payload');
        return checks;
    }
    if(writes.length!==1 || writes[0].method!=='PUT' || a.legacy_id!==72 || a.name!=null ||
        a.sparks[a.pick]?.target!=='Power' || b.legacy_id!==null || b.name!=='Archived candidate') issues.push('parent or Spark payload');
    return checks;
}
