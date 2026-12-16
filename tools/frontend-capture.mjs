// Playwright's CSS-pixel clip can be empty at Chromium profile zoom. Read the
// visible compositor surface, never the full document, for zoom workflow steps.
import { writeFileSync } from 'node:fs';

export async function captureStep(page, options) {
    if (!process.argv.includes('--workflow-zoom')) return page.screenshot(options);
    const client = await page.context().newCDPSession(page);
    try {
        const {data} = await client.send('Page.captureScreenshot', {format:'png', fromSurface:true});
        const bytes = Buffer.from(data, 'base64');
        const frame = await page.evaluate(() => ({
            width: innerWidth, height: innerHeight, scale: devicePixelRatio,
        }));
        const raster = [bytes.readUInt32BE(16), bytes.readUInt32BE(20)];
        if (Math.abs(frame.width * frame.scale - raster[0]) >= frame.scale ||
            Math.abs(frame.height * frame.scale - raster[1]) >= frame.scale) {
            throw Error('Native interaction raster does not match viewport');
        }
        writeFileSync(options.path, bytes);
    } finally {
        await client.detach();
    }
}
