import {captureStep} from './frontend-capture.mjs';
import { fixture, routes } from './frontend-lab-fixtures.mjs';

const total=process.argv.includes('--single')?1:5;
const lists = {
    'page-veterans':['Veterans/Index','/veterans','veterans','search=Fixture&order=oldest',25,
        {filters:{search:'Fixture',scenario:null,tag:null},order:'oldest'},
        id=>({id,run_id:id+100,label:'Career '+id,trainee:'Fixture '+id,scenario_label:'URA Finale',status_label:'Completed',
            tags:['Fixture'],veteran_url:'/veterans/'+id,portrait_url:null,saved_at:null,blue:0,pink:1,unique:0,
            used_as_parent_count:0,transfer_url:null})],
    'page-trainees':['Catalog/Index','/umamusume','umamusumes','search=Fixture',6,{search:'Fixture'},
        id=>({id,slug:'fixture-'+id,name:'Fixture '+id,name_ja:null,release_status:'GlobalReleased',release_status_label:'Global',
            max_rarity:null,artworkURL:null,default_form:null,aptitude_summary:null,form_count:0})],
    'page-support':['SupportCards/Index','/support-cards','cards','q=Fixture&server=Global',25,
        {q:'Fixture',server:'Global',servers:['Global','JP'],serverCount:total,
            // SupportCardController::typeCounts emits all seven rows even for empty types.
            typeCounts:Object.entries({speed:'Speed',stamina:'Stamina',power:'Power',guts:'Guts',
                intelligence:'Wit',friend:'Pal',group:'Group'}).map(([type,label])=>({
                    type,label,r:0,sr:0,ssr:type==='speed'?total:0,global_ssr:type==='speed'?total:0,
                }))},
        id=>({id,name:'Fixture '+id,char_name:'Fixture '+id,title:null,url:'/support-cards/'+id,artworkURL:null,rarity_label:'SSR',
            rarity_stars:'',rarity_word:'SSR',type:'speed',type_label:'Speed',release_status:'Global',effects:[],friendship:null})],
    'page-skills':['Skills/Index','/skills','skills','search=Fixture&scope=all',25,
        {search:'Fixture',searchKey:'fixture',release_status_counts:{global:total,japan_only:0,other:0}},
        id=>({id,name:'Fixture '+id,name_ja:null,is_unique:false,type:null,type_withheld:false,sp_cost:null,description:null,
            release_status:'GlobalReleased',conditions:[]})],
};

function rows(component, url) {
    const [,,key,,fallback,,row] = Object.values(lists).find(([name])=>name===component);
    const params=new URLSearchParams(url.split('?')[1]);
    const size=Number(params.get('pageSize') ?? fallback), current=Number(params.get('page') ?? 1);
    const start=(current-1)*size, data=Array.from({length:total},(_,i)=>i+1).slice(start,start+size).map(row);
    return {[key]:{data,total,from:data.length?start+1:null,to:data.length?start+data.length:null,
        current_page:current,last_page:Math.ceil(total/size),per_page:size},...(key==='cards'?{pageSize:size}:{})};
}

export function preparePaging(pages,task) {
    const [key,path,,filters,,props]=lists[task];
    const url=path+'?'+filters+'&pageSize=2';
    routes[key]=[url,{...(routes[key]??pages[key])[1],...props,totalCount:total,...rows(key,url)}];
    if(task==='page-veterans'){
        const record=structuredClone(pages['Veterans/Show'][1]);
        Object.assign(record.veteran,{id:3,run_id:103,trainee:'Fixture 3',veteran_url:'/veterans/3',status_label:'Completed'});
        record.libraryUrl='/veterans';
        routes['Veterans/Show']=['/veterans/3',record];
    }
    return key;
}

