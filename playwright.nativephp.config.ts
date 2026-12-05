import { defineConfig } from '@playwright/test';

export default defineConfig({
  testDir: './tests/browser',
  testMatch: 'nativephp-packaged.spec.ts',
  fullyParallel: false,
  workers: 1,
  timeout: 360000,
  retries: 0,
  use: { trace: 'off', screenshot: 'off', video: 'off' },
});
