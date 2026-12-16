import { captureStep } from './frontend-capture.mjs';
// Keyboard journeys for recorded careers. Never forward a request to a server.
import { routes } from './frontend-lab-fixtures.mjs';
import { prepareHistory } from './frontend-history.mjs';

export const records = ['compare-date', 'compare-axis', 'compare-equal', 'compare-zero', 'career-list', 'career-result', 'entry-empty', 'entry-draft', 'saved-pairs'];

export function prepareRecords(task, pages) {
    if (task.startsWith('compare-')) {
        const key = 'Veterans/Compare';
        const axes = ['Turf','Dirt','Sprint','Mile','Medium','Long','Front Runner','Pace Chaser','Late surger','End closer']
            .map(label=>({label,key:label.toLowerCase().replace(' ','_')}));
        const columns = [1,2].map(id=>{
            const recorded = task === 'compare-zero' && id === 2;
            return {
                id, run_id:id, label:'Fixture '+id, trainee:'Fixture '+id, trainee_ja:null,
                scenario_label:'URA Finale', status_label:'Completed',
                saved_at:task==='compare-date' && id===1 ? 'Jan 2, 2026' : 'Jan 1, 2026',
                blue:0, pink:0, unique:0, tags:[], notes:null, hasSelection:recorded,
                builder_url:recorded?'/legacy/'+id:null, veteran_url:'/veterans/'+id,
                career:{turns:72,energy:null,fans:0}, stats:{Speed:300,Stamina:300,Power:300,Guts:300,Wit:300},
                counts:{skills:0,races:0}, aptitudes:axes.map(axis=>({...axis,
                    letter:axis.key==='turf' ? (task==='compare-axis' && id===1?'B':'A') : null})),
            };
        });
        routes[key]=['/veterans/compare?veterans%5B%5D=2&veterans%5B%5D=1',
            {...pages[key][1],columns,selected:[2,1],aptitude_axes:axes,library_url:'/veterans'}];
        return key;
    }
    if (task === 'career-result') {
        const key = prepareHistory(pages, 'historyResult');
        const { races } = routes[key][1];
        races.counts.completed = 2;
        races.counts.placement_unrecorded = 1;
        races.rows.push({id:2, title:'Fixture open', tier:null, placement:null, turn:3});
        return key;
    }
    if (task.startsWith('entry-')) {
        routes['Career/Snapshot/Entry'] = ['/career/snapshot', {hasDraft:task === 'entry-draft'}];
        return 'Career/Snapshot/Entry';
    }
    if (task === 'saved-pairs') {
        const pairs = [1, 2].map(id => ({
            run_id:id, trainee:'Fixture trainee', scenario_label:'URA Finale', pair_label:id === 1 ? 'ライスシャワー' : 'ライスシャワー × Special Week',
            parent_a:'ライスシャワー', parent_b:id === 1 ? null : 'Special Week',
            blue_grades:id === 1 ? 'No blue Spark recorded' : 'Speed ★★', builder_url:'/legacy/'+id,
        }));
        routes['Legacy/Index'][1].pairs = pairs;
        routes['Legacy/Index'][1].totalCount = pairs.length;
        return 'Legacy/Index';
    }
    const data = ['Active','Retired','Completed'].map((status,i) => ({
        id:i+1, name:'Fixture '+status, artworkURL:null, trainee_ja:'ライスシャワー', card_title:null,
        rarity:null, scenario_label:'URA Finale', status, status_label:status, turn_index:[0,5,72][i],
        turn_count:72, position_label:null, url:'/training-runs/'+(i+1)+'/cockpit', result_url:'/training-runs/'+(i+1)+'/result',
    }));
    const props = routes['Runs/Index'][1];
    props.runs = {...props.runs,data,total:3,from:1,to:3};
    return 'Runs/Index';
}

