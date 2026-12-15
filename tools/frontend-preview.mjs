// Read-only loopback gallery for a private build. No Laravel, proxy, file browser or write routes.
import { createServer } from 'node:http';
import { createHash } from 'node:crypto';
import { readFileSync, realpathSync } from 'node:fs';
import { resolve } from 'node:path';
import { fixture, routes, status } from './frontend-lab-fixtures.mjs';
import { cockpit, training } from './frontend-lab-career.mjs';

const root = resolve('public/build');
if (realpathSync(root) !== root) throw Error('Use a private build without junctions.');
const read = path => {
    const file = resolve(root, path);
    if (realpathSync(file) !== file) throw Error('Linked file refused');
    return readFileSync(file);
};
const bytes = read('manifest.json');
const version = createHash('sha256').update(bytes).digest('hex');
const manifest = JSON.parse(bytes);
const entry = manifest['resources/js/spa.ts'];
const styles = [manifest['resources/css/app.css'].file, ...(entry.css ?? [])];
const assets = new Set(Object.values(manifest).flatMap(m => [m.file, ...m.css ?? [], ...m.assets ?? []]));
const mime = { js:'text/javascript', css:'text/css', webp:'image/webp', png:'image/png', woff2:'font/woff2' };
Object.assign(routes, JSON.parse(readFileSync(new URL('./frontend-lab-pages.json', import.meta.url))));
routes['Career/Cockpit'] = [training.run.cockpit_url, cockpit()];
routes['Career/TrainingDetail'] = [training.run.training_url, training];
const choices = Object.entries(routes);
const themes = ['light', 'dark', 'dreamers-dawn', 'eva01'];
const layouts = ['standard', 'wide', 'compact'];
const menu = `<!doctype html><html lang="en"><meta charset="utf-8"><title>Trainer Desk preview</title>
<style>body{font:18px system-ui;margin:3rem auto;padding:1rem;max-width:44rem;color:#142950}
select,button{font:inherit;padding:.6rem;margin:.5rem 0 1rem;width:100%}button{background:#254fcc;color:white;border:0}
code{overflow-wrap:anywhere}</style><h1>Trainer Desk preview</h1>
<p>Synthetic records only. Open a page in a new tab. Close it to return here.
Writes are blocked. Some links and actions require the application and will not work here.</p>
<form action="/view" target="_blank" rel="noopener">
<label>Screen<select name="page">${choices.map(([key], i) => `<option value="${i}">${key}</option>`).join('')}</select></label>
<label>Theme<select name="theme">${themes.map(t => `<option>${t}</option>`).join('')}</select></label>
<label>Layout<select name="mode">${layouts.map(t => `<option>${t}</option>`).join('')}</select></label>
<button>Open synthetic screen</button></form><p>Build manifest SHA-256</p><code>${version}</code></html>`;
const server = createServer((req, res) => {
    const send = (code, body, type = 'text/plain') => {
        res.writeHead(code, {
            'Content-Type': type.startsWith('text/') ? type + '; charset=utf-8' : type,
            'Cache-Control': 'no-store', 'X-Content-Type-Options': 'nosniff',
            'Content-Security-Policy': "default-src 'none'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self'; connect-src 'self'; form-action 'self'; frame-ancestors 'none'; base-uri 'none'",
        });
        res.end(body);
    };
    if (req.headers.host !== '127.0.0.1:' + server.address().port) return send(403, 'Local preview only');
    if (req.method !== 'GET') return send(405, 'Synthetic preview. No changes saved.');
    try {
        const {pathname, searchParams} = new URL(req.url, 'http://127.0.0.1');
        if (pathname === '/') return send(200, menu, 'text/html');
        if (pathname === '/api/v1/telemetry/status') return send(200, JSON.stringify(status), 'application/json');
        const file = pathname.slice('/build/'.length);
        if (pathname.startsWith('/build/') && /^assets\/[\w.-]+\.(js|css|webp|png|woff2)$/.test(file) && assets.has(file))
            return send(200, read(file), mime[file.split('.').at(-1)]);
        const index = Number(searchParams.get('page'));
        if (pathname !== '/view' || !Number.isInteger(index) || !choices[index]) return send(404, 'Choose a screen from the preview index.');
        const [component, [url]] = choices[index];
        const theme = themes.find(t => t === searchParams.get('theme')) ?? themes[0];
        const mode = layouts.find(t => t === searchParams.get('mode')) ?? layouts[0];
        const props = fixture(component, mode, theme, null, url);
        const payload = JSON.stringify({component, props, url, version, clearHistory:false, encryptHistory:false})
            .replaceAll('<', '\\u003c');
        return send(200, `<!doctype html><html lang="en"><head><meta charset="utf-8">
            <meta name="viewport" content="width=device-width,initial-scale=1">
            ${styles.map(path => `<link rel="stylesheet" href="/build/${path}">`).join('')}
            <script type="module" src="/build/${entry.file}"></script></head>
            <body class="app-backdrop min-h-screen bg-page text-ink"><script type="application/json" data-page="app">${payload}</script>
            <div id="app"></div></body></html>`, 'text/html');
    } catch {
        return send(500, 'Preview unavailable. Check the private build.');
    }
});
server.listen(0, '127.0.0.1', () => console.log('http://127.0.0.1:' + server.address().port + '/', version));
