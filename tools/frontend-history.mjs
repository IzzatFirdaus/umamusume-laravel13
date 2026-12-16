import {captureStep} from './frontend-capture.mjs';
import {routes} from './frontend-lab-fixtures.mjs';
export function prepareHistory(pages,task){
 const key='Career/'+task.slice(7);
 const entry=routes[key]=pages[key], p=entry[1];
 const base='/training-runs/1';
 const stats={speed:123,stamina:100,power:104,guts:114,wit:100,sp:0};
 const energy_reading={kind:'exact',value:0,band:null,text:'0'};
 if(key==='Career/Timeline'){
 entry[0]=base+'/timeline';
 p.total_turns=31;
 p.entries=Array.from({length:31},(_,i)=>{
 const turn=i+1;
 const position=(i<24?'Junior':'Classic')+' · '+(i%2?'Late ':'Early ')+'Jan Feb Mar Apr May Jun Jul Aug Sep Oct Nov Dec'.split(' ')[Math.floor(i%24/2)];
 return {key:'turn-'+turn,kind:'turn',kind_label:'Turn',glyph:'●',turn,position,action_label:'Turn recorded',before:i?stats:null,actual:stats,energy_reading,mood:null,result:'Recorded as entered',corrected:!i,correction_id:i?null:'turn-1',revisions:i?[]:[{id:32,stats:{...stats,speed:109},energy_reading,mood:null,recorded_at:'2026-12-15T10:00:00+00:00'}],edit_url:base+'/turns/'+turn+'/edit',decision_url:base+'/cockpit'};
 });
 p.entries.splice(2,0,{key:'race-1',kind:'race',kind_label:'Race',glyph:'●',turn:2,position:'Junior · Late Jan',action_label:'Race: Extended synthetic race title for the history comparison',before:null,actual:null,energy_reading:null,mood:null,result:'Completed - 1st',corrected:false,correction_id:null,decision_url:base+'/races/decision'});
 } else if(key==='Career/TurnEdit'){
 entry[0]=base+'/turns/1/edit';p.timeline_url=base+'/timeline';p.update_url=base+'/turns/1';p.energy_states=['unknown','exact','band'];Object.assign(p.turn,stats,{energy:0,energy_state:'exact'});
 } else {
 entry[0]=base+'/result';p.run.run_url=p.run.cockpit_url=base+'/cockpit';Object.assign(p.run,{status:'Completed',status_label:'Completed',timeline_url:base+'/timeline'});
 p.headline={turn:31,sp:0,energy:0,fans:null};
 p.build.stats=Object.entries(stats).slice(0,5).map(([key,current])=>({key:key[0].toUpperCase()+key.slice(1),label:key[0].toUpperCase()+key.slice(1),current,target:null,deficit:null,deficit_title:null,cap:null}));
 p.races={counts:{wins:1,completed:1},rows:[{id:1,title:'Extended synthetic race title for the history comparison',tier:null,placement:'1st',turn:2}],empty:null};
 p.build.skills.learned=[{id:1,name:'Synthetic skill',name_ja:null,turn_acquired:1}];
 }
 return key;
}
export async function probeHistory({page,component,issues,output,name}){
 const checks=[];
 const snap=async step=>{
 const state=await page.evaluate(()=>({overflow:document.documentElement.scrollWidth-innerWidth,focus:document.activeElement.tagName+' '+document.activeElement.innerText.slice(0,18),first:document.querySelector('tbody tr')?.innerText,rev:document.querySelector('[data-revision-of]')?.innerText,pager:[...document.querySelectorAll('button')].find(e=>e.textContent.trim()==='Next')?.parentNode.parentNode.innerText,live:[...document.querySelectorAll('[role=status],[aria-live]')].map(e=>e.innerText.slice(0,45)),y:scrollY,forms:document.querySelectorAll('form').length}));
 checks.push({step,...state});if(state.overflow>0)issues.push('overflow '+step);
 };
 await snap('start');
 if(component==='Career/Timeline'){
 if(!checks[0].first.includes('Speed 123')||!checks[0].rev.includes('Speed 109'))issues.push('correction readings');
 const next=page.getByRole('button',{name:'Next',exact:true});
 await next.focus();await next.press('Enter');await page.waitForTimeout(300);await snap('second');
 await captureStep(page,{path:output+'/'+name+'-second.png'});
 await next.press('Space');await page.waitForTimeout(300);await snap('end');
 if(!checks[1].focus.startsWith('H2')||!checks[2].focus.startsWith('H2')||checks[1].pager===checks[0].pager)issues.push('pagination feedback');
 await page.locator('select[name=kind]').selectOption({label:'Race'});await snap('race');
 await page.locator('select[name=year]').selectOption({label:'Classic'});await snap('empty');
 await page.getByRole('button',{name:/clear/i}).first().press('Enter',{timeout:2000});await snap('cleared');
 if(checks[4].first||checks[5].first!==checks[0].first)issues.push('clear history filters');
 } else {
 const link=page.locator('main a[href*="timeline"]').first();if(await link.count()){await link.focus();await snap('return');}
 }
 return checks;
}