export async function recordProbe({task,page,origin,issues,output,name}) {
    const checks = [];
    const check = (label, pass, reading) => {
        checks.push({label,pass,reading});
        if (!pass) issues.push(label);
    };
    const main = page.locator('main');
    if (task.startsWith('compare-')) {
        const equal = task==='compare-equal';
        const summaries = await main.getByRole('note').filter({hasText:/share every value/}).allTextContents();
        check('summary agrees with matrix', equal ? summaries.some(t=>t.includes('Nothing decisive')) : summaries.length===0, summaries);
        const field = {'compare-axis':'Turf','compare-date':'Saved','compare-zero':'Blue Sparks','compare-equal':'Turf'}[task];
        const expected = {'compare-axis':['A','B'],'compare-date':['Jan 1, 2026','Jan 2, 2026'],
            'compare-zero':['0','N/A'],'compare-equal':['A','A']}[task];
        const row = main.getByRole('rowheader',{name:field,exact:true}).locator('..');
        const narrow = await page.evaluate(() => window.innerWidth < 1024);
        const read = async index=>{
            const headings=await main.locator('thead th:visible a').allInnerTexts();
            const cells=(await row.locator('td:visible').allInnerTexts()).map(t=>t.split(', No Legacy')[0].trim());
            const count=narrow?1:2;
            check('career order and values '+index, headings.length===count && headings.every((h,i)=>
                h==='Fixture '+(2-index-i) && cells[i]===expected[index+i]),{headings,cells});
            if(!narrow)check('matrix verdict',equal?cells[2]==='same':!!cells[2] && cells[2]!=='same',cells[2]);
        };
        await read(0);
        if(narrow){
            const next=main.getByRole('button',{name:'Next career'});
            await next.focus();
            for(const i of [1,0]){
                await page.keyboard.press('Enter');
                await read(i);
                check('pager focus retained',await next.evaluate(el=>el===document.activeElement));
            }
        }
        return checks;
    }
    let link, path;
    if (task === 'career-result') {
        const region = main.getByRole('region',{name:'Completed races'});
        await region.focus();
        const finishes = await region.locator('tbody tr td:nth-child(3)').allInnerTexts();
        check('known and unrecorded finishes', finishes.join('|') === '1st|N/A', finishes);
        check('separate absent count', (await main.getByText('Finishes not recorded',{exact:true}).locator('..').locator('dd').innerText()).trim()==='1');
        await captureStep(page,{path:output+'/'+name+'-finishes.png'});
        link = main.getByRole('link',{name:'Back to Cockpit',exact:true}).last();
        path = '/training-runs/1/cockpit';
    } else if (task.startsWith('entry-')) {
        const nav = page.getByRole('navigation',{name:'Snapshot steps'});
        const draft = task === 'entry-draft';
        check('review availability', draft ? !await nav.locator('button:disabled').count() :
            await nav.getByRole('button',{name:'Review'}).isDisabled() && await page.locator('#snapshot-review-hint').isVisible());
        link = nav.getByRole('link',{name:draft?'Review':'Setup'});
        path = '/career/snapshot/'+(draft?'review':'setup');
    } else {
        const pairs = task === 'saved-pairs';
        const rows = (pairs ? main.getByRole('region',{name:'Saved legacies, scrollable'}) : main).locator('tbody tr');
        const readings = await rows.evaluateAll(rs => rs.map(row => ({
            text:row.innerText, href:row.querySelector('a')?.getAttribute('href'),
        })));
        const labels = pairs ? ['N/A','Speed ★★'] : ['N/A','Retired at turn 5','Finished'];
        const paths = pairs ? ['/legacy/1','/legacy/2'] :
            ['/training-runs/1/cockpit','/training-runs/2/result','/training-runs/3/result'];
        check('distinct rows and destinations', readings.length===labels.length &&
            readings.every((r,i)=>r.text.includes(labels[i]) && r.href===paths[i]),readings);
        link = rows.last().getByRole('link',{name:pairs?'Open':'Result'});
        path = paths.at(-1);
    }
    await link.focus();
    await page.keyboard.press('Shift+Tab');
    await page.keyboard.press('Tab');
    const focused = await link.evaluate(el=>{
        const r=el.getBoundingClientRect();
        const points = [r.left+2, r.left+r.width/2, r.right-2];
        return {visible:el===document.activeElement && el.matches(':focus-visible'),
            hits:points.map(x=>el.contains(document.elementFromPoint(x,r.top+r.height/2)))};
    });
    check('keyboard destination',focused.visible && focused.hits.every(Boolean) && await link.getAttribute('href')===path,{path,...focused});
    await captureStep(page,{path:output+'/'+name+'-destination.png'});
    // Stop at the outgoing GET. Do not infer destination rendering from the placeholder.
    await page.route(origin+path,route=>route.fulfill({status:204}),{times:1});
    const [request] = await Promise.all([page.waitForRequest(origin+path,{timeout:4000}),page.keyboard.press('Enter')]);
    check('outgoing GET',request.method()==='GET',request.method());
    return checks;
}
