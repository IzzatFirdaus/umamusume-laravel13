import { test as base, expect } from '@playwright/test';
import { execFileSync } from 'node:child_process';
import { createHash } from 'node:crypto';
import { createReadStream, lstatSync, mkdirSync, readFileSync, readdirSync, realpathSync, statSync } from 'node:fs';
import { basename, dirname, isAbsolute, join, resolve } from 'node:path';

export { expect };

const version = '3.0.0';
const installerName = `Trainer Desk-${version}-setup.exe`;
const exeName = 'trainer-desk.exe';
const phpRelative = 'resources/build/php/php.exe';
const assetsRelative = 'resources/build/app/public/build/manifest.json';
const asarRelative = 'resources/app.asar';
const sha256 = /^[a-f0-9]{64}$/;

function requireEnv(name: string, pattern?: RegExp): string {
    const value = process.env[name];
    if (!value || (pattern && !pattern.test(value))) {
        throw new Error(`Packaged acceptance requires a valid ${name}`);
    }
    return value;
}

function samePath(first: string, second: string): boolean {
    return resolve(first).toLowerCase() === resolve(second).toLowerCase();
}

function verifyPath(path: string): void {
    if (!isAbsolute(path) || /^(?:\\\\|\/\/)/.test(path) || !samePath(realpathSync(path), path)) {
        throw new Error('Packaged acceptance path must be a real local path');
    }
    for (let entry = resolve(path); dirname(entry) !== entry; entry = dirname(entry)) {
        if (lstatSync(entry).isSymbolicLink()) {
            throw new Error('Packaged acceptance paths cannot pass through a link or junction');
        }
    }
}

export function pathPresent(path: string): boolean {
    return lstatSync(path, { throwIfNoEntry: false }) !== undefined;
}

export async function verifyHash(path: string, expected: unknown): Promise<void> {
    verifyPath(path);
    const info = statSync(path);
    if (!info.isFile() || info.nlink !== 1 || typeof expected !== 'string' || !sha256.test(expected)) {
        throw new Error('Packaged evidence requires an ordinary file and a SHA-256 pin');
    }
    const hash = createHash('sha256');
    for await (const chunk of createReadStream(path)) {
        hash.update(chunk);
    }
    if (hash.digest('hex') !== expected) {
        throw new Error(`SHA-256 does not match the packaging receipt for ${basename(path)}`);
    }
}

function powershell<T>(script: string, env: NodeJS.ProcessEnv = process.env, timeout = 25_000): T {
    const host = join(requireEnv('SystemRoot'), 'System32', 'WindowsPowerShell', 'v1.0', 'powershell.exe');
    const command = Buffer.from(`$ErrorActionPreference = 'Stop'\n[Console]::OutputEncoding = [Text.Encoding]::UTF8\n${script}`, 'utf16le').toString('base64');
    return JSON.parse(execFileSync(host, ['-NoProfile', '-NonInteractive', '-EncodedCommand', command], {
        env,
        encoding: 'utf8',
        timeout,
        windowsHide: true,
    })) as T;
}

const windowsIdentity = () => powershell<{ folders: string[]; sid: string }>(`
    @{
        folders = @('UserProfile', 'ApplicationData', 'LocalApplicationData' |
            ForEach-Object { [Environment]::GetFolderPath($_) })
        sid = [Security.Principal.WindowsIdentity]::GetCurrent().User.Value
    } | ConvertTo-Json -Compress
`);

export function assertDisposableTargets(folders: string[], expectedProfile: string, runRoot: string): void {
    if (folders.length !== 3 || !folders.every((folder) => /^[a-z]:\\/i.test(folder))
        || !samePath(folders[0], expectedProfile)
        || !samePath(folders[1], join(expectedProfile, 'AppData', 'Roaming'))
        || !samePath(folders[2], join(expectedProfile, 'AppData', 'Local'))
        || !samePath(dirname(runRoot), join(folders[2], 'TrainerDesk-E1'))) {
        throw new Error('Windows known folders do not match the provisioned disposable profile');
    }
}

export type ProcessRow = { ProcessId: number; ParentProcessId: number; ExecutablePath: string | null; CreationDate: string };
type ListenerRow = { LocalAddress: string; LocalPort: number; OwningProcess: number };

export type Snapshot = { processes: ProcessRow[]; listeners: ListenerRow[] };

export function snapshot(): Snapshot {
    return powershell<Snapshot>(`
        @{
            processes = @(Get-CimInstance Win32_Process |
                Select-Object ProcessId, ParentProcessId, ExecutablePath,
                    @{n='CreationDate';e={$_.CreationDate.ToString('o')}})
            listeners = @(Get-NetTCPConnection -State Listen |
                Select-Object LocalAddress, LocalPort, OwningProcess)
        } | ConvertTo-Json -Compress -Depth 4
    `);
}

