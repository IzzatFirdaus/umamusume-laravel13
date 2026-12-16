import {captureStep} from './frontend-capture.mjs';
import { fixture, routes } from './frontend-lab-fixtures.mjs';

const board = 'Veterans/TransferRequests', detail = 'Veterans/Show', library = 'Veterans/Index';
const states = ['offered', 'completed', 'withdrawn'];
export const transfers = ['transfer-board','transfer-pages','transfer-reset','transfer-conflict','transfer-missing',
    'transfer-status','transfer-url','transfer-away','transfer-date','offer-detail','offer-library','offer-conflict'];

function populate(props, page = 1) {
    props.transferUrls = {};
    for (const [i,status] of states.entries()) {
        const total = [23,22,2][i];
        const data = Array.from({length:Math.max(0,Math.min(20,total-20*(page-1)))},(_,j)=>{
            const id = i*100 + (page-1)*20+j+1;
            props.transferUrls[id] = {complete:'/transfers/'+id+'/complete',withdraw:'/transfers/'+id};
            return {id,status,reward:j===0?{monies:0,star_pieces:1}:null,
                veteran_label:i===1 && j!==1?'Autumn Star · run '+id:null,
                veteran:i===1 || j===2?null:{training_run:{umamusume:{name:'Autumn Star',name_ja:null}}},
                created_at_display:j===1?null:'Dec 8, 2026',completed_at_display:i===1?'Dec 9, 2026':null,
                withdrawn_at_display:i===2?'Dec 10, 2026':null};
        });
        props[status]={current_page:page,last_page:Math.ceil(total/20),total,data};
    }
}

export function prepareTransfers(task,pages) {
    const show = pages[detail][1];
    Object.assign(show.veteran,{id:7,run_id:27,transfer_url:'/veterans/7/transfers',trainee:'Autumn Star',veteran_url:'/veterans/7'});
    show.transferUrl='/veterans/7/transfers';
    routes[detail]=['/veterans/7',show];
    if(task==='offer-library'){
        const list=routes[library][1];
        list.veterans={current_page:1,last_page:1,total:1,from:1,to:1,data:[{...show.veteran,label:'Autumn Star · run 27',
            transfer_url:show.transferUrl,blue:0,pink:0,unique:0,used_as_parent_count:0,portrait_url:null}]};
        list.totalCount=1;
        return library;
    }
    if(task.startsWith('offer'))return detail;
    const props=pages[board][1];
    routes[board]=['/veterans/transfers',props];
    Object.assign(props,{transfersUrl:'/veterans/transfers',veteransIndexUrl:'/veterans'});
    populate(props);
    if(task==='transfer-url'){
        delete props.transferUrls[1];
        props.transferUrls[2].withdraw='/transfers/1';
    }
    return board;
}

