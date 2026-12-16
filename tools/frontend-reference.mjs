import {captureStep} from './frontend-capture.mjs';
// Synthetic, loopback-only consumers. No source URL is fetched.
import { fixture, routes } from './frontend-lab-fixtures.mjs';

const source = 'https://example.invalid/fixture';
const day = '2026-01-15';
const skillURL = '/skills/81';
const fromSearch = '/skills/81?from=%2Fdatabase%2Fskills&search=Zero&page=2';
export const references = { skill:'Skills/Show', ledger:'Database/Sources', catalog:'Catalog/Show', support:'SupportCards/Show' };

export function prepareReference(pages, task) {
    const component = references[task];
    routes[component] = pages[component];
    const props = routes[component][1];
    if (task === 'skill') {
        routes[component][0]=fromSearch;
        Object.assign(props.skill,{id:81,name:'Zero cost',sp_cost:0,description:'Synthetic description'});
        props.hintLadder.rows.forEach(row=>row.price=0);
        routes['Database/Skills'] = pages['Database/Skills'];
        Object.assign(routes['Database/Skills'][1],{search:'Zero',searchKey:'zero'});
    } else if (task === 'catalog') {
        props.provenance = ['first','second'].map(key=>({
            source_key:key, url:source+'/'+key, fetched_at_display:day,
        }));
    } else if (task === 'support') {
        Object.assign(props.card,{source_url:source,fetched_at_display:day,name:'Fixture support',type:'speed',type_label:'Speed'});
        props.hinted = {stored:true,unlinked:0,skills:[
            {name:'Zero cost',sp_cost:0,is_unique:false,url:skillURL},
            {name:'Unpriced',sp_cost:null,is_unique:false,url:'/skills/82'},
        ]};
        routes['Skills/Show'] = pages['Skills/Show'];
        Object.assign(routes['Skills/Show'][1].skill,{id:81,name:'Zero cost',sp_cost:0,description:'Synthetic description'});
        routes['Skills/Show'][1].hintLadder.rows.forEach(row=>row.price=0);
    } else {
        const base = {url:source, note:'Synthetic observation',conflicts:[],open_conflict_count:0,
            in_open_conflict:false,history_involvement:'none',resolved_conflicts:[],history_involvement_note:'No record'};
        props.fetched = [
            {...base,name:'Undated',tier:null,fetched_at:null,channel:null,history_involvement:'unknown',history_involvement_note:'Not established'},
            {...base,name:'Dated',tier:'A',fetched_at:day,channel:'inline'},
        ];
        props.transcribed = [{...base,name:'Manual',tier:'B',anchored_at:day}];
    }
    return component;
}

export async function referenceProbe({page,component,mode,theme,origin,issues,name,output}) {
    page.setDefaultTimeout(5000);
    const checks=[];
    if (component === references.skill) {
        const back='/database/skills?search=Zero&page=2';
        await page.route(origin+back,route=>route.fulfill({headers:{'X-Inertia':'true'},json:{
            component:'Database/Skills',props:fixture('Database/Skills',mode,theme,null,back),url:back,version:'lab',
        }}));
        await backToList(page,origin,back,checks,issues);
    } else if (component === references.ledger) {
        const rows=page.locator('tr[data-source]');
        const verify=async expected=>{
            const names=await rows.evaluateAll(items=>items.map(item=>item.dataset.source).sort());
            checks.push({names});
            if (String(names)!==String(expected)) issues.push('ledger membership');
        };
        await verify(['Dated','Manual','Undated']);
        await page.locator('[data-source=Undated] [data-history-state=unknown]').getByText('Not established').waitFor();
        await page.locator('#sources-history-filter').selectOption('unknown');
        await verify(['Undated']);
        await page.locator('#sources-read-filter').selectOption('dated');
        await verify([]);
        await page.getByText('0 of 3 sources match.',{exact:true}).waitFor();
        const clear=page.getByRole('button',{name:'Clear filters'});
        await clear.last().press('Enter');
        await page.getByText('3 sources.',{exact:true}).waitFor();
        const focus=await page.evaluate(()=>document.activeElement.id || document.activeElement.tagName);
        checks.push({focus});
        if(focus!=='sources-kind-filter') issues.push('empty recovery lost focus');
        await verify(['Dated','Manual','Undated']);
        await page.locator('#sources-kind-filter').selectOption('transcribed');
        await page.locator('#sources-tier-filter').selectOption('B');
        await verify(['Manual']);
        await clear.first().press('Enter');
        await verify(['Dated','Manual','Undated']);
        if(!await clear.first().evaluate(button=>button===document.activeElement)) issues.push('persistent clear lost focus');
    } else {
        const catalog=component===references.catalog;
        const disclosure=page.locator(catalog?'#provenance':'details').filter({hasText:catalog?'2 fetched sources':'Fetched source'}).last();
        const toggle=disclosure.locator('summary');
        await toggle.press('Enter');
        const links=await disclosure.locator('a:visible').evaluateAll(items=>items.map(item=>item.href));
        checks.push({links});
        if(String(links)!==String(catalog?[source+'/first',source+'/second']:[source])) issues.push('source disclosure');
        await toggle.press('Space');
        if(await disclosure.locator('a:visible').count()) issues.push('disclosure stayed open');
        if(!catalog) {
            const zero=page.getByRole('link',{name:'Zero cost',exact:true}).first();
            const unknown=page.getByRole('link',{name:'Unpriced',exact:true}).first();
            if(!(await zero.locator('..').innerText()).includes('0 SP') ||
                !(await unknown.locator('..').innerText()).includes('N/A SP')) issues.push('price conflation');
            for(const [url,key] of [[skillURL,'Skills/Show'],['/skills','Skills/Index']]) {
                await page.route(origin+url,route=>route.fulfill({headers:{'X-Inertia':'true'},json:{
                    component:key,props:fixture(key,mode,theme,null,url),url,version:'lab',
                }}));
            }
            await zero.press('Enter');
            await backToList(page,origin,'/skills',checks,issues);
        }
    }
    if(await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth)) issues.push('reference overflow');
    await captureStep(page,{path:output+'/'+name+'-after.png'});
    return checks;
}

async function backToList(page,origin,back,checks,issues) {
    const button=page.getByRole('link',{name:'Back to search'});
    await button.waitFor();
    const href=await button.getAttribute('href');
    checks.push({href});
    if(href!==back) issues.push('wrong return path');
    else {
        await button.press('Enter');
        await page.waitForURL(origin+back);
    }
}