export async function pagingProbe({page,component,mode,theme,url,origin,issues,output,name}) {
    page.setDefaultTimeout(4000);
    const checks=[], path=url.split('?')[0], expected=new URLSearchParams(url.split('?')[1]);
    const pager=page.locator('[data-region=pager]');
    if(component==='SupportCards/Index'){
        const types=page.getByRole('region',{name:'The seven types, scrollable'}).getByRole('table');
        const heads=await types.getByRole('columnheader').allTextContents();
        const rows=await types.locator('tbody tr').evaluateAll(rs=>rs.map(r=>r.cells.length));
        if(heads.join('|')!=='Type|JP R/SR/SSR|Global SSR'||rows.length!==7||rows.some(n=>n!==3))
            issues.push('seven-type header associations');
        const ax=await types.ariaSnapshot();
        if(!ax.includes('table "The seven types"')||await types.getByRole('rowheader').count()!==7)issues.push('type labels');
        checks.push({heads,rows,ax});
    }
    if(total===1) {
        const status=await pager.isVisible()?await pager.getByRole('status').innerText():null;
        const noun={'Catalog/Index':'trainee','SupportCards/Index':'card','Skills/Index':'skill'}[component];
        if(noun ? !status?.includes('of 1 '+noun+' Page 1 of 1') : status!==null) issues.push('single total noun or pager visibility');
        return [...checks,{status}];
    }
    await page.route(origin+path+'**',async route=>{
        const request=route.request(), req=new URL(request.url());
        if(request.method()!=='GET'||req.pathname!==path) return route.abort();
        const next=req.pathname+req.search;
        const props={...fixture(component,mode,theme,null,next),...rows(component,next)};
        await route.fulfill({headers:{'X-Inertia':'true'},json:{component,props,url:next,version:'lab'}});
    });
    if(component==='Veterans/Index'){
        await page.route(origin+'/veterans/3',route=>route.fulfill({headers:{'X-Inertia':'true'},json:{
            component:'Veterans/Show',props:fixture('Veterans/Show',mode,theme,null,'/veterans/3'),url:'/veterans/3',version:'lab'}}));
        await page.locator('#compare-1').press('Space');
    }
    for(const [index,n] of [1,2,3,2].entries()){
        if(index){
            const button=pager.getByRole('button',{name:index===3?'Previous':'Next'});
            await button.press('Enter');
            await page.waitForURL(u=>u.searchParams.get('page')===String(n));
        }
        const actual=new URL(page.url());
        const status=await pager.isVisible()?await pager.getByRole('status').innerText():null;
        const body=await page.locator('main').innerText();
        checks.push({url:actual.pathname+actual.search,status,focused:await page.evaluate(()=>document.activeElement.tagName)});
        if(component==='Veterans/Index'&&!status?.includes('5 veterans')) issues.push('Veteran count agreement');
        for(const [key,value] of expected) if(actual.searchParams.get(key)!==value) issues.push('lost '+key);
        if(!status?.toLowerCase().includes('page '+n+' of 3')||!body.includes('Fixture '+(2*n-1))) {
            issues.push('wrong page slice '+n);
            await captureStep(page,{path:output+'/'+name+'-failure.png',fullPage:true});
            break;
        }
        if(n===3&&checks.at(-1).focused==='BODY')issues.push('pager focus lost');
        if(n===3&&!(await pager.getByRole('button',{name:'Next'}).isDisabled())) issues.push('last page Next enabled');
        if(index===1&&component==='Veterans/Index'){
            let prior;
            const state=async(label)=>{
                await page.waitForTimeout(320);
                const data=await page.evaluate(()=>({url:location.pathname+location.search,scrollY,left:document.querySelector('[aria-label="Veterans, scrollable"]').scrollLeft,checked:document.querySelector('#compare-3')?.checked,
                    selected:document.body.innerText.match(/\d+ selected/)?.[0],search:document.querySelector('input[name=search]')?.value}));
                checks.push({label,...data});
                if(label==='before')prior=data;
                else if(prior.url!==data.url||prior.search!==data.search||prior.scrollY!==data.scrollY||prior.left!==data.left) issues.push(label+' history state');
                if(!data.checked||data.selected!=='2 selected') issues.push(label+' selection lost');
                await captureStep(page,{path:output+'/'+name+'-'+label+'.png'});
            };
            await page.locator('#compare-3').press('Space');
            const detail=page.getByRole('link',{name:'Open Career 3'});
            await detail.focus();
            await state('before');
            await detail.press('Enter');
            await page.waitForURL('**/veterans/3');
            await page.goBack();
            await detail.waitFor();
            await state('back');
            await page.goForward();
            await page.waitForURL('**/veterans/3');
            await page.goBack();
            await detail.waitFor();
            await state('back-again');
        }
        if(index===1) await captureStep(page,{path:output+'/'+name+'-second.png',fullPage:true});
    }
    return checks;
}
