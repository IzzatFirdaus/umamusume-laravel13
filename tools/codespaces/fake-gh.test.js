// Fake gh for Invoke-TrainerDeskCodespace.Tests.ps1. Sees args intact.
const [, , ...args] = process.argv;
const repo = process.env.FAKE_REPO || 'IzzatFirdaus/umamusume-laravel13';
if (args[0] === 'codespace' && args[1] === 'view') {
    if (args.includes('repository')) { console.log(repo); process.exit(0); }
    if (args.includes('state')) { console.log(process.env.FAKE_STATE || 'Available'); process.exit(0); }
    process.exit(0);
}
if (args[0] === 'codespace' && args[1] === 'list') {
    if (process.env.FAKE_LIST) { console.log(process.env.FAKE_LIST); }
    process.exit(0);
}
if (args[0] === 'codespace' && args[1] === 'ssh') {
    if (process.env.FAKE_MODE === 'hang') {
        // Simulated hung transport: never prints a record, sleeps past any deadline.
        setTimeout(() => process.exit(0), 600000);
        return;
    }
    const joined = args.join(' ');
    const m = joined.match(/'([A-Za-z0-9+/=]+)'/);
    let script = '';
    try { script = Buffer.from(m ? m[1] : '', 'base64').toString('utf8'); } catch { }
    const nonce = (script.match(/__TD_DONE_([0-9a-f]{32})/) || [])[1] || 'deadbeef';
    const marker = `__TD_DONE_${nonce}`;
    switch (process.env.FAKE_MODE) {
        case 'duplicate': console.log(`${marker} 0`); console.log(`${marker} 0`); process.exit(0);
        case 'malformed': console.log(`${marker} 999`); process.exit(0);
        case 'outofrange': console.log(`${marker} 300`); process.exit(0);
        case 'missing': process.exit(255);
        case 'contradictory': console.log(`${marker} 0`); process.exit(255);
        case 'crash': process.exit(0);
        default: console.log(`${marker} 0`); process.exit(0);
    }
}
process.exit(1);
