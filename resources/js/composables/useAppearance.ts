import { usePage } from '@inertiajs/vue3';
import { getCurrentInstance, onScopeDispose, provide, shallowRef, watch, type InjectionKey, type ShallowRef } from 'vue';
import { acceptAppearance, effectiveAppearance, type AppearanceSnapshot } from './appearanceState';

export const confirmedAppearance: InjectionKey<Readonly<ShallowRef<AppearanceSnapshot | null>>> = Symbol('confirmedAppearance');

/** One root resolver owns confirmed appearance and the system-colour listener. */
export function useAppearance(): void {
    const page = usePage();
    if (typeof window === 'undefined' || typeof document === 'undefined') return;

    const current = shallowRef<AppearanceSnapshot | null>(null);
    if (getCurrentInstance()) provide(confirmedAppearance, current);
    const osQuery = typeof window.matchMedia === 'function' ? window.matchMedia('(prefers-color-scheme: dark)') : null;
    let listening = false;

    const render = (): void => {
        const confirmed = current.value;
        if (confirmed === null) return;
        const { theme, accent } = effectiveAppearance(confirmed, osQuery?.matches ?? false);
        const root = document.documentElement;
        if (theme === null) root.removeAttribute('data-theme');
        else root.dataset.theme = theme;
        if (accent === null) root.removeAttribute('data-character-accent');
        else root.dataset.characterAccent = accent;

        const followSystem = confirmed.theme === null;
        if (osQuery !== null && followSystem !== listening) {
            if (followSystem) osQuery.addEventListener('change', render);
            else osQuery.removeEventListener('change', render);
            listening = followSystem;
        }
    };

    // `page.props` is undefined until Inertia populates its own `page` ref, and this composable
    // runs inside the root's `setup()` — before that. `readAppearance` treats a missing value as
    // "not yet known", so the optional chain keeps the first read a no-op instead of a TypeError
    // on every mount. The deep watcher still fires once the real props arrive.
    const stop = watch(() => page.props?.app, (value) => {
        current.value = acceptAppearance(current.value, value);
        render();
    }, { immediate: true, deep: true });

    onScopeDispose(() => {
        stop();
        if (listening) osQuery?.removeEventListener('change', render);
    });
}
