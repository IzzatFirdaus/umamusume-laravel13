import {fixture,routes} from './frontend-lab-fixtures.mjs';

const base='/training-runs/1', key='Career/TeamEdit';
export function prepareTeam(pages){
    const data=pages[key][1];
    routes[key]=[base+'/team',data];
    Object.assign(data.run,{umamusume_id:7,status:'Active',scenario:'unity_cup',scenario_label:'Unity Cup',update_url:base,run_url:base});
    Object.assign(data.team,{team_name:'Autumn Academy',team_motto:'One turn at a time',observed_member_count:3,rank:'C',facility_level:3,team_preseason_wins:2,unity_trainings_count:8,spirit_bursts_count:3});
    data.backUrl=base+'/cockpit';
    data.scenarioDetailUrl=base+'/scenario';
    data.roster={empty:null,unrecorded:false,store_url:base+'/roster',max_members:20,
        members:['Amber','Birch','Summer Festival Academy Relay Guest'].map((name,i)=>{
            const id=i+71, path=base+'/roster/'+id;
            return {id,name,grade:i?'C':null,origin:'guest',speed:i?450:null,stamina:301,power:null,guts:300,wit:225,
                speed_cap:i?1200:null,stamina_cap:null,power_cap:null,guts_cap:null,wit_cap:null,
                support_card_id:null,support_card_url:null,umamusume_id:i===1?18:null,
                aptitude_turf:'A',aptitude_dirt:null,aptitude_sprint:null,aptitude_mile:'B',aptitude_medium:null,aptitude_long:null,
                aptitude_front_runner:null,aptitude_pace_chaser:null,aptitude_late_surger:null,aptitude_end_closer:null,
                distance_assignment:i?null:'Mile',is_ace:!i,is_trainee:false,position:i+1,update_url:path,destroy_url:path};
        })};
    return key;
}

export async function teamProbe({page,task,component,mode,theme,url,origin,issues,output,name}){
    const props=structuredClone(fixture(component,mode,theme,null,url));
    const checks=[],writes=[];
    const check=(test,pass,details={})=>{checks.push({test,pass,...details});if(!pass)issues.push(test)};
    const shot=tag=>page.screenshot({path:output+'/'+task+'-'+name+'-'+tag+'.png'});
    let release;
    const gate=new Promise(resolve=>release=resolve);
    await page.route(origin+base+'/roster/*',async route=>{
        const request=route.request();
        writes.push({url:request.url(),method:request.method(),body:request.postDataJSON()});
        if(task==='team-pending'||task==='team-repeat')await gate;
        const refusal=task==='team-refuse'&&writes.length<=2;
        props.errors=refusal?{name:'The name field is required.'}:{};
        props.flash=refusal?{}:{status:'Team member updated.'};
        if(!refusal && task!=='team-stale')props.roster.members[0].name='Revised Amber';
        if(task==='team-removed')props.roster.members.shift();
        if(task==='team-changed')props.roster.members[0].umamusume_id=33;
        await route.fulfill({headers:{'X-Inertia':'true'},json:{component,props,url,version:'lab'}});
    });
    const first=page.getByRole('button',{name:'Edit Amber',exact:true}), second=page.getByRole('button',{name:'Edit Birch',exact:true});
    const dialog=page.locator('dialog[open]'),field=page.locator('#roster_edit_name');
    const wait=ms=>page.waitForTimeout(ms);
    const filter=page.locator('[name=roster_filter_origin]');
    await filter.selectOption('catalogue');
    check('Canonical scope',await second.isVisible() && !(await first.isVisible()));
    await filter.selectOption('');
    await first.focus();
    await shot('roster');
    await first.press('Enter');
    await field.waitFor({timeout:2000});
    check('Name focused',await field.evaluate(el=>el===document.activeElement));
    check('Dialog fits',await dialog.evaluate(el=>el.scrollWidth<=el.clientWidth));
    const draft=task==='team-refuse'?'   ':'Revised Amber';
    await field.fill(draft);
    const firstWrite=page.waitForRequest(origin+base+'/roster/71',{timeout:5000});
    await field.press('Enter');
    await firstWrite;
    await wait(400);
    check('Scoped first save', writes.length===1 && writes[0].url===origin+base+'/roster/71' && writes[0].method==='PUT' && writes[0].body.name===draft.trim(),{writes});
    if(task==='team-refuse'){
        for(let i=0;i<2;i++){
            const alert=dialog.locator('[role=alert]');
            await alert.waitFor({timeout:2000});
            const pos=await alert.evaluate(el=>({top:el.getBoundingClientRect().top,bottom:el.getBoundingClientRect().bottom,focused:document.activeElement===el,dialogBottom:el.closest('dialog').getBoundingClientRect().bottom}));
            check('Refusal visible '+i,pos.focused&&pos.bottom<=pos.dialogBottom && pos.top>=0,pos);
            check('Draft retained',await field.inputValue()===draft);
            await shot('refusal'+i);
            if(i===1)await field.fill('Revised Amber');
            await field.press('Enter');
            await wait(300);
        }
        check('Confirmed retry',writes.length===3 && !(await dialog.count()) && await page.getByRole('button',{name:'Edit Revised Amber'}).isVisible());
    } else if(task==='team-pending'){
        await page.keyboard.press('Escape');
        await wait(200);
        if(!await dialog.count()){
            await second.press('Enter',{timeout:4000});
            await wait(200);
        }
        const selected=await field.inputValue({timeout:4000});
        await shot('pending');
        check('No competing editor',selected==='Revised Amber',{selected});
        release();
        await wait(400);
        if(selected==='Birch')check('First response leaves second editor intact',await dialog.count()===1);
    } else if(task==='team-repeat'){
        await dialog.locator('form').evaluate(form=>form.requestSubmit());
        await wait(300);
        check('Single pending write',writes.length===1);
        release();await wait(400);
        check('Matching response closes editor',await dialog.count()===0);
    } else if(['team-stale','team-removed','team-changed'].includes(task)){
        await shot('response');
        check('Stale readback signalled',await dialog.getByRole('alert').evaluate(el=>el===document.activeElement&&el.innerText.includes('not confirmed'))
            && await dialog.getByText('Reload roster').isVisible() && await field.isDisabled()
            && await dialog.getByRole('button',{name:'Save member'}).isDisabled());
    }
    return checks;
}
