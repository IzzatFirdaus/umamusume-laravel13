import {captureStep} from './frontend-capture.mjs';
import {fixture,routes} from './frontend-lab-fixtures.mjs';
import {cockpit} from './frontend-lab-career.mjs';
import {prepareCreation} from './frontend-creation.mjs';
import {createHash} from 'node:crypto';

export const runInputs=['file-lines','file-preview-reset','create-withdrawn','file-remap','create-direct','create-card','create-stale','create-path','file-prefix','create-reset','create-conflict','file-source','file-reset','file-refuse','file-switch','file-conflict'];
const headers='turn,speed,stamina,power,guts,wit,sp,condition,energy,mood,fans';
const line='1,100,98,112,88,90,0,,72,,0', csv=headers+'\n'+line;
const run={umamusume_id:'7',scenario:'ura_finale',status:'Active',notes:'Edited notes'};
const destination='Career/Cockpit';
export function prepareRunInputs(task,pages){
    prepareCreation('import-preview',pages);
    const record=routes[destination][1].run;
    if(task.startsWith('file-')){
        routes['Runs/Import'][1].old={...run,csv:''};
        return 'Runs/Import';
    }
    const key='Runs/Create';
    routes[key]=['/training-runs/create',{...pages[key][1],roster:[{umamusumeId:7,trainee:'Test trainee',traineeJa:null,
        cards:[{selectionId:71,sourceCardId:1011,title:'Spring',titleKey:'Spring',releaseDate:'',debut:true}]}],
        scenarios:{ura_finale:'URA Finale'},statuses:{Active:'Active',Completed:'Completed',Retired:'Retired'},
        shopRotationTurns:{ura_finale:0},maxObjectiveIndex:4,old:{...run,character_card_id:'71',notes:''}}];
    const fresh=cockpit(null);
    fresh.run={...record,import_label:null,current_objective_index:null};
    fresh.identity.card_title='Spring';
    routes[destination][1]=fresh;
    return key;
}
export async function runInputProbe({task,page,component,mode,theme,url,origin,issues,output,name,errors}){
    page.setDefaultTimeout(6000);
    const checks=[],writes=[],uploads=[];
    const check=(test,pass,info={})=>{checks.push({test,pass,...info});if(!pass)issues.push(test);};
    const capture=step=>captureStep(page,{path:output+'/'+task+'-'+name+'-'+step+'.png'});
    const returned=key=>structuredClone(fixture(key,mode,theme,null,routes[key][0]));
    const reply=(route,key,props,path=routes[key][0])=>route.fulfill({headers:{'X-Inertia':'true'},json:{component:key,props,url:path,version:'lab'}});
    const upload=task.startsWith('file-'), reset=task.endsWith('reset'), conflict=task.endsWith('conflict')||['file-prefix','create-card','create-stale','create-path'].includes(task);
    const button=page.locator('main form button[type=submit]').last();
    const file=page.locator('#import-file');
    const pick=(filename,data)=>file.setInputFiles({name:filename,mimeType:'text/csv',buffer:Buffer.from(data)});
    let release,gate,refuse=false;
    const post=async(target,burst=false)=>{
        const start=writes.length+uploads.length;
        gate=new Promise(resolve=>release=resolve);
        await page.evaluate(()=>{window.completedInput=false;document.addEventListener('inertia:finish',()=>window.completedInput=true,{once:true});});
        const request=page.waitForRequest(req=>req.method()==='POST'&&req.url()===origin+target);
        try{
            await button.press('Enter');
            await request;
            if(target.endsWith('/preview') && !['file-switch','file-remap'].includes(task)){
                const paste=page.getByRole('button',{name:'Paste',exact:true});
                check('source locked while reading',await paste.isDisabled() && await file.isDisabled());
                if(await paste.isDisabled())await paste.evaluate(el=>el.click());
                check('upload retained',await file.count()===1);
            }
            const notes=page.locator(!upload?'#create-notes':target.endsWith('/preview')?'#import-notes':'#preview-notes');
            check('notes locked during '+target,await notes.isDisabled());
            if(burst)await button.evaluate(el=>el.form.requestSubmit());
            await page.waitForTimeout(180);
        }finally{release()}
        await page.waitForFunction(()=>window.completedInput);
        await page.waitForTimeout(220);
        check('single '+target,writes.length+uploads.length===start+1,{requests:writes.length+uploads.length-start});
    };
    const target=upload?'/training-runs/import':'/training-runs';
    await page.route(origin+target,async route=>{
        if(route.request().method()!=='POST')return route.fallback();
        const body=route.request().postDataJSON();
        writes.push(body);
        await gate;
        if(reset)return route.abort('connectionreset');
        if(refuse){
            const props=returned(component);
            props.old=body;
            if(task==='create-withdrawn') props.roster[0].cards[0].selectionId=72;
            props.errors={notes:'The notes field must not be greater than 5000 characters.'};
            return reply(route,component,props);
        }
        const props=returned(destination);
        if(upload){
            const source=body.source_name||'pasted CSV ('+createHash('md5').update(body.csv).digest('hex').slice(0,8)+')';
            props.run.import_label='Imported 2026-12-16 from '+(task==='file-prefix'?'other from '+source:conflict?'other.csv':source);
            props.flash={status:null,error:null};
        }else{
            if(task==='create-conflict')props.run.umamusume_id=77;
            if(task==='create-card')props.identity.card_title='Autumn';
            if(task==='create-stale')props.header.logged_turns=1;
            props.flash={status:'Run created.',error:null};
        }
        if(task==='create-withdrawn')props.run.notes='Corrected';
        return reply(route,destination,props,task==='create-path'?'/wrong/training-runs/1/cockpit':undefined);
    });
    if(upload){
        const preview=target+'/preview';
        await page.route(origin+preview,async route=>{
            const req=route.request();
            const form=await new Response(req.postDataBuffer(),{headers:{'Content-Type':req.headers()['content-type']}}).formData();
            const file=form.get('file');
            const text=file?.name?await file.text():form.get('csv');
            const metadata={filename:file?.name??null,notes:form.get('notes'),csv:text};
            const mapped=task==='file-remap'?headers.split(',').map((_,i)=>form.get('mapping['+i+']')):null;
            if(mapped)check('preview mapping',mapped.join(',')===headers);
            uploads.push(metadata);
            await gate;
            if(task==='file-preview-reset' && uploads.length===1)return route.abort('connectionreset');
            const props=returned(component);
            // Chromium serializes textarea line breaks as CRLF in multipart fields.
            if(text!==(file?.name?csv:(mapped?headers.replace('turn,','round,'):headers)+'\r\n'+line)){
                props.errors={turns:'That file has no usable turn rows. The first line must be the header: '+headers.split(',').join(', ')+'.'};
                return reply(route,component,props);
            }
            props.preview={run:{...run,notes:metadata.notes},source:file?.name||'pasted CSV ('+createHash('md5').update(text).digest('hex').slice(0,8)+')',
                csv:text,turns:[Object.fromEntries(line.split(',').map((v,i)=>[headers.split(',')[i],v||null]))],mapping:mapped};
            return reply(route,component,props,preview);
        });
        if(task==='file-remap'){
            const input=page.locator('#import-csv');
            const mapping=page.locator('#import-mapping-0');
            const custom=csv.replace('turn,','round,');
            await input.fill(custom);
            await mapping.selectOption('turn');
            await input.fill(custom+'1');
            check('row edit retains mapping',await mapping.inputValue()==='turn');
            await input.fill(custom.replace('round,','different,'));
            check('header change resets mapping',await mapping.inputValue()==='');
            await input.fill(csv.replace('turn,','"Round, number",'));
            check('quoted comma is one column',await page.locator('select[id^=import-mapping-]').count()===headers.split(',').length);
            await input.fill(csv.replace('turn,speed','"turn,speed"'));
            check('merged header needs mapping',await page.locator('select[id^=import-mapping-]').count()===headers.split(',').length-1);
            await input.fill(custom+'1');
            await mapping.selectOption('turn');
            await input.fill(custom);
            await post(preview);
            await page.locator('#preview-notes').fill('Edited notes');
            await post(target);
            check('commit retains mapped CSV',writes[0]?.mapping?.join(',')===headers && writes[0]?.csv===custom.replace('\n','\r\n'));
            return checks;
        }
        await page.getByRole('button',{name:'Upload',exact:true}).click();
        if(task==='file-lines'){
            const column=page.locator('#import-mapping-0');
            await pick('lines.csv',headers.replace('turn','"Round ""A"", number"')+'\r'+line+'\r'+line.replace(/^1/,'2'));
            await column.waitFor();
            check('header only across CR rows',await page.locator('select[id^=import-mapping-]').count()===headers.split(',').length);
            check('escaped label',(await column.locator('..').innerText()).includes('round "a", number'));
            await column.selectOption('turn');
            check('no writes during mapping',!uploads.length&&!writes.length);
            return checks;
        }
        if(task==='file-preview-reset'){
            await pick('corrected.csv',csv);
            await page.locator('#import-notes').fill('Keep me');
            await post(preview,true);
            const failure=errors.indexOf('Failed to load resource: net::ERR_CONNECTION_RESET');
            check('reset intercepted',failure>=0);
            if(failure>=0)errors.splice(failure,1);
            check('preview retry announced',await page.locator('main [role=alert]:focus').filter({hasText:/preview.*try again/i}).count()===1);
            check('retry enabled',await button.isEnabled());
            check('retry preserves notes',await page.locator('#import-notes').inputValue()==='Keep me');
            check('retry displays selected file',await file.evaluate(el=>el.files[0]?.name==='corrected.csv'));
            await post(preview);
            check('retry previews without creating',!writes.length&&uploads.length===2&&await page.locator('#preview-notes').inputValue()==='Keep me'&&!await page.locator('main [role=alert]').count());
            return checks;
        }
        await pick('bad.csv',headers+'\n');
        if(task==='file-switch'){
            await page.getByRole('button',{name:'Paste',exact:true}).click();
            await page.locator('#import-csv').fill(csv);
            await post(preview);
            check('paste excludes stale file',!uploads[0].filename&&uploads[0].csv===headers+'\r\n'+line&&await page.locator('#preview-notes').isVisible(),{uploads});
            await capture('switched');
            return checks;
        }
        await page.locator('#import-notes').fill('From the input');
        await post(preview,true);
        check('invalid upload refused',(await page.locator('body').innerText()).includes('no usable turn rows'));
        await capture('invalid');
        await pick('temporary.csv',headers+'\n');
        await pick('corrected.csv',csv);
        await post(preview);
        check('replacement uploaded',uploads.at(-1).filename==='corrected.csv'&&uploads.at(-1).csv===csv&&uploads.at(-1).notes==='From the input',{uploads});
        await page.locator('#preview-notes').fill(task==='file-refuse'?'x'.repeat(5001):'Edited notes');
        if(task==='file-refuse')refuse=true;
    }else{
        check('cancel targets careers',await page.getByRole('link',{name:'Cancel',exact:true}).first().getAttribute('href')==='/training-runs');
        if(task==='create-direct'||task==='create-withdrawn'){
            refuse=true;
            await page.locator('#create-notes').fill('x'.repeat(5001));
            await post(target,true);
            check('refused edit retained',(await page.locator('#create-notes').inputValue()).length===5001);
            check('refusal focused',await page.evaluate(()=>document.activeElement?.matches('[role=alert], [aria-invalid=true]')));
            await capture('refusal');
            if(task==='create-withdrawn'){
                await page.locator('#create-notes').fill('Corrected');
                await button.evaluate(el=>el.form.requestSubmit());
                await page.waitForTimeout(350);
                check('withdrawn card cannot be retried',writes.length===1);
                check('reselection explained',/choose.*again|select.*again/i.test(await page.locator('main').innerText()));
                const picker=page.locator('#trainee-combobox');
                check('empty picker focused',await picker.inputValue()==='' && await picker.evaluate(el=>el===document.activeElement));
                await picker.fill('Test');
                await picker.press('ArrowDown');
                await picker.press('Enter');
                refuse=false;
                await post(target);
                check('new selection sent',writes.length===2 && String(writes.at(-1).character_card_id)==='72' && writes.at(-1).notes==='Corrected');
                return checks;
            }
            refuse=false;
        }
        await page.locator('#create-notes').fill('Edited notes');
    }
    await post(target,upload);
    const submitted=writes.at(-1);
    check('submitted identity',String(submitted.umamusume_id)==='7'&&(upload||String(submitted.character_card_id)==='71'));
    if(upload)check('commit source',submitted.source_name==='corrected.csv'&&submitted.csv===csv&&submitted.turns.length===1,
        {source:submitted.source_name??null,rows:submitted.turns.length,notes:submitted.notes.length});
    const visible=await page.locator('body').innerText();
    if(refuse){
        check('refused note retained',(await page.locator('#import-notes').inputValue()).length===5001);
        check('file empty',await file.evaluate(el=>!el.files.length));
        check('reselection guidance',/select.*again|choose.*again|reselect/i.test(visible));
    }else if(reset){
        const index=errors.indexOf('Failed to load resource: net::ERR_CONNECTION_RESET');
        check('network reset',index>=0);
        if(index>=0)errors.splice(index,1);
        check('reset locked',await button.isDisabled());
        await button.evaluate(el=>el.form.requestSubmit());
        await page.waitForTimeout(200);
        check('reset handler locked',writes.length===1);
        check('reconcile reset',/not confirmed|check all careers/i.test(visible));
    }else{
        check('readback consistent',/not confirmed|check all careers/i.test(visible)===conflict);
        if(conflict)check('focused reconciliation link',await page.locator('[role=alert]:focus a[href="/training-runs"]').isVisible());
        if(!upload)check('no false success',visible.includes('Run created.')!==conflict);
        if(upload&&!conflict)check('filename visible',visible.includes('corrected.csv'));
    }
    await capture('result');
    return checks;
}
