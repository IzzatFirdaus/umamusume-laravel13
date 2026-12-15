// Lab only. Keep real controls, DOM order, form state and seven natural-height cards.
// Candidate A pairs related help and actions. Candidate B tests a denser language panel.
export async function study(page, stem) {
    const shared = `
        @container prefs (min-width: 62rem) {
            [data-prefs-layout=standard] [data-prefs-section=dashboard] {
                display: grid; grid-template-columns:minmax(0,1fr) auto; align-items:center; column-gap:.75rem;
            }
            [data-prefs-layout=standard] [data-prefs-section=dashboard] > :is(h2,table) {grid-column:1/-1}
        }
    `;
    const paired = `
        [data-prefs-section=targets] .g-3 > div:has(input) {
            background:var(--color-raised); padding:.5rem; border:1px solid var(--color-rule-soft);
            border-radius:var(--radius-md);
        }
        [data-prefs-section=data] > div {gap:.875rem}
        [data-prefs-section=data] > p {
            padding:.75rem; border-inline-start:.2rem solid var(--color-rule);
            background:var(--color-raised); font-size:.875rem; line-height:1.5;
        }
    `;
    const compact = `
        @container prefs (min-width: 62rem) {
            [data-prefs-layout=standard] [data-prefs-section=general] {
                display:grid; grid-template-columns:minmax(0,1fr) minmax(0,1fr); column-gap:1rem;
            }
            [data-prefs-layout=standard] [data-prefs-section=general] > :is(h2,.sub) {grid-column:1/-1}
            [data-prefs-layout=standard] [data-prefs-section=general] > div:last-child {
                grid-column:2;grid-row:3/6;align-self:start; margin:0;padding:.5rem .75rem; border:0;
                border-radius:var(--radius-md);background:var(--color-raised)
            }
            [data-prefs-layout=standard] [data-prefs-section=general] > p:not(.sub) {grid-column:1}
            [data-prefs-layout=standard] [data-prefs-section=targets] .g-3 {row-gap:1.25rem}
            [data-prefs-layout=standard] [data-prefs-section=data] > div {gap:1rem}
            [data-prefs-layout=standard] [data-prefs-section=data] > p {font-size:.875rem; line-height:1.5}
        }
    `;
    // Compare settled geometry, never sample a transition on the style insertion frame.
    const settled=await page.addStyleTag({content:'.prefs-bento, .prefs-bento * { transition: none !important; }'});
    const records=[];
    for(const [variant,css] of [['current','/* unchanged */'],['paired',shared+paired],['compact',shared+compact]]) {
        const style=await page.addStyleTag({content:css});
        const form=page.locator('.prefs-bento');
        await page.evaluate(()=>new Promise(done=>requestAnimationFrame(()=>requestAnimationFrame(done))));
        const data=await form.evaluate(root=>{
            const cards=[...root.querySelectorAll('[data-prefs-section]')];
            const bounds=cards.map(c=>c.getBoundingClientRect());
            const controls=[...root.querySelectorAll('input,button,select,a')];
            const gaps=[[3,4],[5,6]].map(([a,b])=>bounds[a].top===bounds[b].top?
                Math.round(bounds[a].bottom-bounds[b].bottom):null);
            return {
                gaps,order:cards.map(c=>c.dataset.prefsSection),
                height:Math.round(root.getBoundingClientRect().height),
                cardHeights:bounds.map(b=>Math.round(b.height)),
                overflow:[document.documentElement,...cards,...controls].filter(c=>c.scrollWidth>c.clientWidth+1&&c.clientWidth>1).map(c=>c.dataset.prefsSection||c.tagName),
                controls:controls.map(c=>[c.id,c.name,c.value,c.checked,c.disabled,c.href]),
            };
        });
        const issues=[];
        if(data.overflow.length||data.order.join()!=='layout,theme,accents,dashboard,targets,general,data') issues.push(variant+' layout');
        if(records.length && JSON.stringify(data.controls)!==JSON.stringify(records[0].controls)) issues.push(variant+' controls');
        await form.locator('[data-prefs-section=dashboard] button').focus();
        await page.keyboard.press('Tab');
        const focus=await page.evaluate(()=>{
            const el=document.activeElement, rect=el.getBoundingClientRect();
            return {name:el.name,outline:getComputedStyle(el).outlineStyle,
                inView:rect.left>=0&&rect.right<=innerWidth&&rect.top>=0&&rect.bottom<=innerHeight};
        });
        if(!focus.name?.includes('stat_target_defaults')||!focus.inView) issues.push('target focus');
        records.push({...data,variant,issues,property:variant,focus});
        if(page.viewportSize().width===1920) await form.screenshot({path:stem+'-'+variant+'.png',animations:'disabled'});
        await style.evaluate(e=>e.remove());
    }
    await settled.evaluate(e=>e.remove());
    return records.map(({controls,...row})=>({...row,controlCount:controls.length}));
}