export async function transferProbe({task,page,component,mode,theme,url,origin,issues,output,name,errors}) {
    const checks=[],visits=[],dialogs=[];
    const check=(test,pass,info={})=>{checks.push({test,pass,...info});if(!pass)issues.push(test);};
    const capture=key=>captureStep(page,{path:output+'/'+task+'-'+name+'-'+key+'.png'});
    const response=key=>structuredClone(fixture(key,mode,theme,null,routes[key][0]));
    const tabs=page.getByRole('tab');
    const row=id=>page.locator('[data-transfer-row="'+id+'"]');
    const action=(id,n)=>row(id).locator('button').nth(n);
    const notice=page.locator('[data-transfer-notice]');
    const message=()=>notice.count().then(n=>n?notice.first().innerText():'');
    let accept=false,stage=task,release,gate;
    let props=response(board in routes?board:component);
    page.on('dialog',async d=>{dialogs.push(d.message());await (accept?d.accept():d.dismiss());});
    await page.evaluate(()=>{window.finished=0;document.addEventListener('inertia:finish',()=>window.finished++);});
    await page.route(origin+'/**',async r=>{
        const req=r.request(), u=new URL(req.url());
        if(!req.headers()['x-inertia'])return r.fallback();
        const method=req.method(), target=u.pathname+u.search;
        visits.push({method,target,body:req.postDataJSON()});
        await gate;
        if(stage==='transfer-reset')return r.abort('connectionreset');
        const key=task.startsWith('offer')||stage==='transfer-away'?detail:board;
        let destination=routes[key][0];
        if(key===detail){
            props=response(detail);
            props.transferUrl=null;
            props.veteran.transfer_url=null;
            if(stage==='offer-conflict')props.veteran.run_id++;
        } else if(method==='GET'){
            destination=target;
            populate(props,Number(u.searchParams.get('page')));
        } else if(stage==='refusal'){
            props.errors={'reward.monies':'Monies must be a whole number.'};
        } else {
            props.errors={};
            const status=method==='PUT'?'completed':'withdrawn';
            const entry=props.offered.data.find(x=>x.id===Number(u.pathname.split('/')[2]));
            if(entry){
                if(stage!=='transfer-conflict'){
                    props.offered.data=props.offered.data.filter(x=>x!==entry);
                    props.offered.total--;
                    const id=Math.max(...props.offered.data.map(x=>x.id))+1;
                    props.offered.data.push({...entry,id,reward:id===21?{monies:0,star_pieces:1}:null});
                    props.transferUrls[id]={complete:'/transfers/'+id+'/complete',withdraw:'/transfers/'+id};
                }
                if(stage!=='transfer-missing'){
                    props[status].data.unshift({...entry,status:stage==='transfer-status'?'offered':status,
                        [status+'_at_display']:stage==='transfer-date'?null:'Dec 15, 2026',...(method==='PUT'?{veteran:null,veteran_label:'Autumn Star · run 27'}:{})});
                    props[status].total++;
                    props[status].data.length=Math.min(20,props[status].total);
                }
            }
        }
        props.flash={status:null,error:null};
        return r.fulfill({headers:{'X-Inertia':'true'},json:{component:key,props,url:destination,version:'lab'}});
    });
    async function visit(button,burst=false){
        const start=visits.length, confirmations=dialogs.length;
        await page.evaluate(()=>window.finished=0);
        gate=new Promise(resolve=>release=resolve);
        await button.focus();
        await page.keyboard.press('Enter');
        if(burst)await button.evaluate(el=>{
            el.form?.requestSubmit();
            const back=[...document.querySelectorAll('a')].find(a=>a.textContent.trim()==='Back to Veterans');
            if(back?.closest('header') && document.querySelector('[data-transfer-notice]'))back.click();
            const other=document.querySelector('[data-transfer-row="2"] button:last-child');
            const sibling=el.closest('li')?.querySelector('button:last-child');
            for(const target of [el,sibling,other])target?.dispatchEvent(new MouseEvent('click',{bubbles:true,cancelable:true}));
        });
        await page.waitForTimeout(130);
        const pending=await message();
        release();
        await page.waitForFunction(()=>window.finished>0,null,{timeout:3000}).catch(()=>{});
        await page.waitForTimeout(100);
        check(stage+' one visit',visits.length===start+1 && (!burst||dialogs.length===confirmations+1),
            {visits:visits.slice(start),dialogs:dialogs.slice(confirmations),pending});
    }
    if(task==='transfer-pages'){
        await tabs.first().press('ArrowRight');
        check('tab keyboard',await tabs.nth(1).evaluate(el=>el===document.activeElement && document.getElementById(el.getAttribute('aria-controls'))?.role==='tabpanel'));
        await tabs.nth(1).click();
        await visit(page.getByRole('button',{name:'2',exact:true}).last());
        check('shared page two',await row(121).count()===1 && visits[0]?.target.includes('page=2'));
        await tabs.last().click();
        await capture('short-list');
        const first=page.getByRole('button',{name:/first page/i});
        check('shorter list recovery',await first.count()===1);
        if(await first.count())await visit(first);
        check('withdrawn restored',await row(201).count()===1);
        return checks;
    }
    if(task==='transfer-url'){
        check('invalid URLs disabled',await action(1,0).isDisabled() && await action(2,1).isDisabled());
        return checks;
    }
    const button=component===board?action(1,0):page.getByRole('button',{name:/offer for transfer/i}).first();
    await button.click();
    check('cancel',dialogs.length===1 && !visits.length);
    accept=true;
    if(task==='transfer-board'){
        check('recorded zero',(await row(1).innerText()).includes('0 Monies'));
        stage='refusal';
        for(let i=0;i<2;i++){
            await visit(button);
            check('focused refusal',(await message()).includes('whole number') && await notice.evaluate(el=>el===document.activeElement));
        }
        const bounds=async label=>{
            const data=await notice.evaluate(el=>{
                const r=el.getBoundingClientRect(),st=getComputedStyle(el),edge=parseFloat(st.outlineWidth)+parseFloat(st.outlineOffset);
                const clear=y=>el.contains(document.elementFromPoint(r.left+r.width/2,y));
                return {dpr:devicePixelRatio,h:innerHeight,w:innerWidth,top:r.top,bottom:r.bottom,edge,topClear:clear(r.top+1),bottomClear:clear(r.bottom-1),focus:el===document.activeElement};
            });
            checks.push({label,...data});
            check(label+' visible',data.focus && data.top>=data.edge && data.bottom+data.edge<=data.h && data.topClear && data.bottomClear);
        };
        await bounds('refused');
        await capture('refused');
        await page.keyboard.press('Tab');
        await page.waitForTimeout(300);
        checks.push({next:await page.evaluate(()=>{const el=document.activeElement,r=el.getBoundingClientRect();return {name:el.innerText,top:r.top,bottom:r.bottom,visible:el.contains(document.elementFromPoint(r.left+r.width/2,r.top+r.height/2))};})});
        await capture('next');
        stage='complete';
    }
    await visit(button,true);
    await capture('result');
    const result=await message();
    if(task==='transfer-board'){
        check('complete',result.includes('#1') && result.includes('completed') && (await row(1).innerText()).includes('run 27')
            && visits.at(-1)?.body?.reward?.monies===0 && visits.at(-1)?.target==='/transfers/1/complete',{result});
        await tabs.first().click();
        stage='withdraw';
        if(!await row(2).count()){check('competing row preserved',false);return checks;}
        await visit(action(2,1),true);
        check('withdraw',(await message()).includes('withdrawn') && await row(2).count()===1 && visits.at(-1)?.method==='DELETE' && visits.at(-1)?.target==='/transfers/2');
        await capture('withdrawn');
    } else if(['offer-library','offer-detail'].includes(task)){
        check('returned offer',result.includes('#7') && result.includes('offer') && visits[0]?.target==='/veterans/7/transfers',{result});
    } else {
        const text=await page.locator('body').innerText();
        check('uncertain',text.includes('not confirmed') && !result.includes('marked completed') &&
            !(await page.locator('[data-transfer-row] button:enabled').count()),{result});
        if(task==='transfer-reset'){
            const measure=async step=>{
                const metrics=await notice.evaluate(el=>{
                    const box=el.getBoundingClientRect(),link=el.querySelector('a'),b=link.getBoundingClientRect();
                    const test=(node,rect,y)=>node.contains(document.elementFromPoint(rect.left+rect.width/2,y));
                    return {h:innerHeight,w:innerWidth,dpr:devicePixelRatio,focus:document.activeElement===el?'notice':document.activeElement===link?'link':'other',
                        top:box.top,bottom:box.bottom,linkTop:b.top,linkBottom:b.bottom,
                        topClear:test(el,box,box.top+2),bottomClear:test(el,box,box.bottom-2),
                        linkClear:[b.top+2,b.top+b.height/2,b.bottom-2].every(y=>test(link,b,y))};
                });
                checks.push({step,...metrics});
                check(step+' visible',metrics.topClear&&metrics.bottomClear&&metrics.linkClear&&metrics.focus===(step==='alert'?'notice':'link'));
                await captureStep(page,{path:output+'/'+task+'-'+name+'-'+step+'.png'});
            };
            await measure('alert');
            await page.keyboard.press('Tab');
            await page.waitForTimeout(250);
            await measure('link');
            const index=errors.indexOf('Failed to load resource: net::ERR_CONNECTION_RESET');
            check('transport reset',index>=0);
            if(index>=0)errors.splice(index,1);
        }
    }
    return checks;
}
