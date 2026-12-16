import { prepareReference } from './frontend-reference.mjs';
import { routes } from './frontend-lab-fixtures.mjs';
import { captureStep } from './frontend-capture.mjs';

export const tableTasks=['table-sources','table-empty','table-compare','table-unpriced'];
export function prepareTables(pages,task) {
    const sources=task==='table-sources'||task==='table-empty';
    const key=prepareReference(pages,sources?'ledger':'skill');
    const data=routes[key][1];
    if(sources){
        routes[key][0]='/database/sources';
        if(task==='table-sources'){
            const question='Which reading applies to the extended synthetic training reference?';
            const conflict={id:'open-1',question,claims:['Earlier record states one.','Later record states two.'],state:'open',affected_sources:['Dated','Manual'],evidence_available:true};
            data.conflicts=[conflict];
            for(const row of [data.fetched[1],data.transcribed[0]])Object.assign(row,{conflicts:[question],open_conflict_count:1,in_open_conflict:true});
        }
        return key;
    }
    const priced=task==='table-compare';
    routes[key][0]='/skills/81'+(priced?'?compare=82':'');
    Object.assign(data.skill,{name:'Academy Autumn Sprint',type:'Speed',sp_cost:priced?100:null,rarity:1});
    data.catalogueCount=priced?2:1;
    data.related.sameClassCode=priced?1:0;
    data.related.sameClassCodeAndType=0;
    data.related.typeFilter={url:'/skills?type=Speed',label:'Search the skills of this type'};
    if(priced) {
        data.compareSkill={...data.skill,id:82,name:'Long Distance Academy Relay',sp_cost:null,type:'Stamina'};
        data.compareDiff={type:true,rarity:false,is_unique:false,sp_cost:true,name:true,name_ja:false,description:false,condition_groups:false,hintLadder:true};
    }
    // Synthetic outputs, including the base row. HintDiscount::priceLadder and config/uma.php.
    data.hintLadder={measuredAt:'Nov 2, 2026',rows:['None','Lv1','Lv2','Lv3','Lv4','Lv Max'].map((label,i)=>({
        label,key:['none','lv1','lv2','lv3','lv4','max'][i],discount:[0,10,20,30,35,40][i],price:priced?[100,90,80,70,65,60][i]:null,
    }))};
    return key;
}

export async function tableProbe({page,task,issues,output,name}) {
    const sources=task.startsWith('table-s')||task==='table-empty';
    const region=page.locator(sources?'[aria-labelledby="sources-ledger"]':'[aria-labelledby="hint-ladder"]');
    const checks=[];
    const shot=async (target,step)=>{
        await target.evaluate(el=>el.scrollIntoView({block:el.clientHeight>innerHeight/2?'start':'center',behavior:'instant'}));
        await captureStep(page,{path:output+'/'+task+'-'+name+'-'+step+'.png'});
    };
    for(const table of await page.locator('main table').all()){
        const info=await table.evaluate(el=>({
            columns:[...el.querySelectorAll('thead th')].map(th=>th.innerText),
            rows:[...el.tBodies[0].rows].map(row=>[row.cells.length,row.cells[0].scope,row.cells[0].innerText]),
            overflow:[...el.querySelectorAll('td,th')].filter(c=>c.scrollWidth>c.clientWidth+1).map(c=>c.innerText),
        }));
        const ax=await table.ariaSnapshot();
        checks.push({...info,ax});
        if(!info.rows.length)issues.push('empty table');
        if(info.rows.some(([n,scope])=>n!==(info.columns.length||2)||scope!=='row'))issues.push('table cell association');
        if(info.overflow.length)issues.push('cell overflow');
        if(!ax.includes('rowheader')&&info.rows.length)issues.push('missing AX rowheader');
        if(info.columns.length&&!ax.includes('columnheader'))issues.push('missing AX columnheader');
    }
    if(sources){
        const open=page.locator('[aria-labelledby="conflicts-heading"]');
        await shot(open,'conflict');
        if(await open.locator('tbody tr').count()!==(task==='table-empty'?0:1))issues.push('conflicts');
        if(task==='table-empty'&&!await open.getByText(/No disagreement is recorded as open/).isVisible())issues.push('missing empty note');
    } else {
        if(await region.locator('thead th').count()!==(task==='table-unpriced'?2:3)||await region.locator('tbody tr').count()!==6)issues.push('ladder shape');
        if(await region.getByRole('table',{name:/Hint level/}).count()!==1)issues.push('missing AX ladder');
    }
    await shot(region,'primary');
    if(task==='table-compare')await shot(page.locator('section[aria-labelledby="compare"]'),'compare');
    if(sources||task==='table-compare'){
        const panel=sources?region:page.locator('[aria-label="Skill comparison, scrollable"]');
        await panel.focus();
        const before=await panel.evaluate(el=>[el.clientWidth,el.scrollWidth,el.scrollLeft]);
        await page.keyboard.press('ArrowRight');
        await page.waitForTimeout(300);
        const after=await panel.evaluate(el=>[el.scrollLeft,el===document.activeElement]);
        checks.push({before,after});
        if(!after[1]||(before[1]>before[0]&&after[0]<=before[2]))issues.push('keyboard region');
    }
    if(task==='table-compare'){
        const comparison=page.locator('section[aria-labelledby="compare"]');
        const legend=await comparison.locator('p').last().innerText();
        if(!['Type','Class code','Unique','Base SP cost','Condition','Precondition'].every(label=>legend.includes(label))
            ||await comparison.locator('[data-differs]').count()!==2)issues.push('comparison marker scope');
        const inks=await page.locator('[aria-labelledby="compare"] a,[data-differs]').evaluateAll(els=>els.map(el=>{
            const layers=[];
            for(let p=el;p;p=p.parentElement){
                const {backgroundColor,backgroundImage}=getComputedStyle(p);
                if(backgroundColor!=='rgba(0, 0, 0, 0)'||backgroundImage!=='none')layers.push([backgroundColor,backgroundImage!=='none']);
                if(backgroundColor.startsWith('rgb('))break;
            }
            return {text:el.innerText,color:getComputedStyle(el).color,size:getComputedStyle(el).fontSize,layers};
        }));
        checks.push({inks});
        if(inks.length!==3)issues.push('comparison markers or action');
    }
    return checks;
}