export function processTree(processes: ProcessRow[], root: ProcessRow): ProcessRow[] {
    const found = new Map([[root.ProcessId, root]]);
    for (let previous = 0; previous !== found.size;) {
        previous = found.size;
        for (const process of processes) {
            const parent = found.get(process.ParentProcessId);
            if (parent && Date.parse(process.CreationDate) >= Date.parse(parent.CreationDate)) {
                found.set(process.ProcessId, process);
            }
        }
    }
    return [...found.values()];
}

export function requirePackagedListener(state: Snapshot, root: ProcessRow, php: string, port: number): void {
    const liveRoot = state.processes.find((item) => item.ProcessId === root.ProcessId);
    const rows = state.listeners.filter((item) => item.LocalPort === port);
    const owners = processTree(state.processes, root);
    if (liveRoot?.CreationDate !== root.CreationDate || !liveRoot?.ExecutablePath
        || !root.ExecutablePath || !samePath(liveRoot.ExecutablePath, root.ExecutablePath)
        || port < 8100 || port > 9000 || !Number.isInteger(port)
        || rows.length !== 1 || rows[0].LocalAddress !== '127.0.0.1'
        || !owners.some((item) => item.ProcessId === rows[0].OwningProcess
            && item.ProcessId !== root.ProcessId && item.ExecutablePath && samePath(item.ExecutablePath, php))) {
        throw new Error('Packaged PHP listener does not belong to this launch');
    }
}

export function terminateVerifiedProcesses(processes: ProcessRow[]): void {
    if (processes.length === 0) {
        return;
    }
    powershell<boolean>(`
        foreach ($owned in ($env:E1_CLEANUP | ConvertFrom-Json)) {
            $current = Get-CimInstance Win32_Process -Filter "ProcessId = $($owned.ProcessId)"
            if ($current -and $current.ExecutablePath -eq $owned.ExecutablePath -and
                $current.CreationDate.ToString('o') -ceq $owned.CreationDate) {
                Invoke-CimMethod -InputObject $current -MethodName Terminate | Out-Null
            }
        }
        ConvertTo-Json -InputObject $true
    `, { ...process.env, E1_CLEANUP: JSON.stringify(processes) });
}

type Receipt = {
    candidateTree: string;
    version: string;
    runId?: string;
    installerSha256: string;
    executableSha256: string;
    phpSha256: string;
    asarSha256: string;
    assetsSha256: string;
    assets: Record<string, string>;
    appEnvSha256: string;
};

export function assertReceiptIdentity(receipt: Receipt, candidate: string, runId?: string): void {
    if (receipt.candidateTree !== candidate || receipt.version !== version || (runId !== undefined && receipt.runId !== runId)) {
        throw new Error('Build receipt is for a different candidate, version or originating build');
    }
}

type Runtime = { exe: string; php: string; userDataCandidates: string[]; env: Record<string, string> };

async function verifyAssets(directory: string, hashes: Record<string, string>): Promise<void> {
    if (!hashes || typeof hashes !== 'object' || Object.keys(hashes).length < 3) {
        throw new Error('Missing production asset hashes in package receipt');
    }
    verifyPath(directory);
    const files = readdirSync(directory, { recursive: true, withFileTypes: true });
    if (files.some((entry) => !entry.isDirectory() && !entry.isFile())
        || files.filter((entry) => entry.isFile()).length !== Object.keys(hashes).length) {
        throw new Error('Installed assets differ from the receipted tree');
    }
    for (const [relative, expected] of Object.entries(hashes)) {
        if (!/^(?:[\w.-]+\/)*[\w.-]+$/.test(relative) || relative.split('/').some((part) => part === '.' || part === '..')) {
            throw new Error('Invalid asset path in package receipt');
        }
        await verifyHash(join(directory, relative), expected);
    }
}

