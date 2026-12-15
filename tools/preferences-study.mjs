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
    if(process.argv.includes('--study-depth')){
        const label=page.locator('[data-prefs-section=general] label').filter({hasText:'Numeric failure estimate'});
        const original=await label.evaluate(el=>{
            const walker=document.createTreeWalker(el,NodeFilter.SHOW_TEXT);
            for(let n=walker.nextNode();n;n=walker.nextNode())if(n.nodeValue.includes('Numeric failure estimate')){
                const old=n.nodeValue;
                n.nodeValue=old+' for the current training session and selected scenario';
                return old;
            }
            throw Error('Missing fixture label');
        });
        try {return await inspectGrouping(page,stem,shared+compact);}
        finally {
            await label.evaluate((el,old)=>{
                const walker=document.createTreeWalker(el,NodeFilter.SHOW_TEXT);
                for(let n=walker.nextNode();n;n=walker.nextNode())if(n.nodeValue.includes('Numeric failure estimate'))n.nodeValue=old;
            },original);
            await settled.evaluate(e=>e.remove());
        }
    }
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
// Extend the existing comparison without changing shipping CSS or persisting edits.
async function inspectGrouping(page, stem, css) {
    const form=page.locator('.prefs-bento');
    const shell=page.locator('.prefs-bento-shell');
    const natural=await shell.evaluate(el=>el.clientWidth);
    const freeze=await page.addStyleTag({content:'.prefs-bento-shell { transition:none!important }'});
    const result=[];
    for (const width of [null,...(natural>=993?[991,992,993]:[])]) {
        await shell.evaluate((el,w)=>el.style.width=w?w+'px':'',width);
        await page.waitForFunction(w=>document.querySelector('.prefs-bento').clientWidth===w,width||natural);
        for(const [variant,rules] of [['current',''],['compact',css]]){
            const style=await page.addStyleTag({content:rules||'/* baseline */'});
            const issues=[];
            const geometry=await form.evaluate(root=>{
                const panel=root.querySelector('[data-prefs-section=general]');
                const control=panel.querySelector('input[type=checkbox]');
                const label=control.labels[0];
                const rect=e=>{const r=e.getBoundingClientRect();return [r.x,r.y,r.width,r.height];};
                const hint=panel.querySelector('div:last-child > p');
                const text=hint.firstChild;
                const range=document.createRange();
                range.selectNodeContents(text);
                const line=range.getClientRects()[0];
                const b=panel.getBoundingClientRect();
                return {width:root.clientWidth,height:root.clientHeight,columns:getComputedStyle(panel).display,
                    label:rect(label),control:rect(control),language:rect(panel.querySelector('select')),
                    overflow:[root,...root.querySelectorAll('[data-prefs-section]')].some(e=>e.scrollWidth>e.clientWidth+1),
                    color:getComputedStyle(hint).color,sample:[line.x-b.x+2,line.y-b.y+4],
                    dpr:devicePixelRatio,viewport:[innerWidth,innerHeight]};
            });
            if(geometry.overflow || (width && geometry.width!==width))issues.push('grouping reflow');
            if((geometry.columns==='grid')!==(variant==='compact'&&geometry.width>=992))issues.push('threshold');
            const focus=[];
            await form.locator('[data-prefs-section=dashboard] button').focus();
            for(let i=0;i<12;i++){
                await page.keyboard.press('Tab');
                const f=await page.evaluate(()=>{
                    const el=document.activeElement, r=el.getBoundingClientRect();
                    return {id:el.name||el.id,section:el.closest('[data-prefs-section]')?.dataset.prefsSection,
                        visible:el.matches(':focus-visible'),height:r.height,outline:getComputedStyle(el).outlineStyle,
                        hit:document.elementFromPoint(r.x+r.width/2,r.y+r.height/2)===el};
                });
                focus.push(f);
                if(f.section==='data'||!f.section)break;
            }
            if(!focus.some(f=>f.id==='failure_estimate'))issues.push('missing checkbox stop');
            if(variant==='compact' && result.at(-1).focus.map(f=>f.id).join()!==focus.map(f=>f.id).join())issues.push('changed focus order');
            const key=variant+'-'+(width||'natural');
            if(!width||width===992){
                const panel=form.locator('[data-prefs-section=general]');
                // Element clipping uses CSS coordinates in headless Chromium even at native zoom.
                // Read the compositor directly at native zoom and bind the sample to the viewport.
                if(geometry.dpr>1){
                    geometry.sample=await panel.evaluate(el=>{
                        const hint=el.querySelector('div:last-child > p');
                        hint.scrollIntoView({block:'center',behavior:'instant'});
                        const range=document.createRange();
                        range.selectNodeContents(hint.firstChild);
                        const line=range.getClientRects()[0];
                        return [line.x+2,line.y+4];
                    });
                }
                const capture=async path=>{
                    if(geometry.dpr===1)return panel.screenshot({path,animations:'disabled'});
                    const session=await page.context().newCDPSession(page);
                    try{
                        const {data}=await session.send('Page.captureScreenshot',{fromSurface:true});
                        const bytes=Buffer.from(data,'base64');
                        if(Math.abs(bytes.readUInt32BE(16)-geometry.viewport[0]*geometry.dpr)>1)throw Error('Capture scale mismatch');
                        const {writeFileSync}=await import('node:fs');
                        writeFileSync(path,bytes);
                    }finally{await session.detach();}
                };
                await capture(stem+'-'+key+'.png');
                const hide=await page.addStyleTag({content:'[data-prefs-section=general] p {color:transparent!important}'});
                await capture(stem+'-'+key+'-bg.png');
                await hide.evaluate(el=>el.remove());
            }
            result.push({property:key,geometry,focus,issues});
            await style.evaluate(e=>e.remove());
        }
    }
    await shell.evaluate(el=>el.style.width='');
    await freeze.evaluate(el=>el.remove());
    return result;
}
