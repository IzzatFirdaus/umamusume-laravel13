import { assertBuildSnapshot } from './global-setup';

export default function globalTeardown(): void {
    assertBuildSnapshot();
}