async function prepareRuntime(): Promise<Runtime> {
    if (process.platform !== 'win32') {
        throw new Error('Packaged acceptance requires Windows');
    }
    // Pins come from the separately qualified execution boundary and packaging receipt.
    // These checks establish target identity inside that boundary.
    const candidate = requireEnv('E1_CANDIDATE_TREE', /^[a-f0-9]{40}$/);
    const receiptPath = requireEnv('E1_BUILD_RECEIPT');
    const receiptHash = requireEnv('E1_BUILD_RECEIPT_SHA256', sha256);
    const runtimeRoot = requireEnv('E1_RUNTIME_ROOT');
    const profileRoot = requireEnv('E1_PROFILE_ROOT');
    const boundary = requireEnv('E1_BOUNDARY_RECEIPT');
    await verifyHash(boundary, requireEnv('E1_BOUNDARY_RECEIPT_SHA256', sha256));
    const { folders, sid } = windowsIdentity();
    if (sid !== requireEnv('E1_ACCOUNT_SID', /^S-1-[\d-]+$/)) {
        throw new Error('Windows account differs from the provisioned disposable account');
    }
    const approval = JSON.parse(readFileSync(boundary, 'utf8'));
    if (approval.scope !== 'nativephp-packaged-acceptance' || approval.sid !== sid
        || approval.candidateTree !== candidate || typeof approval.profileRoot !== 'string'
        || !samePath(approval.profileRoot, profileRoot)) {
        throw new Error('Containment receipt does not cover this candidate and Windows identity');
    }
    assertDisposableTargets(folders, profileRoot, runtimeRoot);
    if (folders.some((folder) => !statSync(folder).isDirectory()) || pathPresent(runtimeRoot)) {
        throw new Error('Packaged acceptance requires an unused run directory in the disposable profile');
    }
    folders.forEach(verifyPath);
    verifyPath(dirname(runtimeRoot));
    const userDataCandidates = ['Trainer Desk', 'trainer-desk'].map((name) => join(folders[1], name));
    for (const name of ['Trainer Desk', 'trainer-desk']) {
        if (pathPresent(join(folders[1], name)) || pathPresent(join(folders[2], name))) {
            throw new Error('Trainer Desk application data already exists in the target profile');
        }
    }

    await verifyHash(receiptPath, receiptHash);
    const receipt = JSON.parse(readFileSync(receiptPath, 'utf8')) as Receipt;
    assertReceiptIdentity(receipt, candidate, process.env.E1_BUILD_RUN_ID);
    const installer = join(dirname(receiptPath), installerName);
    await verifyHash(installer, receipt.installerSha256);
    const before = snapshot();
    if (before.listeners.some(({ LocalPort }) =>
        (LocalPort >= 4000 && LocalPort <= 5000) || (LocalPort >= 8100 && LocalPort <= 9000))) {
        throw new Error('NativePHP listener ranges are already occupied before installation');
    }

    mkdirSync(runtimeRoot);
    const install = join(runtimeRoot, 'install');
    const temp = join(runtimeRoot, 'temp');
    mkdirSync(temp);
    const env: Record<string, string> = {
        SystemRoot: requireEnv('SystemRoot'),
        USERPROFILE: folders[0],
        APPDATA: folders[1],
        LOCALAPPDATA: folders[2],
        TEMP: temp,
        TMP: temp,
        E1_INSTALLER: installer,
        E1_INSTALL: install,
    };
    const installerExit = powershell<number>(`
        $result = Start-Process -FilePath $env:E1_INSTALLER -ArgumentList @('/S', "/D=$env:E1_INSTALL") -PassThru
        if (!$result.WaitForExit(120000)) {
            try { Stop-Process -InputObject $result -Force } catch {}
            throw 'Installer timed out.'
        }
        ConvertTo-Json -InputObject $result.ExitCode
    `, env, 135_000);
    if (installerExit !== 0) {
        throw new Error(`Trainer Desk installer exited with code ${installerExit}`);
    }
    delete env.E1_INSTALLER;
    delete env.E1_INSTALL;

    const exe = join(install, exeName);
    const php = join(install, phpRelative);
    if (process.env.NATIVEPHP_EXE_PATH && !samePath(exe, process.env.NATIVEPHP_EXE_PATH)) {
        throw new Error('NATIVEPHP_EXE_PATH does not identify the receipted installed executable');
    }
    await verifyHash(exe, receipt.executableSha256);
    await verifyHash(php, receipt.phpSha256);
    await verifyHash(join(install, asarRelative), receipt.asarSha256);
    await verifyHash(join(install, assetsRelative), receipt.assetsSha256);
    await verifyHash(join(install, 'resources/build/app/.env'), receipt.appEnvSha256);
    await verifyAssets(dirname(join(install, assetsRelative)), receipt.assets);
    if (pathPresent(join(install, 'resources', 'app-update.yml'))
        || pathPresent(join(install, 'resources', 'build', 'app', 'public', 'hot'))
        || pathPresent(join(install, 'resources', 'build', 'app', 'bootstrap', 'cache', 'config.php'))
        || userDataCandidates.some(pathPresent)) {
        throw new Error('Unexpected installed configuration or pre-existing application data');
    }

    return { exe, php, userDataCandidates, env };
}

export const test = base.extend<{ packagedRuntime: Runtime }>({
    packagedRuntime: [async ({}, use) => {
        await use(await prepareRuntime());
    }, { auto: true, timeout: 210_000 }],
});

export { samePath, verifyPath };
