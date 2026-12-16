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
        {q:'Fixture',server:'Global',servers:['Global','JP'],serverCount:total},
        id=>({id,name:'Fixture '+id,char_name:'Fixture '+id,title:null,url:'/support-cards/'+id,artworkURL:null,rarity_label:'SSR',
            rarity_stars:'',rarity_word:'SSR',type:'speed',type_label:'Speed',release_status:'GlobalReleased',effects:[],friendship:null})],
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
    return key;
}

export async function pagingProbe({page,component,mode,theme,url,origin,issues,output,name}) {
    page.setDefaultTimeout(4000);
    const checks=[], path=url.split('?')[0], expected=new URLSearchParams(url.split('?')[1]);
    const pager=page.locator('[data-region=pager]');
    if(total===1) {
        const status=await pager.isVisible()?await pager.getByRole('status').innerText():null;
        const noun={'Catalog/Index':'trainee','SupportCards/Index':'card','Skills/Index':'skill'}[component];
        if(noun ? !status?.includes('of 1 '+noun+' Page 1 of 1') : status!==null) issues.push('single total noun or pager visibility');
        return [{status}];
    }
    await page.route(origin+path+'**',async route=>{
        const request=route.request(), req=new URL(request.url());
        if(request.method()!=='GET'||req.pathname!==path) return route.abort();
        const next=req.pathname+req.search;
        const props={...fixture(component,mode,theme,null,next),...rows(component,next)};
        await route.fulfill({headers:{'X-Inertia':'true'},json:{component,props,url:next,version:'lab'}});
    });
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
        if(index===1) await captureStep(page,{path:output+'/'+name+'-second.png',fullPage:true});
    }
    return checks;
}
