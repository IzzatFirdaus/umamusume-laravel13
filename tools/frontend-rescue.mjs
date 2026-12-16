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

// Simulate the initial deferred request and hold the cancelled retry until its
// successor is pending. Never forward any of the partial GETs to a server.
export async function startPerformanceLoad(page, endpoint, component, url) {
    const requests = [];
    const holds = [0,1,2].map(() => Promise.withResolvers());
    const arrived = holds.map(() => Promise.withResolvers());
    const finished = holds.map(() => Promise.withResolvers());
    await page.route(endpoint, async route => {
        const request = route.request();
        if (request.isNavigationRequest()) return route.fallback();
        const index = requests.length;
        requests.push([request.method(), request.headers()['x-inertia-partial-data']]);
        if (index >= holds.length) return route.abort();
        arrived[index].resolve();
        await holds[index].promise;
        const props = {};
        if (index !== 0) {
            props.performance = cockpit('GOOD').performance;
            props.performance.types = ['Dance','Passion','Vocals','Visuals','Composure'];
            if (index === 1) props.performance.observations[0].delta = 99;
        }
        try {
            await route.fulfill({headers:{'X-Inertia':'true'},json:{
                component,url,version:'lab',props,rescuedProps:index===0?['performance']:[],
            }});
        } finally {
            finished[index].resolve();
        }
    });
    return async (issues, output, name) => {
        const panel = page.getByRole('region',{name:'Performance',exact:true});
        const retry = panel.getByRole('button',{name:'Retry'});
        page.setDefaultTimeout(4500);
        const wait = async promise => {
            let timer;
            try {
                await Promise.race([promise, new Promise((_,reject)=>{
                    timer=setTimeout(()=>reject(Error('missing partial visit')),4500);
                })]);
            } finally { clearTimeout(timer); }
        };
        const frames = () => page.evaluate(()=>new Promise(resolve=>requestAnimationFrame(()=>requestAnimationFrame(resolve))));
        await wait(arrived[0].promise);
        await panel.getByText('Loading performance readings.',{exact:true}).waitFor();
        holds[0].resolve();
        await panel.getByRole('alert').waitFor();
        await retry.focus();
        await page.evaluate(()=>{
            window.retryCancelled=false;
            document.addEventListener('inertia:finish',e=>{if(e.detail.visit.cancelled) window.retryCancelled=true;});
        });
        await retry.press('Enter');
        await wait(arrived[1].promise);
        await page.waitForFunction(()=>document.querySelector("[aria-labelledby=career-performance-heading] button:disabled"));
        await frames();
        await page.evaluate(()=>document.querySelector('#app').__vue_app__.config.globalProperties.$inertia.cancelAll({async:true,sync:false,prefetch:false}));
        await page.waitForFunction(()=>window.retryCancelled);
        await frames();
        const retained=await retry.evaluate(el=>el===document.activeElement && !el.disabled);
        if(!retained) issues.push('retry focus after cancellation');
        await captureStep(page,{path:output+'/'+name+'-cancelled.png'});
        await retry.press('Enter');
        await wait(arrived[2].promise);
        holds[1].resolve();
        await wait(finished[1].promise);
        await frames();
        if(!await retry.isDisabled() || await panel.getByText(/\+99/).count()) issues.push('cancelled response changed successor');
        holds[2].resolve();
        await panel.getByText(/\+3 at turn 27/).waitFor();
        await frames();
        if(await panel.getByText(/\+99/).count() || await panel.getByRole('alert').count()) issues.push('stale reading');
        if(requests.length!==3 || requests.some(([verb,key])=>verb!=='GET'||key!=='performance')) issues.push('unexpected reloads');
        return [{requests,retained,content:await panel.innerText()}];
    };
}
