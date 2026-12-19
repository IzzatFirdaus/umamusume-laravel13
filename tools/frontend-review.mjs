import { fixture, routes } from './frontend-lab-fixtures.mjs';

export const reviews = ['review-return-duplicate','review-duplicate','review-route','reopen-offpage','queue','reopen','decision','race-review','withdraw','review-reset','review-receipt','review-wrong','review-scope','review-success','review-page','review-cancel','review-stale'];
const index = 'Review/Index';
const detail = 'Review/Detail';
const row = id => ({
    id, proposed_name:'Imported name '+id, proposed_name_ja:null, match_tier:'None',
    match_tier_label:'No match', entity:'race', source_key:'fixture', created_at:'2026-12-15',
    suggestion:null, review_url:'/review/'+id,
});
function list(start, size=25, current_page=1, total=50) {
    const from=(current_page-1)*25+1;
    return {data:Array.from({length:size},(_,i)=>row(start+i)),current_page,last_page:Math.max(1,Math.ceil(total/25)),
        from:size?from:null,to:size?from+size-1:null,total};
}
export function prepareReview(pages,task) {
    Object.assign(routes[index][1],{candidates:list(1),neverFetched:false});
    if(task==='review-duplicate') routes[index][1].candidates.data[1].id=1;
    if (!['reopen-offpage','reopen','decision','race-review','review-wrong','review-success','review-page'].includes(task)) return index;
    const candidate={...row(7),status:task.startsWith('reopen')?'Rejected':'Pending',external_ref:null,suggested_umamusume_id:null};
    const props=pages[detail][1];
    Object.assign(props,{candidate,queueUrl:'/review',resolveUrl:'/review/7',reopenUrl:'/review/7/reopen'});
    if(task==='decision' || task==='review-success') {
        Object.assign(candidate,{entity:'umamusume',match_tier:'Fuzzy',suggestion:'Proposed name',suggested_umamusume_id:71});
        props.bestMatch={id:71,name:'Proposed name',slug:'proposed',name_ja:null,costume:null,catalog_url:'/catalog/71',aliases:[],aptitudes:[],max_rarity:null};
        props.otherForms=[{id:72,name:'Alternative name',costume:null,slug:'other'}];
    }
    routes[detail]=['/review/7',props];
    return detail;
}

