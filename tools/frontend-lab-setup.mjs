// Client-side navigation only. Intercept the specific setup requests inside the isolated context.
import { fixture, routes } from './frontend-lab-fixtures.mjs';

const trainee = {
    id: 1, slug: 'fixture', name: 'Extended Synthetic Trainee Name For Layout Checks',
    name_ja: null, release_status_label: 'Fixture', form_count: 0, form_count_label: 'No forms',
    artworkURL: null, aptitudes: null, forms: [],
};
const steps = ['ScenarioSelect', 'TraineeSelect', 'BuildTarget', 'LegacySelect', 'DeckSelect', 'Preflight'];

export async function setupJourney(page, origin, stem, issues) {
    const complete = process.argv.includes('--complete');
    const creations = [];
    // Hold the mocked response until the repeated click has actually occurred.
    // A timer alone can expire between checking disabled and activating the control.
    let creationGate;
    let speed = null;
    const events = [];
    const frames = {};
    let scenario = null;
    let selected = null;
    let refusals = 0;
    let attempts = 0;

    if (complete) await page.route(origin + '/', route => {
        if (!route.request().headers()['x-inertia'] || route.request().method() !== 'GET') return route.fallback();
        return route.fulfill({ headers:{'X-Inertia':'true'}, json:{
            component:'Dashboard', props:fixture('Dashboard','standard','light',null,'/'), url:'/', version:'lab',
            clearHistory:false, encryptHistory:false,
        } });
    });
    await page.route(origin + '/career/setup/**', async route => {
        const request = route.request();
        const path = new URL(request.url()).pathname;
        const target = Object.keys(routes).find(k => routes[k][0] === path);
        const method = request.method();
        if (!target || !request.headers()['x-inertia'] || !['GET', 'PUT'].includes(method)) return route.fallback();

        const body = request.postDataJSON() ?? {};
        const errors = {};
        let component = target;
        if (method === 'PUT') {
            if (path.endsWith('/scenario')) {
                if (refusals++ === 0) errors.scenario = 'Fixture refusal. Choose again.';
                else scenario = body.scenario;
            }
            if (path.endsWith('/trainee')) {
                if (body.next === 'target') component = 'Career/BuildTarget';
                else selected = body.umamusume_id;
            }
            if (path.endsWith('/target')) {
                speed = body.targets.Speed;
                if (attempts++ === 0) errors['targets.Speed'] = 'Fixture refusal. Check Speed.';
                else component = 'Career/LegacySelect';
            }
            if (path.endsWith('/legacy') && body.next === 'deck') component = 'Career/DeckSelect';
        }
        const url = routes[component][0];
        const props = fixture(component, 'standard', 'light', null, url);
        const step = component === 'Career/TraineeProfile' ? 2 : steps.indexOf(component.split('/')[1]) + 1;
        props.visited = Array.from({length: step}, (_, i) => i + 1);
        props.saved = [...(scenario ? [1] : []), ...(selected ? [2] : [])];
        props.errors = errors;
        if (scenario) {
            props.scenarioPending = false;
            props.scenarioLabel = 'Scenario ' + scenario;
            if (step === 1) props.selected = scenario;
        }
        if (component === 'Career/TraineeSelect') {
            props.catalogueTotal = 1;
            props.catalogueLoaded = true;
            props.trainees = {...props.trainees, data: [trainee], total: 1, from: 1, to: 1};
        }
        if (step === 2 && selected) {
            props.selected = selected;
            props.selectedTrainee = trainee;
            props.selectedName = trainee.name;
            props.profileUrl = '/career/setup/trainee/1';
        }
        if (component === 'Career/TraineeProfile') props.trainee = trainee;

        if (complete && component === 'Career/Preflight') {
            const build = {
                trainee:{id:selected,name:trainee.name,name_ja:null,form_label:null},
                scenario:{key:scenario,label:'Scenario '+scenario,variant:null,focus:null,focus_reason:null,
                    asks:{facility_level_source:null,fan_gates:[],stamina_by_distance:{},speed_phrasing:null,duel:null}},
                target:{purpose:'fixture',purpose_label:'Test target',distance:null,surface:null,style:null,targets:{Speed:speed}},
                legacy:{affinity:null,members:[]},
            };
            props.contract = structuredClone(props.contract);
            Object.assign(props.contract, {complete:true,build,deck:{
                slots:routes['Career/DeckSelect'][1].slots, equipped:0,
                analysis:{covered:0,categories:{},uncategorised:[],strengths:[],weaknesses:[]},
            }});
            props.contract.target.stats.find(s => s.key === 'Speed').value = speed;
            props.careerTurns = 72;
            props.saved = [1,2,3,4,5];
            if (method === 'PUT') {
                creations.push(body);
                await creationGate;
                if (creations.length === 3) {
                    await new Promise(resolve => setTimeout(resolve, 300));
                    return route.abort('connectionreset');
                }
                errors.priority_skills = 'Fixture refusal ' + creations.length + '. Check your priorities.';
            }
            props.independent = {policies:[{value:'balanced',label:'Balanced'}],defaultPolicy:'balanced',maxPrioritySkills:10,
                skills:[{id:1,name:'Fixture Skill'}, {id:2,name:'Second Skill'}].slice(creations.length >= 2 ? 1 : 0)};
        }
        events.push({method, path, component, errors});
        await new Promise(resolve => setTimeout(resolve, 250));
        return route.fulfill({
            headers: {'X-Inertia': 'true'},
            json: {component, props, url, version: 'lab', clearHistory: false, encryptHistory: false},
        });
    });

    async function capture(key) {
        const frame = await page.evaluate(() => ({
            step: document.querySelector('[aria-current=step]')?.innerText,
            focus: document.activeElement.id,
            overflow: document.documentElement.scrollWidth - innerWidth,
            disabled: [...document.querySelectorAll('button:disabled')].map(b => b.innerText),
            radios: [...document.querySelectorAll('[name=scenario]')].map(r => [r.checked, r.getAttribute('aria-checked')]),
        }));
        frames[key] = frame;
        if (frame.overflow > 0) issues.push(key + ' overflow');
        await page.screenshot({path: stem + '-' + key + '.png'});
    }
    const button = name => page.getByRole('button', {name, exact: true});
    async function activate(control, key, action = 'Enter') {
        // An intercepted response may precede loading the next page's lazy chunk.
        await page.evaluate(() => {
            window.labVisitFinished = false;
            document.addEventListener('inertia:finish', () => { window.labVisitFinished = true; }, { once: true });
        });
        const response = page.waitForResponse(r => r.headers()['x-inertia'] === 'true');
        await control.press(action);
        const { component } = await (await response).json();
        await page.waitForFunction(() => window.labVisitFinished);
        await capture(key);
        const expected = component === 'Career/TraineeProfile' ? 2 : steps.indexOf(component.split('/')[1]) + 1;
        if (!frames[key].step?.startsWith(String(expected))) issues.push(key + ' step');
    }
    const first = page.locator('#scenario-radio-A');
    await activate(first, 'refusal', 'Space');
    if (frames.refusal.radios.some(([checked, aria]) => checked || aria !== 'false')) issues.push('refused radio');
    await activate(first, 'retry', 'Space');
    if (!frames.retry.radios[0][0]) issues.push('scenario retry');
    await activate(first, 'arrow', 'ArrowRight');
    if (!frames.arrow.radios[1][0]) issues.push('scenario arrows');
    if (complete) {
        await page.getByRole('link',{name:'Cancel',exact:true}).press('Enter');
        const resume = page.getByRole('link',{name:'Start a career',exact:true});
        await resume.waitFor();
        await activate(resume,'resumed');
        if (!frames.resumed.radios[1][0]) issues.push('lost scenario');
    }
    await activate(button('Continue to trainee'), 'roster');
    await activate(page.locator('#trainee-1'), 'picked');
    if (frames.picked.focus !== 'trainee-1') issues.push('trainee focus');
    await activate(page.getByRole('link', {name: /Review .*aptitudes/}), 'profile');
    await activate(button('Continue to build target'), 'target');
    if (complete) await page.locator('#targets_Speed').fill('690');
    await activate(button('Continue to legacy'), 'validation');
    if (complete) {
        if (await page.locator('#targets_Speed').inputValue() !== '690') issues.push('lost target');
        await page.locator('#targets_Speed').fill('700');
    }
    if (frames.validation.focus !== 'targets_Speed') issues.push('target error focus');
    await activate(button('Continue to legacy'), 'legacy');
    await activate(button('Continue to deck'), 'deck');
    const saving = page.waitForRequest(r => r.method() === 'PUT');
    await button('Continue to preflight').press('Enter');
    await saving;
    await capture('saving');
    if (!frames.saving.disabled.includes('Continue to preflight')) issues.push('pending deck action');
    await button('Create the run').waitFor();
    await capture('preflight');
    if (!frames.preflight.step?.startsWith('6')) issues.push('preflight step');
    if (complete) {
        if (Number(speed) !== 700 || !selected || !scenario || !frames.preflight.disabled.includes('Create the run'))
            issues.push('draft or confirmation gate');
        await page.locator('[data-independent-training] summary').press('Enter');
        await page.locator('#independent').press('Space');
        const priority = page.locator('#priority-skills');
        await priority.selectOption('1');
        await page.locator('#confirmed').press('Space');
        const create = button('Create the run');
        for (const n of [1,2,3]) {
            const sent = page.waitForRequest(r => r.method() === 'PUT');
            let release;
            creationGate = new Promise(resolve => { release = resolve; });
            try {
                await create.press('Enter');
                await sent;
                const pending = button('Starting…');
                if (!await pending.isDisabled()) issues.push('pending create');
                await pending.evaluate(e => e.click());
            } finally {
                release();
            }
            await create.waitFor();
            await page.evaluate(() => new Promise(done => requestAnimationFrame(() => requestAnimationFrame(done))));
            const alert = page.locator('[role=alert]').first();
            const message = await alert.count() ? await alert.innerText() : '';
            const focused = !!message && await alert.evaluate(e => e === document.activeElement);
            if (!focused || !message.includes(n === 3 ? 'could not be confirmed' : 'Fixture refusal '+n))
                issues.push('creation feedback '+n);
            await capture('start'+n);
            Object.assign(frames['start'+n],{message,focused});
            if (n === 2) {
                const notice = page.getByRole('status').filter({ hasText: 'An unavailable skill was removed' });
                frames.start2.removalNotice = await notice.isVisible();
                if (!frames.start2.removalNotice) issues.push('missing removal notice');
                await priority.selectOption('2');
            }
        }
        if (creations.length !== 3 || creations.some((body,i) => body.policy !== 'balanced' ||
            !body.independent || JSON.stringify(body.priority_skills) !== JSON.stringify([i === 2 ? 2 : 1])))
            issues.push('creation count or stale priority');
        return {events,frames,creations};
    }
    if (events.length !== 12) issues.push('unexpected setup request count');
    if (!frames.preflight.disabled.includes('Create the run')) issues.push('incomplete preflight');
    return {events, frames};
}
