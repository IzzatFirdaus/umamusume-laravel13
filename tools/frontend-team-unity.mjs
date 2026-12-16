import {captureStep} from './frontend-capture.mjs';
import {fixture,routes} from './frontend-lab-fixtures.mjs';
import {prepareTeam} from './frontend-team.mjs';

export function prepareUnity(pages){
    const key=prepareTeam(pages);
    Object.assign(routes[key][1].team,{
        preseason_rounds:[{round:1,outcome:'WIN'}],
        stat_grades:['Speed','Stamina','Power','Guts','Wit'].map(key=>({key,label:key[0].toUpperCase()+key.slice(1),grade:key==='Speed'?'B':null})),
    });
    return key;
}
export async function unityProbe({page,component,mode,theme,url,origin,issues,output,name}){
    const props=structuredClone(fixture(component,mode,theme,null,url));
    const checks=[],writes=[];
    const check=(test,pass,details={})=>{checks.push({test,pass,...details});if(!pass)issues.push(test)};
    checks.push({inks:await page.locator('.text-status-positive, .text-green-deep, [aria-labelledby=team-grades-heading] .text-sm.font-semibold').evaluateAll(els=>els.map(el=>{const layers=[];for(let p=el;p;p=p.parentElement)layers.push([getComputedStyle(p).backgroundColor,getComputedStyle(p).backgroundImage.slice(0,50)]);return {text:el.textContent,color:getComputedStyle(el).color,size:getComputedStyle(el).fontSize,layers}}))});
    const target=origin+'/training-runs/1';
    await page.route(target,async route=>{
        const request=route.request();
        const body=request.postDataJSON();
        writes.push({method:request.method(),body});
        // A second editor records a previously unknown result and changes the motto before the redirect.
        props.team.team_name=body.team_name;
        props.team.team_motto='Updated between visits';
        props.team.preseason_rounds=[{round:1,outcome:'WIN'},{round:2,outcome:'LOSS'}];
        props.flash={status:'Run updated.'};
        props.errors={};
        await route.fulfill({headers:{'X-Inertia':'true'},json:{component,props,url,version:'lab'}});
    });
    await page.locator('summary').filter({hasText:'Team state form'}).press('Enter');
    const field=page.locator('#team_name');
    const save=page.getByRole('button',{name:'Save team state',exact:true});
    for(const title of ['First edit','Second edit']){
        await field.fill(title);
        const response=page.waitForResponse(target,{timeout:5000});
        await save.click();
        await response;
        await page.waitForTimeout(500);
        if(writes.length===1){
            check('Initial untouched rounds omitted',Object.keys(writes[0].body.preseason_rounds).length===0);
            const currentMotto=await page.locator('#team_motto').inputValue();
            const currentRound=await page.locator('#preseason_round_2').inputValue();
            check('Fresh siblings after redirect',currentMotto===props.team.team_motto && currentRound==='LOSS',{currentMotto,currentRound,returnedMotto:props.team.team_motto,returnedRound:'LOSS'});
            await field.focus();
            await captureStep(page,{path:output+'/unity-'+name+'-returned.png'});
        }
    }
    const second=writes[1].body;
    check('No unrequested round change',!Object.hasOwn(second.preseason_rounds,'2'),{writes});
    check('No unrequested motto change',!Object.hasOwn(second,'team_motto') || second.team_motto===props.team.team_motto);
    return checks;
}
