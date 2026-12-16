// Check rendered roles and shapes, including current on a previously saved stage.
export async function inspectAccess(page,component,issues) {
    if (component === 'Career/Snapshot/Review') {
        const region = page.getByRole('region',{name:'Snapshot fields',exact:true});
        const ids = await page.locator('[id]').evaluateAll(nodes=>nodes.map(node=>node.id));
        const rows = await page.locator('[aria-labelledby=snapshot-review-heading] li').allTextContents();
        if (new Set(ids).size !== ids.length || await region.count() !== 1 ||
            await region.getByRole('heading',{name:'Snapshot fields'}).count() !== 1) issues.push('snapshot naming');
        if (process.argv.includes('confirm') && rows.join('|') !== 'Known · Speed 0|Unknown · Wit|Not provided · Guts')
            issues.push('snapshot readings');
        return {regions:await region.count(),rows};
    }
    const state = await page.evaluate(()=>{
        function shape(el) {
            const css=getComputedStyle(el);
            return {border:css.borderStyle,before:getComputedStyle(el,'::before').content,
                after:getComputedStyle(el,'::after').content,size:css.fontSize,fill:css.backgroundColor};
        }
        const steps=[...document.querySelectorAll('[data-setup-steps] .step')].map(el=>({
            label:el.getAttribute('aria-label'),current:el.getAttribute('aria-current'),
            outline:getComputedStyle(el).outlineStyle, ...shape(el.querySelector('.n')),
        }));
        return {steps,key:[...document.querySelectorAll('.step-legend i')].map(shape),
            forced:matchMedia('(forced-colors: active)').matches,dark:matchMedia('(prefers-color-scheme: dark)').matches,
            reduced:matchMedia('(prefers-reduced-motion: reduce)').matches,overflow:document.documentElement.scrollWidth-innerWidth};
    });
    const {steps,key,forced}=state;
    if (steps.length!==6 || steps.filter(s=>s.current==='step').length!==1 || key.length!==4 || state.overflow>0 ||
        await page.locator('[data-setup-steps] :is(a,button,[tabindex])').count()) issues.push('progress semantics or overflow');
    if (process.argv.includes('--forced') && (!forced || !state.reduced || !key[0].before.includes('✓') ||
        key.slice(1).map(k=>k.border).join()!=='solid,dashed,double')) issues.push('forced legend');
    steps.forEach((s,i)=>{
        const index=s.current ? 3 : [0,1,0,1,2,2][i];
        if (!s.label.endsWith(['saved','started, unfinished','not started','current step'][index]) ||
            (forced && (index===0 ? !s.before.includes('✓') : s.border!==key[index].border)) ||
            (s.current && (s.size==='0px' || s.before!=='none' || s.after!=='none' ||
                (forced && s.outline!=='solid')))) issues.push('progress stage '+(i+1));
    });
    return state;
}
