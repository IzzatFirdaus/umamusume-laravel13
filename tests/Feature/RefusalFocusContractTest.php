<?php

declare(strict_types=1);

/*
 * OD-02 — the refusal-focus contract, pinned so its three branches cannot be flattened.
 *
 * The owner ruling:
 *   field refusal -> control;
 *   group refusal with no invalid option -> summary, with an accessible path to the group;
 *   whole-request -> summary.
 *
 * The accent refusal is the only group case: a rejected `settings.character_accent` is not one of
 * the radios, so focusing the group's first radio would announce a choice the Trainer never made.
 * That is exactly why the branch exists and exactly why it is easy to delete by accident — the
 * simpler loop over `visibleErrors` focuses *something* and looks correct while being wrong.
 *
 * **Why a source scan.** The behaviour is a `nextTick` focus move in a Vue page, so proving it needs
 * a browser, and gate #294 permits none. This pins the three structural facts the browser case would
 * otherwise be the only witness to. It is not rendered evidence and does not claim to be.
 */

it('keeps a group refusal off the radios and on the summary, with a link back to the group', function (): void {
    $page = (string) file_get_contents(base_path('resources/js/pages/Preferences/Edit.vue'));

    /*
     * 1. The group key is declared as a group, not as a field. Without this set the loop treats
     *    `settings.character_accent` as a field refusal and focuses `settings_character_accent_none`,
     *    which is a radio the Trainer did not choose.
     */
    expect($page)->toContain("const groupRefusalKeys: ReadonlySet<string> = new Set(['settings.character_accent']);");

    // 2. The loop actually consults it before choosing a control.
    expect($page)->toContain('if (groupRefusalKeys.has(errorKey)) continue;');

    /*
     * 3. The summary must still be able to LINK to the group — the ruling asks for an accessible
     *    path, not for the group to become unreachable. `firstControlId` is what the summary's
     *    anchor href is built from, so this is the evidence that the path survives the focus skip.
     */
    expect($page)->toContain("if (key === 'settings.character_accent') return 'settings_character_accent_none';");

    /*
     * And the skip must fall THROUGH to the summary rather than return early. Reading the function
     * body: the `continue` is inside the `for`, so exhausting the loop reaches the summary focus.
     */
    expect($page)->toContain("document.getElementById('preferences-errors')?.focus();");
});

it('serves the accent refusal under the key the frontend branches on', function (): void {
    /*
     * The frontend's group set names `settings.character_accent` literally. If the server ever moved
     * the error to a different key, the frontend would silently stop recognising it as a group
     * refusal and go back to focusing a radio. The server tests already prove the refusal happens;
     * this proves it happens under the same key the frontend reads.
     */
    $request = (string) file_get_contents(base_path('app/Http/Requests/UpdatePreferenceRequest.php'));

    expect($request)->toContain("errors()->add('settings.character_accent'");

    $page = (string) file_get_contents(base_path('resources/js/pages/Preferences/Edit.vue'));
    expect($page)->toContain("'settings.character_accent'");
});
