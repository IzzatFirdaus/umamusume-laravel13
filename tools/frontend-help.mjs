import {captureStep} from './frontend-capture.mjs';
import { fixture, routes } from './frontend-lab-fixtures.mjs';
import { prepareReference } from './frontend-reference.mjs';

export function prepareHelp(pages) {
    prepareReference(pages,'ledger');
    routes['Database/Sources'][0]='/database/sources';
    routes['Database/Sources'][1].matrixVerifiedAt='2026-01-15';
    const first=routes['Database/Sources'][1].fetched[0];
    first.name='Undated reference ledger with an extended label and no provenance date';
    first.note='No date available for the previously referenced source';
    routes['Database/Index'][1]={
        areas:[
            ['Trainees','trainees','Fetched',4,6,null,'Aptitudes, costumes, base stats and growth rows.'],
            ['Support Cards','supports','Fetched',5,5,null,'Seven types, effect ladders, limit-break stages.'],
            ['Skills','skills','Fetched',0,0,null,'Engine conditions, base costs, hint ladders.'],
            ['Races','races','Fetched',4,4,null,'Grade, surface, distance band, fan thresholds.'],
            ['Events','events','Transcribed',null,null,'Reference','Recurring live-event types and their cadence.'],
            ['Scenarios','scenarios','Config',2,null,null,'Caps, panels, live-on-Global dates, rulesets.'],
            ['Shop Items','shop-items','Transcribed',null,null,'Trackblazer',"Costs, effects and one publisher's ratings."],
            ['Sparks','sparks','Transcribed',null,null,'Inheritance','Blue, pink and white factor families and their grades.'],
            ['Data sources','sources','Config',null,null,'Ledger','Every source, the date each was read, and what it fed.'],
        ].map(([label,path,source,count,recorded,tag,description])=>({label,url:'/database/'+path,source,count,recorded,tag,description})),
        matrix:{state:'Stale',verified_at:'2026-01-15',source:'Synthetic matrix'},
    };
    return 'Help';
}

export async function helpProbe({page,mode,theme,origin,issues,name,output}) {
    page.setDefaultTimeout(10000);
    const checks=[];
    for(const component of ['Database/Sources','Database/Index']) {
        const url=routes[component][0];
        await page.route(origin+url,route=>{
            if(route.request().method()!=='GET'||!route.request().headers()['x-inertia']) return route.fallback();
            return route.fulfill({headers:{'X-Inertia':'true'},json:{
            component,props:fixture(component,mode,theme,null,url),url,version:'lab',
        }});
        });
    }
    const snap=async (step)=>{
        await page.evaluate(()=>document.fonts.ready);
        const metrics=await page.evaluate(()=>{
            const nav=document.querySelector('nav[aria-label="Reference data areas"]');
            const link=nav?.querySelector('[aria-current=page]');
            const r=link?.getBoundingClientRect();
            const n=nav?.getBoundingClientRect();
            return {width:innerWidth,doc:document.documentElement.scrollWidth,focus:document.activeElement.id||document.activeElement.tagName,
                current:link?.innerText,navRight:n?.right,linkRight:r?.right,navLeft:n?.left,linkLeft:r?.left,navTargets:nav?[...nav.querySelectorAll('a')].map(a=>a.offsetHeight):[],
                keyBorders:[...document.querySelectorAll('kbd')].map(k=>k.getClientRects().length),
                explanations:[...document.querySelectorAll('kbd')].map(k=>k.closest('th')?.nextElementSibling?.clientWidth),
                h2:[...document.querySelectorAll('h2')].map(h=>h.innerText)};
        });
        checks.push({step,...metrics});
        if(step!=='help') {
            if(metrics.current!==(step==='sources'?'Sources':'Database')) issues.push('wrong current page '+step);
            if(metrics.linkRight>metrics.navRight || metrics.linkLeft<metrics.navLeft) issues.push('current area offscreen '+step);
            if(metrics.navTargets.length!==10 || metrics.navTargets.some(h=>h<44)) issues.push('area targets '+step);
        }
        if(metrics.doc>metrics.width) issues.push('overflow '+step);
        await captureStep(page,{path:output+'/'+name+'-'+step+'.png',fullPage:true});
    };
    const nav=page.getByRole('navigation',{name:'Reference data areas'});
    const history=page.locator('#sources-history-filter');
    const rows=page.locator('tr[data-source]');
    const link=page.getByRole('link',{name:'Open the source ledger'});
    await link.focus();
    await snap('help');
    await link.press('Enter');
    await history.waitFor();
    await snap('sources');
    await history.selectOption('unknown');
    if(await rows.count()!==1 || !await rows.locator('[data-history-state=unknown]').isVisible()) issues.push('unknown membership');
    await page.locator('#sources-read-filter').selectOption('dated');
    await page.getByText('0 of 3 sources match.',{exact:true}).waitFor();
    await page.getByRole('button',{name:'Clear filters'}).last().press('Enter');
    await page.locator('#sources-kind-filter:focus').waitFor();
    if(await rows.count()!==3) issues.push('clear filters');
    await history.selectOption('unknown');
    await nav.getByRole('link',{name:'Database'}).press('Enter');
    const tiles=page.getByRole('navigation',{name:'Reference data',exact:true});
    await tiles.waitFor();
    await snap('hub');
    if(await tiles.getByRole('link').count()!==9) issues.push('hub membership');
    await page.goBack();
    await history.waitFor();
    checks.push({returnedFilter:await history.inputValue(),rows:await rows.count()});
    if(await history.inputValue()!=='unknown'||await rows.count()!==1)issues.push('provenance filter lost on Back');
    await captureStep(page,{path:output+'/'+name+'-back.png',fullPage:true});
    await page.goForward();
    await tiles.getByRole('link',{name:'Data sources'}).press('Enter');
    await history.waitFor();
    if(await rows.count()!==3) issues.push('fresh ledger');
    return checks;
}
