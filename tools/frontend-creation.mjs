import { fixture, routes } from './frontend-lab-fixtures.mjs';
import { cockpit } from './frontend-lab-career.mjs';
import { createHash } from 'node:crypto';

export const creation=['start-priorities','start-incomplete','start-contradiction','start-readback','start-reset','start-refusal','import-reset','import-refusal','import-preview','import-readback','import-contradiction','import-source','import-count'];
const urlImport='/training-runs/import';
const headers='turn,speed,stamina,power,guts,wit,sp,condition,energy,mood,fans'.split(',');
const line='1,100,98,112,88,90,0,,72,,0';
const csv=headers.join(',')+'\n'+line;
const run={umamusume_id:'7',status:'Active',scenario:'ura_finale',notes:'Original'};
const trainee={id:7,name:'Test trainee',name_ja:null};
export function prepareCreation(task,pages){
    if(task.startsWith('start')){
        const key='Career/Preflight';
        const destination=cockpit(null);
        Object.assign(destination.run,{umamusume_id:7,trainee:trainee.name,scenario:run.scenario});
        routes['Career/Cockpit']=['/training-runs/1/cockpit',destination];
        Object.assign(routes[key][1],{careerTurns:72,saved:[1,2],visited:[1,2,3,4,5,6],scenarioPending:false,scenarioLabel:'URA Finale'});
        const build=routes[key][1].contract.build;
        if(task==='start-incomplete'){
            Object.assign(routes[key][1],{saved:[],scenarioPending:true,scenarioLabel:null});
            return key;
        }
        build.trainee={...trainee,form_label:null};
        build.scenario={key:'ura_finale',label:'URA Finale',focus:null,focus_reason:'Fixture',variant:null,
            asks:{facility_level_source:'repetition',fan_gates:[
                {label:"Valentine's Day",year_label:'Senior',timing:'early February',turf:60000,dirt:40000,effect:'Unique Skill level up'},
                {label:'Fan Fest',year_label:'Senior',timing:'early April',turf:70000,dirt:60000,effect:'Unique Skill level up, and a mood rise'},
                {label:'Holiday Season',year_label:'Senior',timing:'late December',turf:120000,dirt:80000,effect:'Unique Skill level up'},
            ],stamina_by_distance:{Sprint:{min:350,max:450},Mile:{min:450,max:550},Medium:{min:600,max:700},Long:{min:700,max:800}},
            speed_phrasing:null,duel:{win_sp:30,loss_sp:15,cap_points:4,gains:'stat gains, and +4 on the cap of the stat dueled',escalation_wins:6}}};
        if(task==='start-priorities'){
            const data=routes[key][1];
            data.saved=[1,2,4,5];
            data.independent={maxPrioritySkills:10,defaultPolicy:'balanced',
                policies:[{value:'balanced',label:'Balanced'},{value:'sprint',label:'Sprint focus'},{value:'stamina',label:'Stamina focus'}],
                skills:[{id:42,name:'Open Straight'},{id:45,name:'Steady Pace'}]};
            build.legacy={affinity:null,members:['A','B'].map(slot=>({slot,label:'Parent '+slot,name:'Spring Academy '+slot,
                rank:null,rank_letter:null,rank_label:'Not recorded',is_guest:false,ancestors:[],sparks:[],probability:{value:null,title:'Unavailable'}}))};
            data.contract.deck={slots:Array.from({length:6},(_,i)=>({position:i+1,label:i===5?'Slot 6 · Friends':'Slot '+(i+1),
                is_friend:i===5,ownership:i===5?'RENTED':'OWNED',card:{id:i+1,name:'Relay '+(i+1),type:'speed',type_label:'Speed',
                    rarity_word:'SSR',artworkURL:null,effects:[]}})),equipped:6,
                analysis:{covered:0,categories:{},uncategorised:[],strengths:[],weaknesses:[]}};
        }
        return key;
    }
    const returned=cockpit(null);
    returned.state.stats.forEach((stat,i)=>{stat.current=[100,98,112,88,90][i];});
    const source='pasted CSV ('+createHash('md5').update(csv).digest('hex').slice(0,8)+')';
    Object.assign(returned.header,{energy:72,skill_points:0,fans:0,turn:1,logged_turns:task==='import-count'?0:1,next_turn_to_play:2});
    returned.state.meta.forEach(item=>{item.value=returned.header[item.key]??null;});
    Object.assign(returned.run,{umamusume_id:task==='import-contradiction'?9:7,scenario:run.scenario,
        trainee:trainee.name,notes:'Edited notes',import_label:'Imported 2026-12-15 from '+(task==='import-source'?'pasted CSV (abcd1234)':source)});
    routes['Career/Cockpit']=['/training-runs/1/cockpit',returned];
    const key='Runs/Import';
    routes[key]=[urlImport,{...pages[key][1],trainees:[trainee],headers,scenarios:{ura_finale:'URA Finale'},
        statuses:{Active:'Active',Retired:'Retired',Completed:'Completed'},old:{...run,csv}}];
    if(task!=='import-preview')routes[key][1].preview={
        run,csv,turns:[Object.fromEntries(line.split(',').map((v,i)=>[headers[i],v||null]))],mapping:null,
        source:'pasted CSV ('+createHash('md5').update(csv).digest('hex').slice(0,8)+')'};
    return key;
}
export async function creationProbe({task,page,component,mode,theme,url,origin,issues,output,name,errors}){
    const start=task.startsWith('start'),reset=task.endsWith('reset'),preview=task==='import-preview';
    const checks=[],writes=[];
    const check=(test,pass,info={})=>{checks.push({test,pass,...info});if(!pass)issues.push(test);};
    const props=structuredClone(fixture(component,mode,theme,null,url));
    if(task==='start-priorities'){
        const startButton=page.getByRole('button',{name:'Create the run'});
        const pick=page.locator('#priority-skills');
        await page.locator('[data-independent-training] summary').press('Enter');
        await page.locator('#independent').check();
        await page.locator('#confirmed').check();
        await pick.selectOption('42');
        await pick.selectOption('45');
        await page.getByRole('button',{name:'Remove Steady Pace'}).press('Enter');
        await pick.selectOption('45');
        await page.route(origin+'/career/setup/preflight',async route=>{
            writes.push(route.request().postDataJSON());
            props.independent.skills=props.independent.skills.filter(x=>x.id!==42);
            props.errors=writes.length===1?{'priority_skills.0':'The selected priority skill is invalid.'}:{umamusume_id:'Check trainee.'};
            await route.fulfill({headers:{'X-Inertia':'true'},json:{component,props,url,version:'lab'}});
        });
        const attempt=async()=>{
            const finished=page.waitForResponse(origin+'/career/setup/preflight');
            await startButton.press('Enter');
            await finished;
            await page.waitForTimeout(300);
        };
        await attempt();
        check('independent payload',writes[0].independent===true&&writes[0].policy==='balanced'&&String(writes[0].priority_skills)==='42,45',{body:writes[0]});
        const review=page.getByRole('link',{name:'Review unavailable priority skills'});
        check('review link exists',await review.count()===1);
        if(await review.count()){
            await review.press('Enter');
            check('focus returns to priorities',await pick.evaluate(el=>el===document.activeElement));
        }else await pick.focus();
        // Record the unassisted focus position before aligning both comparison frames.
        checks.push({priorityFocus:await pick.evaluate(el=>{
            const {top,bottom,left,width,height}=el.getBoundingClientRect();
            const at=y=>document.elementFromPoint(left+width/2,y)===el;
            return {top,bottom,height,screen:innerHeight,centerVisible:at(top+height/2),edgesVisible:at(top+2)&&at(bottom-2)};
        })});
        await pick.evaluate(el=>el.scrollIntoView({block:'center',behavior:'instant'}));
        await page.screenshot({path:output+'/'+task+'-'+name+'-first-refusal.png'});
        await startButton.dispatchEvent('click');
        await page.waitForTimeout(150);
        check('no missing priority submission',writes.length===1);
        await page.screenshot({path:output+'/'+task+'-'+name+'-returned.png'});
        const missing=page.getByRole('button',{name:/Remove .*42/});
        check('withdrawn priority remains removable',await missing.count()===1 && await startButton.isDisabled());
        if(await missing.count()) await missing.press('Enter');
        if(await startButton.isEnabled())await attempt();
        check('retry retains only current priority',String(writes[1]?.priority_skills)==='45',{body:writes[1]});
        return checks;
    }
    const method=start?'PUT':'POST';
    const path=start?'/career/setup/preflight':urlImport+(preview?'/preview':'');
    const refusal=start?'Draft changed. Review your trainee.':preview?'turn 1 has no speed.':'The notes field must not be greater than 5000 characters.';
    const destination=/-(readback|contradiction|source|count)$/.test(task);
    const message='Career started for Test trainee, run #'+(task==='start-readback'?1:99)+'.';
    let release;
    const gate=new Promise(resolve=>{release=resolve;});
    await page.route(origin+path,async route=>{
        const request=route.request();
        if(request.method()!==method)return route.fallback();
        const body=preview?{malformed:request.postData().includes('1,,98,')}:request.postDataJSON();
        writes.push(body);
        await gate;
        if(reset)return route.abort('connectionreset');
        if(preview&&!body.malformed){
            props.preview={run,csv,turns:[Object.fromEntries(line.split(',').map((v,i)=>[headers[i],v||null]))],mapping:null,
                source:'pasted CSV ('+createHash('md5').update(csv).digest('hex').slice(0,8)+')'};
            props.old={};
            props.errors={};
            return route.fulfill({headers:{'X-Inertia':'true'},json:{component,props,url:path,version:'lab'}});
        }
        if(destination){
            const component='Career/Cockpit', url='/training-runs/1/cockpit';
            const props=structuredClone(fixture(component,mode,theme,null,url));
            props.flash={status:start?message:null,error:null};
            return route.fulfill({headers:{'X-Inertia':'true'},json:{component,props,url,version:'lab'}});
        }
        props.errors={[start?'umamusume_id':preview?'turns.0.speed':'notes']:refusal};
        if(!start){
            props.preview=null;
            props.old=preview?{...run,csv:csv.replace('1,100,','1,,')}:body;
        }
        return route.fulfill({headers:{'X-Inertia':'true'},json:{component,props,url:start?url:urlImport,version:'lab'}});
    });
    const button=start?page.getByRole('button',{name:'Create the run'}):page.locator('form button[type=submit]');
    if(start){
        check('ack required',await button.isDisabled());
        await page.locator('#confirmed').check();
        if(task==='start-incomplete'){
            check('missing trainee and scenario block',await button.isDisabled());
            release();
            await button.dispatchEvent('click');
            await page.waitForTimeout(400);
            check('handler blocks missing draft',writes.length===0,{count:writes.length});
            await page.screenshot({path:output+'/'+task+'-'+name+'.png'});
            return checks;
        }
        check('ack enables',await button.isEnabled());
    }else if(preview)await page.locator('#import-csv').fill(csv.replace('1,100,','1,,'));
    else await page.locator('#preview-notes').fill(reset||destination?'Edited notes':'x'.repeat(5001));
    await page.evaluate(()=>{window.done=false;document.addEventListener('inertia:finish',()=>window.done=true,{once:true});});
    const pending=page.waitForRequest(r=>r.method()===method,{timeout:4500});
    try{
        await button.press('Enter');
        await pending;
        const busy=start?page.getByRole('button',{name:'Starting…'}):button;
        check('pending disabled',await busy.isDisabled());
        if(start)await busy.dispatchEvent('click');
        else await page.locator('form').evaluate(el=>el.requestSubmit());
        await page.waitForTimeout(130);
    }finally{release();}
    await page.waitForFunction(()=>window.done);
    await page.waitForTimeout(250);
    check('one request',writes.length===1,{count:writes.length,fields:Object.keys(writes[0])});
    if(start)check('ordinary start payload',writes[0].independent===false&&writes[0].policy===null&&writes[0].priority_skills?.length===0,{body:writes[0]});
    else if(!preview)check('exact import source',writes[0].csv===csv&&writes[0].mapping===null&&writes[0].umamusume_id===run.umamusume_id&&writes[0].turns?.[0]?.sp==='0');
    if(destination){
        await page.waitForURL(origin+'/training-runs/1/cockpit');
        const visible=await page.locator('body').innerText();
        if(!start)check('import readback warning',visible.includes('Import not confirmed')===(task!=='import-readback'));
        else check('matching confirmation only',visible.includes(message)===(task==='start-readback'));
        if(task==='start-contradiction')check('inconsistent identity warning',/not confirmed|could not confirm|check (?:all |the |your )?careers|may have|couldn.t confirm/i.test(visible));
    }else if(reset){
        const i=errors.indexOf('Failed to load resource: net::ERR_CONNECTION_RESET');
        if(i>=0)checks.push({simulatedTransport:errors.splice(i,1)[0]});
        else issues.push('missing simulated reset');
        check('uncertain write locked',await button.isDisabled());
        check('reconciliation visible',/not confirmed|could not confirm|check (?:all |the |your )?careers|may have|couldn.t confirm/i.test(await page.locator('body').innerText()));
    }else{
        check('visible refusal',(await page.locator('body').innerText()).includes(refusal));
        if(!start&&!preview){
            const retained=(await page.locator('#import-notes').inputValue()).length;
            check('retain latest notes',retained===5001&&writes[0].notes.length===5001,{retained,submitted:writes[0].notes.length});
        }
        if(preview)check('malformed row retained',writes[0].malformed&&(await page.locator('#import-csv').inputValue()).includes('1,,98,'));
    }
    checks.push({focus:await page.evaluate(()=>document.activeElement.id||document.activeElement.tagName)});
    await page.screenshot({path:output+'/'+task+'-'+name+'.png'});
    if(preview){
        const count=writes.length;
        await page.locator('#import-csv').fill(csv);
        await button.press('Enter');
        await page.locator('#preview-notes').waitFor({timeout:6000});
        check('correction opens a single preview',writes.length===count+1&&!writes[count].malformed&&await page.locator('#preview-notes').inputValue()===run.notes);
        await page.screenshot({path:output+'/'+task+'-'+name+'-corrected.png'});
    }
    return checks;
}
