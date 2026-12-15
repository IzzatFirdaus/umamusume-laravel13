import { fixture, routes } from './frontend-lab-fixtures.mjs';

export const lifecycle=['run-settings','delete-run','delete-readback','file-veteran','veteran-readback'];
const run='/training-runs/1';

export function prepareLifecycle(task,pages) {
    if(task==='run-settings') {
        const key='Career/RunSettings';
        const data=pages[key][1];
        routes[key]=[run+'/settings',data];
        Object.assign(data.run,{umamusume_id:7,update_url:run,run_url:run,status:'Active',
            status_labels:{Active:'Active',Completed:'Completed',Retired:'Retired'},
            scenario:'trackblazer',scenario_label:'Trackblazer',scenarios:{trackblazer:'Trackblazer',ura_finale:'URA Finale'}});
        data.gradeObjectives=[{index:1,name:'Fixture period'}];
        data.identity.stat_order=['Speed','Stamina','Power','Guts','Wit'];
        data.identity.caps=Object.fromEntries(data.identity.stat_order.slice(0,4).map(stat=>[stat,{entered:null,scenario:1200}]));
        return key;
    }
    const deleting=task.startsWith('delete');
    const key=deleting?'Career/ConfirmDelete':'Career/SaveVeteran';
    const props=pages[key][1];
    routes[key]=[run+(deleting?'/delete':'/veteran'),props];
    props.counts={turns:25,races:3,skills:4};
    if(deleting) {
        Object.assign(props,{destroy_url:run,index_url:'/training-runs'});
        props.run.run_url=run;
    } else {
        routes['Veterans/Show']=['/veterans/8',pages['Veterans/Show'][1]];
        Object.assign(props.run,{recordable:true,status:'Completed',status_label:'Completed'});
        Object.assign(props,{blocked:null,saved:{tags:['Mile'],notes:'Existing note'},suggested_tags:{Distance:['Mile','Long']},
            limits:{max_tags:10,max_tag_length:24,max_notes_length:512},save_url:run+'/veteran',library_url:'/veterans'});
    }
    return key;
}

