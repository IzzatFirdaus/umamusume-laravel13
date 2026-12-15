# Additional projection-only checks

Difference from b27089c5 tools/frontend-lab.mjs in a disposable extraction. Keep the original lab beside this probe. Run the supplemental module with --purchase in that isolated extraction only. This is an evidence receipt, outside both PR deltas.

```diff
--- tools/frontend-lab.mjs
+++ tools/projection-probes.mjs
@@ -507,6 +507,21 @@
         const learn = page.getByRole('button', { name: 'Learn planned skills' });
         const budget = page.locator('section[aria-labelledby="skills-budget-heading"]');
         const quoteUrl = origin + '/training-runs/7/skills/quote?*';
+        const recommendation = page.locator('button').filter({hasText:'Add recommendation to plan'});
+        if (await recommendation.count() !== 1 || !await recommendation.isEnabled()) issues.push('no recommendation');
+        const delayed = Promise.withResolvers();
+        await page.route(quoteUrl, async route => {
+            await delayed.promise;
+            await route.fulfill({ json: { skill_ids: [1], available: 650, total: 270, remaining: 380, refusal: null } });
+        }, { times: 1 });
+        await Promise.all([page.waitForRequest(quoteUrl), plan.check()]);
+        await budget.getByText('Checking the selected skills…').waitFor();
+        if (!await learn.isDisabled()) issues.push('pending quote allowed');
+        await plan.uncheck();
+        delayed.resolve();
+        await budget.getByText('350', {exact:true}).waitFor();
+        if (!await learn.isDisabled()) issues.push('stale selection');
+        checks.push('delayed quote and selection reversal');
         let quotes = 0;
         await page.route(quoteUrl, async (route) => {
             const request = route.request();
@@ -601,6 +616,21 @@
             await plan.uncheck();
             if (await unknown.count()) issues.push('obsolete purchase warning');
             checks.push('insufficient budget, lost response and changed plan');
+            const picker = page.getByPlaceholder('Search and add a skill…');
+            await picker.fill('Second');
+            await page.getByRole('option').filter({hasText:'Second Skill'}).first().click();
+            await page.route(origin + url, route => {
+                const row = route.request().postDataJSON().skills[0];
+                if (row.skill_id !== 2 || row.purchase) issues.push('wrong picker request');
+                const props = fixture(component, mode, 'light', null, url);
+                props.errors['skills.0.skill_id'] = 'Fixture add rejected';
+                return route.fulfill({ headers:{'X-Inertia':'true'}, json:{component, props, url, version:'lab'} });
+            }, {times:1});
+            await page.getByRole('button', {name:'Add to run'}).click();
+            await page.getByRole('alert').filter({hasText:'Fixture add rejected'}).waitFor();
+            if (await budget.getByRole('alert').count() || await page.getByRole('alert').count() !== 1)
+                issues.push('misdirected add error');
+            checks.push('separate picker refusal');
             return checks;
         }
         await plan.uncheck();
@@ -919,6 +949,9 @@
 try {
     const pages = () => JSON.parse(readFileSync(new URL('./frontend-lab-pages.json', import.meta.url)));
     if (process.argv.includes('--purchase')) {
+        Object.assign(routes['Career/SkillsPlanner'][1].recommended, {
+            rows:[{id:2,name:'Second Skill',hint_adjusted_cost:120}], total:120, count:1,
+        });
         for (const [w, h] of [[320, 568], [390, 844], [1440, 900]])
             await render(browser, 'Career/SkillsPlanner', 'standard', w, h);
     } else if (process.argv.includes('--journey')) {
```