export async function reviewProbe({task,page,component,mode,theme,url,origin,issues,output,name,errors}) {
    const checks=[];
    const log=(step,pass,data={})=>{ checks.push({step,pass,...data}); if(!pass) issues.push(step); };
    const shot=step=>page.screenshot({path:output+'/'+task+'-'+name+'-'+step+'.png'});
    const rows=page.locator('tbody input[type=checkbox]');
    const all=page.getByTestId('select-all');
    const reject=page.getByTestId('bulk-reject');
    const next=page.getByRole('button',{name:'Next',exact:true});
    const button=label=>page.getByRole('button',{name:label});
    const writes=[];
    const make=(key=component,path=url)=>({component:key,props:structuredClone(fixture(key,mode,theme,null,path)),url:path,version:'lab'});
    const queue=()=>make(index,'/review');
    let response, gate;
    page.setDefaultTimeout(5000);
    await page.route(origin+'/review**',async route=>{
        const req=route.request();
        if(!req.headers()['x-inertia']) return route.fallback();
        if(req.method()==='POST') {
            writes.push({path:new URL(req.url()).pathname,body:req.postData()?req.postDataJSON():{}});
            await gate;
        }
        if(response===null) return route.abort('connectionreset');
        return route.fulfill({headers:{'X-Inertia':'true'},json:response});
    });
    async function visit(action) {
        await page.evaluate(()=>{window.reviewDone=false;document.addEventListener('inertia:finish',()=>window.reviewDone=true,{once:true});});
        await action();
        await page.waitForFunction(()=>window.reviewDone);
        await page.evaluate(()=>new Promise(done=>requestAnimationFrame(()=>requestAnimationFrame(done))));
    }
    async function write(control,label) {
        const start=writes.length;
        let release;
        gate=new Promise(resolve=>{release=resolve;});
        await visit(async()=>{
            const sent=page.waitForRequest(r=>r.method()==='POST',{timeout:5000});
            try {
                await control.press('Enter');
                await sent;
                await control.evaluate(el=>el.click());
                if(task==='queue') log('competing actions locked',await next.isDisabled() &&
                    await rows.first().isDisabled() && await button('Apply filters').isDisabled());
                if(label==='first') await shot('pending');
                if(task==='review-cancel') await page.evaluate(()=>document.querySelector('#app').__vue_app__.config.globalProperties.$inertia.cancelAll());
            } finally {release();}
        });
        log(label+' single write',writes.length===start+1,{sent:writes.slice(start)});
    }
    async function feedback(text) {
        const focused=await page.evaluate(()=>document.activeElement.matches('[role=alert]')?document.activeElement.innerText:'');
        log(text,focused.includes(text),{focused});
    }
    if(task==='review-duplicate') {
        response=queue();
        response.props.errors={ids:'Invalid selection'};
        if(await all.isEnabled())await all.check();
        await reject.evaluate(el=>el.click());
        await page.waitForTimeout(250);
        log('ambiguous IDs block the whole selection',writes.length===0 && await all.isDisabled() && await reject.isDisabled(),{writes});
        log('recovery link',await page.locator('main [role=alert] a[href="/review"]').isVisible());
    } else if(task==='review-route'||task==='review-return-duplicate') {
        await rows.first().check();
        response=queue();
        response.props.candidates=list(2);
        if(task==='review-route')response.url='/review?page=2';
        else response.props.candidates.data[1].id=2;
        response.props.flash={status:'1 candidates rejected.'};
        await write(reject,task);
        if(task==='review-return-duplicate')log('repeated ID disables selection',await all.isDisabled() && await reject.isDisabled());
        await feedback('not confirmed');
        log('suppress inconsistent receipt',!(await page.locator('body').innerText()).includes('1 candidates rejected.'));
    } else if(task==='review-cancel') {
        await rows.first().check();
        response=queue();
        await write(reject,'cancelled');
        await feedback('not confirmed');
        log('retain cancelled selection',await rows.first().isChecked() && await reject.isEnabled());
    } else if(task==='queue' || task==='review-stale') {
        await all.check();
        response=queue();
        response.url='/review?page=2';
        response.props.candidates=list(26,25,2);
        await visit(()=>next.press('Enter'));
        log('equal counts different page',await reject.isDisabled() && !await all.isChecked() && !await rows.and(page.locator(':checked')).count());
        await reject.scrollIntoViewIfNeeded();
        await shot('paged');
        if(task==='review-stale') {
            response.props.errors={ids:'Hidden selection refused'};
            if(await reject.isEnabled()) await visit(()=>reject.click());
            else await reject.evaluate(el=>el.click());
            log('no hidden rejection',writes.length===0,{writes});
            return checks;
        }
        if(await all.isChecked()) await all.uncheck();
        await rows.first().check();
        for(const message of ['First refusal','Repeated refusal']) {
            response.props.errors={ids:message};
            await write(reject,message==='First refusal'?'first':'retry');
            await feedback(message);
            log('retain current selection',await rows.first().isChecked());
        }
        response=queue();
        response.props.candidates=list(26);
        response.props.flash={status:'1 candidates rejected.'};
        await write(reject,'contradiction');
        await feedback('not confirmed');
        await shot('returned');
        log('only visible ID',writes.every(({body})=>body.status==='Rejected' && JSON.stringify(body.ids)==='[26]'));
        log('no false flash',!(await page.locator('body').innerText()).includes('1 candidates rejected.'));
    } else if(task==='withdraw') {
        await all.evaluate(el=>el.scrollIntoView({block:'center',behavior:'instant'}));
        // The 20px glyph sits inside a 44px label: the label is the target (WCAG 2.5.8 hit area).
        const target=await all.evaluate(el=>{
            const hitTarget=el.closest('label') ?? el;
            const b=hitTarget.getBoundingClientRect();
            const hit=Array.from({length:44},(_,y)=>{const top=document.elementFromPoint(b.x+22,b.top+y+0.5); return top!==null && hitTarget.contains(top);});
            return {width:b.width,height:b.height,hit:hit.filter(Boolean).length};
        });
        log('select all hit area',target.width>=44 && target.hit===44,target);
        await all.check();
        await all.uncheck();
        log('clear all',await reject.isDisabled());
        await rows.first().check();
        await rows.nth(1).check();
        response=queue();
        response.props.candidates=list(2);
        await page.evaluate(()=>new Promise(done=>document.querySelector('#app').__vue_app__.config.globalProperties.$inertia.reload({onFinish:()=>done()})));
        log('withdrawn',await rows.first().isChecked() && (await reject.innerText()).includes('1 selected'));
        response.props.filters.entity='race';
        response.url='/review?entity=race';
        await page.locator('select[name=entity]').selectOption('race');
        await visit(()=>button('Apply filters').click());
        log('filter clears even overlapping IDs',await reject.isDisabled());
        response.props.candidates=list(1,0,1,0);
        await visit(()=>button('Apply filters').click());
        log('empty filter recovery',await button('Apply filters').isVisible());
    } else if(task==='review-reset' || task==='review-receipt' || task==='review-scope') {
        await rows.first().check();
        if(task==='review-scope') {
            response=queue();
            response.props.filters.entity='race';
            response.url='/review?entity=race';
            response.props.candidates=list(2);
            response.props.flash={status:'1 candidates rejected.'};
            await write(reject,'other scope');
            await feedback('not confirmed');
        } else if(task==='review-reset') {
            response=null;
            await write(reject,'interrupted');
            await feedback('not confirmed');
            const i=errors.indexOf('Failed to load resource: net::ERR_CONNECTION_RESET');
            if(i>=0) errors.splice(i,1); else issues.push('missing reset');
        } else {
            response=queue();
            response.props.candidates=list(2);
            response.props.flash={status:'Saved'};
            await write(reject,'generic');
            await feedback('not confirmed');
            await rows.first().check();
            response.props.candidates=list(3);
            response.props.flash={status:'1 candidates rejected.'};
            await write(reject,'accepted');
            log('acknowledged count',(await page.locator('body').innerText()).includes('1 candidates rejected.'));
            log('selection cleared',await reject.isDisabled() && !await page.locator('[data-review-feedback]').count());
        }
    } else {
        const control=task.startsWith('reopen')?button(/Return to Pending|Returning…/):task==='decision' || task==='review-success'?button(/Confirm form Alternative/):button(/Reject this match/);
        response=make();
        response.props.errors={status:'Fixture refusal'};
        await write(control,'first');
        await feedback('Fixture refusal');
        await shot('refused');
        if(task==='race-review') log('reject only',!await page.locator('option[value=Confirmed], option[value=Aliased]').count() &&
            !await button(/Confirm this match|Create catalog record/).count() && writes[0].body.status==='Rejected');
        if(task==='decision') log('alternative ID',Number(writes[0].body.umamusume_id)===72 && writes[0].body.status==='Confirmed');
        response=queue();
        response.props.flash={status:task.startsWith('reopen')?'Candidate returned to Pending.':'Candidate resolved.'};
        if(task==='review-wrong') {
            response=make(detail,'/review/8');
            response.props.candidate.id=8;
            response.props.resolveUrl='/review/8';
            response.props.candidate.proposed_name='Different candidate';
            response.props.flash={status:'Candidate resolved.'};
        }
        if(task==='review-page') {
            response.url='/review?page=2';
            response.props.candidates=list(26,25,2);
        }
        if(task==='review-success'||task==='reopen-offpage') response.props.candidates=list(8);
        if(task==='reopen')response.props.candidates.data.reverse();
        await write(control,'return');
        if(task.startsWith('reopen')) log('displayed verdict',writes.length===2 && writes.every(w=>w.body.expected_status==='Rejected'));
        if(task==='reopen-offpage'){
            await feedback('not confirmed');
            log('no invented failure or success',writes.at(-1).path==='/review/7/reopen' && !await rows.and(page.locator('[value="7"]')).count() && !(await page.locator('body').innerText()).includes('Candidate returned to Pending.'));
        }
        else if(task==='reopen') log('reopened row',writes.at(-1).path==='/review/7/reopen' && await rows.and(page.locator('[value="7"]')).isVisible() && !await page.locator('[data-review-feedback]').count());
        else if(task==='review-success') log('resolution receipt',writes.at(-1).path==='/review/7' && writes.at(-1).body.status==='Confirmed' && Number(writes.at(-1).body.umamusume_id)===72 && (await page.locator('body').innerText()).includes('Server reports “Candidate resolved.”'));
        else await feedback('not confirmed');
    }
    return checks;
}
