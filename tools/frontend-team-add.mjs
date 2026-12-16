import {fixture} from './frontend-lab-fixtures.mjs';
import {captureStep} from './frontend-capture.mjs';

export async function teamAddProbe({page,component,mode,theme,url,origin,issues,output,name,task,errors}){
    const props=structuredClone(fixture(component,mode,theme,null,url));
    const checks=[],writes=[];
    const check=(test,pass,info={})=>{checks.push({test,pass,...info});if(!pass)issues.push(test)};
    const shot=stage=>captureStep(page,{path:output+'/'+task+'-'+name+'-'+stage+'.png'});
    const endpoint=props.roster.store_url;
    const stage=task.slice('team-add-'.length);
    const refusal=stage==='refuse';
    let release;
    const held=new Promise(resolve=>{release=resolve});
    await page.route(origin+endpoint,async route=>{
        const req=route.request();
        if(req.method()!=='POST')return route.fallback();
        const body=req.postDataJSON();
        writes.push(body);
        await held;
        if(stage==='reset')return route.abort('connectionreset');
        const refused=refusal && writes.length<=2;
        props.errors=refused?{name:'The name field is required.'}:{};
        props.flash={status:refused?null:'Team member added.',error:null};
        if(!refused && stage!=='missing'){
            const data=Object.fromEntries(Object.entries(body).map(([key,v])=>[key,v===''?null:v]));
            const added=id=>({...data,id,position:id-70,origin:'unknown',umamusume_id:stage==='identity'?18:null,
                support_card_id:null,support_card_url:null,update_url:endpoint+'/'+id,destroy_url:endpoint+'/'+id});
            if(stage==='removed')props.roster.members.shift();
            props.roster.members.push(added(74));
            if(stage==='compete')props.roster.members.push(added(75));
        }
        if(stage==='url')props.roster.members.at(-1).destroy_url=endpoint+'/71';
        if(stage==='card')props.roster.members.at(-1).support_card_url='/support-cards/12';
        if(stage==='unavailable')props.roster=null;
        return route.fulfill({headers:{'X-Inertia':'true'},json:{component,props,url,version:'lab'}});
    });
    const field=page.locator('#roster_new_name');
    const form=page.locator('form').filter({has:field});
    const submit=form.locator('button[type=submit]');
    await page.getByRole('button',{name:'Add member',exact:true}).press('Enter');
    await field.waitFor({timeout:4000});
    check('new member name focus',await field.evaluate(el=>el===document.activeElement));
    await field.fill(refusal?'   ':' Amber ');
    await page.locator('#roster_new_speed').fill('0');
    async function attempt(first){
        await page.evaluate(()=>{window.teamFinished=false;document.addEventListener('inertia:finish',()=>window.teamFinished=true,{once:true});});
        const sent=page.waitForRequest(origin+endpoint,{timeout:6000});
        await submit.press('Enter');
        await sent;
        if(first){
            try{
                await form.evaluate(el=>el.requestSubmit());
                await page.waitForTimeout(150);
                check('one pending POST',writes.length===1 && await submit.isDisabled(),{writes});
                check('pending cancel and fields protected',await form.getByRole('button',{name:'Cancel'}).isDisabled() && await field.isDisabled());
            }finally{release();}
        }
        await page.waitForFunction(()=>window.teamFinished,null,{timeout:6000});
        await page.waitForTimeout(180);
    }
    await attempt(true);
    check('manual payload',writes[0].speed===0 && !('position' in writes[0]) && !('umamusume_id' in writes[0]) && !('support_card_id' in writes[0]));
    if(refusal){
        for(let i=0;i<2;i++){
            const focus=await page.evaluate(()=>{const el=document.activeElement,r=el.getBoundingClientRect();return {text:el.innerText?.slice(0,150),id:el.id,visible:el===document.elementFromPoint(r.left+r.width/2,r.top+r.height/2)||el.contains(document.elementFromPoint(r.left+r.width/2,r.top+r.height/2))}});
            check('reachable refusal '+i,focus.visible && (focus.id==='roster_new_name'||focus.text?.includes('name field is required.')) && await field.inputValue()==='   ',{focus});
            await shot('refused'+i);
            if(i===1)await field.fill('Amber');
            await attempt(false);
        }
    }
    if(refusal||stage==='match'){
        check('matching fresh append closes',await field.count()===0 && await page.getByRole('button',{name:'Edit Amber',exact:true}).count()===2 && writes.length===(refusal?3:1));
    }else{
        if(stage==='reset'){
            const n=errors.indexOf('Failed to load resource: net::ERR_CONNECTION_RESET');
            check('injected reset',n>=0);
            if(n>=0)errors.splice(n,1);
        }
        const body=await page.locator('body').innerText();
        check('no false acknowledgement',!body.includes('Team member added.') && /not confirmed/i.test(body));
        check('focused recovery',await page.locator('[role=alert]:focus a').count()===1);
        if(stage==='unavailable')check('no target',await field.count()===0 && !body.includes('No team roster has been recorded'));
        else {
            await form.evaluate(el=>el.requestSubmit());
            await page.waitForTimeout(180);
            check('ambiguous handler locked',writes.length===1);
            check('retry held until reread',await field.count()===1 && await submit.isDisabled() && await field.inputValue()===' Amber ');
        }
    }
    await shot('returned');
    return checks;
}
