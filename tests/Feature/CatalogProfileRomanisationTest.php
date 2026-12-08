<?php

declare(strict_types=1);

use App\Models\Umamusume;
use App\Models\UmamusumeProfile;
use Inertia\Testing\AssertableInertia as Assert;

/*
 * Walk-8-era correction, `UMAMUSUME_REFERENCE.md` §3.3 (corrected 2026-10-15) and the corpus's own
 * conflict row 54: the `characters` document carries four voice-actor keys — `va_ja` (Japanese
 * script), `va_en` (romanisation), `va_ko`, `va_zh_tw` — one performer in up to four scripts, not
 * two casts. Where the stage name is already romanised the fields hold the identical string
 * (`Machico`, `Lynn`), which a separate dub cast could not produce.
 *
 * A profile block that labels `va_en` "English voice actor" misstates the source, and a single row
 * headed either name flattens two fields with two independent absences: `va_ja` can be absent while
 * `va_en` stands, and the 3-of-105 rows with no romanisation say nothing about the credit itself.
 * So the block carries both rows — `Voice actor` over `va_ja` under `lang="ja"`, `Voice actor,
 * romanised` over `va_en` — and each states its own silence. The second heading names the voice
 * credit as its subject (AUD-20261128-002-F10): a bare "Romanisation" beside a "Voice actor" row
 * read as the trainee's own romanised name. This guard reads the shipped copy of the profile
 * block at `resources/js/pages/Catalog/Show.vue` and holds that shape in place, so a later edit
 * cannot quietly restore the dub-cast reading the corpus refuted or re-merge the two fields.
 */
it('keeps the latin-script credit its own row, labelled a romanisation', function (): void {
    $source = (string) file_get_contents(base_path('resources/js/pages/Catalog/Show.vue'));

    // Both labels are the row headers, and the refuted phrase survives nowhere in the block
    // (including its comment forms).
    expect($source)
        ->toContain('>Voice actor</th>')
        // F10: the heading names its subject. A bare `Romanisation` was read as the trainee's own
        // romanised name; `va_en` is the romanisation of the voice credit above it.
        ->toContain('>Voice actor, romanised</th>')
        ->not->toContain('>Romanisation</th>')
        ->not->toContain('English voice actor');
});

it('states an absence per field, so a missing romanisation does not deny the credit', function (): void {
    $source = (string) file_get_contents(base_path('resources/js/pages/Catalog/Show.vue'));

    // `va_ja` absent is "Not recorded" — the corpus says nothing, and the trainer may still import it.
    // `va_en` absent is the AbsenceValue disclosure with its own reason: the credit exists in kana.
    // Both markers are on the block, and the romanisation reason names the script it does have.
    expect($source)
        ->toMatch('/Voice actor, romanised<\/th>.*?props\.trainee\.profile\?\.va_en/s')
        ->toContain('The catalog records this credit in Japanese script only, with no romanisation.');
});

it('carries the romanisation reading of va_en through the profile payload', function (): void {
    $umamusume = Umamusume::factory()->create(['slug' => 'romanisation-guard']);
    UmamusumeProfile::factory()->create(['umamusume_id' => $umamusume->id]);

    $this->get(route('catalog.show', $umamusume->slug))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Catalog/Show')
            ->where('trainee.profile.va_en', 'Azumi Waki')
            ->where('trainee.profile.va_ja', '和氣あず未'));
});
