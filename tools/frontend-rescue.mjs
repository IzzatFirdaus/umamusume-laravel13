import { captureStep } from './frontend-capture.mjs';
import { cockpit } from './frontend-lab-career.mjs';
import { routes } from './frontend-lab-fixtures.mjs';

export function rescueFixture() {
    const props = cockpit('GOOD');
    delete props.performance;
    routes['Career/Cockpit'] = [props.run.cockpit_url, props];
    return 'Career/Cockpit';
}

// Start at Inertia's rescued state. No request ever reaches an application.
export async function retryPerformance({page, component, url, origin, issues, output, name}) {
    const checks = [];
    page.setDefaultTimeout(4500);
    const panel = page.getByRole('region', {name:'Performance', exact:true});
    const button = panel.getByRole('button', {name:'Retry'});
    const heading = panel.getByRole('heading', {name:'Performance'});
    const performance = cockpit('GOOD').performance;
    performance.types = ['Dance','Passion','Vocals','Visuals','Composure'];
    for (const step of ['refused','moved','success']) {
        const recovered = step === 'success';
        const elsewhere = page.locator('main summary:visible').first();
        const gate = Promise.withResolvers();
        const seen = [];
        const endpoint = origin + url;
        await page.route(endpoint, async route => {
            const req = route.request();
            seen.push([req.method(),req.headers()['x-inertia-partial-data']]);
            await gate.promise;
            await route.fulfill({headers:{'X-Inertia':'true'},json:{
                component,url,version:'lab',props:recovered?{performance}:{},rescuedProps:recovered?[]:['performance'],
            }});
        });
        await page.evaluate(()=>{
            window.retryFinished=false;
            document.addEventListener('inertia:finish',()=>{window.retryFinished=true;},{once:true});
        });
        await panel.getByRole('alert').waitFor();
        await button.focus();
        try {
            await Promise.all([page.waitForRequest(endpoint),button.press('Enter')]);
            await page.waitForFunction(()=>document.querySelector('[aria-labelledby=career-performance-heading] button:disabled'));
            await button.evaluate(el=>el.click());
            if (step === 'moved') await elsewhere.focus();
        } finally {
            gate.resolve();
        }
        await page.waitForFunction(()=>window.retryFinished);
        await page.evaluate(()=>new Promise(resolve=>requestAnimationFrame(()=>requestAnimationFrame(resolve))));
        await page.unroute(endpoint);
        const target = step === 'moved' ? elsewhere : recovered ? heading : button;
        const focused = await target.evaluate((el,step)=>{
            const r=el.getBoundingClientRect();
            if (step === 'moved') return el===document.activeElement;
            return el===document.activeElement && [r.top+2, r.bottom-2].every(y=>
                el.contains(document.elementFromPoint(r.left+r.width/2,y)));
        },step);
        const content = await panel.innerText();
        checks.push({step,seen,focused,content});
        if (!focused) issues.push(step+' focus');
        if (JSON.stringify(seen)!=='[["GET","performance"]]') issues.push('wrong reload');
        if (recovered ? !content.includes('+3') || await panel.getByText('Not recorded',{exact:true}).count()!==4 || await panel.getByRole('alert').count()!==0 :
            !await button.isEnabled() || !await panel.getByRole('alert').isVisible()) issues.push('wrong panel');
        await captureStep(page,{path:output+'/'+name+'-'+step+'.png'});
    }
    return checks;
}