export async function lifecycleProbe({task,page,component,mode,theme,url,origin,issues,output,name,errors}) {
    const deleting=task.startsWith('delete');
    const check=(test,pass,info={})=>{checks.push({test,pass,...info});if(!pass)issues.push(test);};
    const checks=[],writes=[];
    const capture=key=>page.screenshot({path:output+'/'+task+'-'+name+'-'+key+'.png'});
    if(task==='run-settings') {
        const props=structuredClone(fixture(component,mode,theme,null,url));
        const field=id=>page.locator('#'+id);
        const form=id=>field(id).locator('xpath=ancestor::form');
        let step,gate;
        await page.route(origin+run,async route=>{
            if(route.request().method()!=='PUT')return route.fallback();
            writes.push(route.request().postDataJSON());
            await gate;
            if(step==='reset')return route.abort('connectionreset');
            props.flash={status:'Run updated.'};
            props.errors={};
            if(step==='status')Object.assign(props.run,{status:'Completed',status_label:'Completed'});
            if(step==='current_objective_index')props.run.current_objective_index=1;
            if(step==='potential_level'){
                props.identity.potential_level=3;
                props.identity.growth_rate={Speed:0};
                props.identity.caps.Speed.entered=1250;
            }
            if(step==='scenario'){
                props.flash={};
                props.errors={scenario:'Fixture refusal'};
            }
            return route.fulfill({headers:{'X-Inertia':'true'},json:{component,props,url,version:'lab'}});
        });
        await field('potential_level').fill('3');
        await field('growth_rate_Speed').fill('0');
        await field('ceiling_Speed').fill('1250');
        await field('status').selectOption('Completed');
        await field('current_objective_index').selectOption('1');
        await field('scenario').selectOption('ura_finale');
        for(step of ['status','current_objective_index','potential_level','scenario','contradiction','reset']){
            const key=['reset','contradiction'].includes(step)?'scenario':step;
            const start=writes.length;
            let release;
            gate=new Promise(resolve=>{release=resolve;});
            await page.evaluate(()=>{window.done=false;document.addEventListener('inertia:finish',()=>window.done=true,{once:true});});
            const pending=page.waitForRequest(r=>r.method()==='PUT',{timeout:4500});
            try {
                await form(key).locator('button[type=submit]').press('Enter');
                await pending;
                check(step+' busy',await form(key==='status'?'scenario':'status').locator('button[type=submit]').isDisabled());
                if(step==='reset')await form(key).evaluate(el=>el.requestSubmit());
            } finally {release();}
            await page.waitForFunction(()=>window.done);
            await page.waitForTimeout(100);
            const body=writes[start];
            check(step+' single current status',writes.length===start+1 && body.status==='Completed' && String(body.umamusume_id)==='7',{body});
            // The three header writes carry the complete current base. Identity omits the optional siblings.
            check(step+' exact siblings',key==='potential_level'
                ? !('scenario' in body)&&!('current_objective_index' in body)&&body.growth_rate?.Speed===0
                    && body.cap_speed===1250&&body.potential_level===3
                : body.scenario===(key==='scenario'?'ura_finale':'trackblazer')
                    && body.current_objective_index===(key==='status'?'':'1'));
            check(step+' draft',await field('scenario').inputValue()==='ura_finale' && await field('potential_level').inputValue()==='3');
            const text=await page.locator('body').innerText();
            if(step==='reset'||step==='contradiction'){
                check(step+' uncertain',text.includes('not confirmed')&&!text.includes('Run updated.')&&!text.includes('Saved.'));
                if(step==='reset') {
                    const i=errors.indexOf('Failed to load resource: net::ERR_CONNECTION_RESET');
                    if(i>=0) errors.splice(i,1); else issues.push('missing reset');
                }
            } else if(step==='scenario')check('refusal',text.includes('Fixture refusal'));
            else check(step+' receipt',text.includes('Run updated.')&&text.includes('Saved.'));
            await capture(step);
        }
        return checks;
    }
    const ack=page.locator(deleting?'#confirmed':'#overwrite-acknowledged');
    const form=ack.locator('xpath=ancestor::form');
    const submit=form.locator('button[type=submit]');
    const note=page.locator('#veteran-notes');
    const method=deleting?'DELETE':'POST';
    const endpoint=deleting?run:run+'/veteran';
    const to=deleting?'Runs/Index':'Veterans/Show';
    const status=deleting?'Run deleted.':'Veteran saved: Fixture Trainee.';
    const returned=(key,path)=>({component:key,url:path,version:'lab',props:structuredClone(fixture(key,mode,theme,null,path))});
    let reply,gate;
    await page.route(origin+endpoint,async route=>{
        const request=route.request();
        if(request.method()!==method)return route.fallback();
        writes.push(request.postDataJSON());
        await gate;
        if(!reply)return route.abort('connectionreset');
        return route.fulfill({headers:{'X-Inertia':'true'},json:reply});
    });
    page.setDefaultTimeout(5000);
    if(!deleting) {
        const mile=page.getByRole('button',{name:'Mile',exact:true});
        const customFirst=task==='veteran-readback';
        if(customFirst)await mile.press('Space');
        await page.locator('#custom-tag').fill(' mile ');
        await page.getByRole('button',{name:'Add tag'}).press('Space');
        check('same tag identity',await mile.getAttribute('aria-pressed')==='true');
        await note.fill('Edited note');
        await page.getByRole('button',{name:'Long',exact:true}).press('Space');
    }
    check('initial gate',await submit.isDisabled());
    await form.evaluate(el=>el.requestSubmit());
    const tags=task==='veteran-readback'?['mile','Long']:['Mile','Long'];
    const steps=task.endsWith('readback')?['changed','receipt']:['refused','again','reset','contradiction'];
    for(const step of steps) {
        if(!await ack.isChecked())await ack.press('Space');
        const destination=['receipt','contradiction'].includes(step);
        reply=destination?returned(to,routes[to][0]):returned(component,url);
        if(step==='reset')reply=null;
        else if(step==='changed'){
            if(deleting)reply.props.counts.turns++;
            else reply.props.saved.notes='Changed elsewhere';
            reply.props.errors={run:'Record changed.'};
        } else if(destination) {
            reply.props.flash={status};
            if(deleting && step==='contradiction') Object.assign(reply.props.runs,{total:1,data:[{
                id:1,name:'Fixture Trainee',status:'Active',status_label:'Active',url:run,turn_index:25,turn_count:72,
                artworkURL:null,position_label:null,scenario_label:'URA Finale',rarity:null,trainee_ja:null,card_title:null,
            }]});
            if(!deleting) Object.assign(reply.props.veteran,{id:8,run_id:1,notes:step==='receipt'?'Edited note':'Old note',tags});
        } else reply.props.errors={[deleting?'confirmed':'notes']:'Fixture '+step};
        let release;
        gate=new Promise(resolve=>{release=resolve;});
        const before=writes.length;
        await page.evaluate(()=>{window.completed=false;document.addEventListener('inertia:finish',()=>window.completed=true,{once:true});});
        const started=page.waitForRequest(r=>r.method()===method,{timeout:5000});
        try {
            await submit.press('Enter');
            await started;
            check(step+' pending',await submit.isDisabled());
            await form.evaluate(el=>el.requestSubmit());
            if(step===steps[0]) await capture('pending');
        } finally {release();}
        await page.waitForFunction(()=>window.completed);
        await page.evaluate(()=>new Promise(done=>requestAnimationFrame(()=>requestAnimationFrame(done))));
        const payload=writes.slice(before);
        check(step+' one request',payload.length===1 && (deleting?payload[0].confirmed===true:
            payload[0].notes==='Edited note' && payload[0].tags.join()===tags.join()),{payload});
        if(destination) {
            const text=await page.locator('body').innerText();
            check(step+' feedback',step==='receipt'?text.includes(status):!text.includes(status)&&text.includes('not confirmed'));
            await capture(step);
        } else {
            const focus=await page.evaluate(()=>document.activeElement.matches('[role=alert]')?document.activeElement.innerText:'');
            check(step+' focus',focus.includes(step==='reset'?'not confirmed':step==='changed'?'Record changed.':'Fixture '+step),{focus});
            if(!deleting)check(step+' draft',await note.inputValue()==='Edited note');
            if(step==='reset'||step==='changed')check(step+' disarmed',!await ack.isChecked());
            if(step==='reset'){
                const i=errors.indexOf('Failed to load resource: net::ERR_CONNECTION_RESET');
                if(i>=0) errors.splice(i,1); else issues.push('missing reset');
            }
            await capture(step);
        }
    }
    check('no unarmed requests',writes.length===steps.length,{count:writes.length});
    return checks;
}
