// After npm run build in a private checkout, compare the entire build with a
// tracked export under the same Node, npm packages and Laravel pagination views.
// Never read workspace storage or run PHP. Pass a new, disposable output path.
import { execFileSync } from 'node:child_process';
import { cpSync, mkdirSync, readFileSync, readdirSync, symlinkSync, writeFileSync, realpathSync } from 'node:fs';
import { resolve, relative, sep } from 'node:path';
import { createHash } from 'node:crypto';
import assert from 'node:assert/strict';

const root = resolve(process.argv[2]);
mkdirSync(root);
const hash = bytes => createHash('sha256').update(bytes).digest('hex');
const git = (...args) => execFileSync('git',args,{maxBuffer:512*1024*1024});
const inputs = ['resources','package.json','package-lock.json','composer.lock','vite.config.js','tsconfig.json','tsconfig.vue.json'];
git('diff','--exit-code','HEAD','--',...inputs);
execFileSync('tar',['-x','-C',root],{input:git('archive','HEAD',...inputs),stdio:['pipe','ignore','inherit']});
// Vite records real paths for dynamic imports. Linking node_modules changes manifest keys.
cpSync('node_modules',resolve(root,'node_modules'),{recursive:true,verbatimSymlinks:true});
symlinkSync(realpathSync('vendor'),resolve(root,'vendor'),'junction');
function inventory(label,dir) {
    const path=resolve(dir,'public/build');
    const files=Object.fromEntries(readdirSync(path,{recursive:true,withFileTypes:true}).filter(f=>f.isFile()).map(f=>{
        const file=resolve(f.parentPath,f.name);
        return [relative(path,file).split(sep).join('/'),hash(readFileSync(file))];
    }));
    const file=JSON.parse(readFileSync(path+'/manifest.json'))['resources/css/app.css'].file;
    const css=readFileSync(path+'/'+file,'utf8');
    assert.ok(files[file], 'CSS missing from inventory: '+file);
    console.log(label,files['manifest.json'],file,files[file],Object.keys(files).length);
    for(const utility of ['.justify-items-center{','.sr-only{','.min-h-11{']) assert.ok(css.includes(utility),utility);
    assert.doesNotMatch(css,/\/img\/backdrop\.webp|z-index:17030[12]/);
    return files;
}
function build(label) {
    const windows=process.platform==='win32';
    execFileSync(windows?'cmd.exe':'npm',windows?['/d','/c','npm run build']:['run','build'],{cwd:root,stdio:['ignore','ignore','inherit']});
    return inventory(label,root);
}
console.log(git('rev-parse','HEAD').toString().trim(),process.version);
const workspace=inventory('workspace','.');
const clean=build('export');
assert.deepEqual(clean,workspace);
for(const [dir,file,n] of [['storage/framework/views','generated.php',1],['docs','idea.md',2]]) {
    mkdirSync(resolve(root,dir),{recursive:true});
    writeFileSync(resolve(root,dir,file),'z-[17030'+n+']');
}
assert.deepEqual(build('with generated views and docs'),clean);
const probes=['js/probe.ts','views/probe.blade.php','js/probe.vue','js/probe.js'];
probes.forEach((file,i)=>writeFileSync(resolve(root,'resources',file),'z-['+(170303+i)+']'));
assert.notEqual(build('application source controls')['manifest.json'],clean['manifest.json']);
const path=root+'/public/build/';
const css=JSON.parse(readFileSync(path+'manifest.json'))['resources/css/app.css'].file;
const output=readFileSync(path+css,'utf8');
probes.forEach((file,i)=>assert.ok(output.includes('z-index:'+(170303+i)),file));
