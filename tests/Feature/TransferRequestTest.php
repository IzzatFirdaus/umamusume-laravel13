<?php

declare(strict_types=1);

use App\Actions\CompleteTransferRequest;
use App\Actions\OfferTransferRequest;
use App\Actions\WithdrawTransferRequest;
use App\Models\TransferRequest;
use App\Models\Umamusume;
use App\Models\Veteran;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * Transfer Requests for Veteran Umamusume (Global notice 1157, 2026-11-05).
 *
 * Tests the lifecycle: offer -> complete | withdraw.
 * - offer: creates an offered TransferRequest, blocks duplicate offers
 * - complete: marks completed, deletes Veteran, records reward
 * - withdraw: marks withdrawn, Veteran stays
 *
 * The reward is recorded for audit (no wallet/ledger exists yet).
 */
it('creates the transfer_requests table with a nullable veteran link and one offered row per veteran', function (): void {
    expect(Schema::hasColumns('transfer_requests', [
        'id',
        'veteran_id',
        'status',
        'reward',
        'veteran_label',
        'completed_at',
        'withdrawn_at',
        'created_at',
        'updated_at',
    ]))->toBeTrue();

    $fk = collect(Schema::getForeignKeys('transfer_requests'))
        ->map(fn (array $k): string => ($k['columns'][0] ?? '').'->'.$k['foreign_table'])
        ->first();

    expect($fk)->toBe('veteran_id->veterans');

    // The link must be nullable: the FK's `nullOnDelete` is what keeps a completed row alive as the
    // audit record once its Veteran is deleted (corrective migration `2026_11_15_131115`).
    $veteranColumn = collect(Schema::getColumns('transfer_requests'))->firstWhere('name', 'veteran_id');
    expect($veteranColumn['nullable'] ?? false)->toBeTrue();

    // The partial unique replaced `one_per_veteran_per_status` in the same corrective migration: a
    // Veteran's withdrawn and completed rows accumulate as the audit trail, so only the OFFERED row
    // is unique. Rewritten 2026-11-15: the old full-unique assertion pinned the shape under which a
    // second withdraw was a 500 (`UNIQUE constraint failed: transfer_requests.veteran_id,
    // transfer_requests.status`).
    $indexes = Schema::getIndexes('transfer_requests');
    expect(collect($indexes)->firstWhere('name', 'one_offered_per_veteran'))->not->toBeNull()
        ->and(collect($indexes)->firstWhere('name', 'one_per_veteran_per_status'))->toBeNull();
});

it('offers a Veteran for transfer, creating an offered request', function (): void {
    $veteran = Veteran::factory()->create();

    $request = (new OfferTransferRequest)->handle($veteran, [
        'star_pieces' => 10,
        'monies' => 50000,
        'support_points' => 5,
    ]);

    expect($request->status)->toBe('offered')
        ->and($request->veteran_id)->toBe($veteran->id)
        ->and($request->reward)->toBe([
            'star_pieces' => 10,
            'monies' => 50000,
            'support_points' => 5,
        ])
        ->and($request->completed_at)->toBeNull()
        ->and($request->withdrawn_at)->toBeNull();
});

it('blocks a duplicate offer for the same Veteran', function (): void {
    $veteran = Veteran::factory()->create();

    (new OfferTransferRequest)->handle($veteran);

    expect(fn () => (new OfferTransferRequest)->handle($veteran))
        ->toThrow(RuntimeException::class, 'This Veteran already has an active transfer offer.');

    expect(TransferRequest::where('veteran_id', $veteran->id)->where('status', 'offered')->count())->toBe(1);
});

it('allows a new offer for a different veteran after the previous one was completed', function (): void {
    $veteran1 = Veteran::factory()->create();
    $veteran2 = Veteran::factory()->create();

    $first = (new OfferTransferRequest)->handle($veteran1);
    (new CompleteTransferRequest)->handle($first);

    // First offer is completed, second veteran should be offerable
    $second = (new OfferTransferRequest)->handle($veteran2);

    expect($second->id)->not->toBe($first->id)
        ->and($second->status)->toBe('offered')
        ->and($second->veteran_id)->toBe($veteran2->id);
});

it('allows a new offer after the previous one was withdrawn', function (): void {
    $veteran = Veteran::factory()->create();

    $first = (new OfferTransferRequest)->handle($veteran);
    (new WithdrawTransferRequest)->handle($first);

    // First offer is withdrawn, second should be allowed
    $second = (new OfferTransferRequest)->handle($veteran);

    expect($second->id)->not->toBe($first->id)
        ->and($second->status)->toBe('offered');
});

it('completes a transfer: marks completed, deletes Veteran, records reward', function (): void {
    $veteran = Veteran::factory()->create();
    $transfer = (new OfferTransferRequest)->handle($veteran, ['star_pieces' => 5]);

    $completed = (new CompleteTransferRequest)->handle($transfer, ['monies' => 10000]);

    expect($completed->status)->toBe('completed')
        ->and($completed->reward['monies'])->toBe(10000)
        ->and($completed->reward['star_pieces'])->toBe(5)
        ->and($completed->completed_at)->not->toBeNull()
        ->and($completed->withdrawn_at)->toBeNull()
        ->and(Veteran::find($veteran->id))->toBeNull() // Veteran deleted
        ->and(TransferRequest::find($completed->id))->not->toBeNull(); // Request kept for audit
});

it('refuses to complete a non-offered request', function (): void {
    $veteran = Veteran::factory()->create();
    $transfer = (new OfferTransferRequest)->handle($veteran);
    (new WithdrawTransferRequest)->handle($transfer);

    expect(fn () => (new CompleteTransferRequest)->handle($transfer))
        ->toThrow(RuntimeException::class, 'Only offered transfer requests can be completed.');
});

it('withdraws an offer: marks withdrawn, Veteran stays', function (): void {
    $veteran = Veteran::factory()->create();
    $transfer = (new OfferTransferRequest)->handle($veteran);

    $withdrawn = (new WithdrawTransferRequest)->handle($transfer);

    expect($withdrawn->status)->toBe('withdrawn')
        ->and($withdrawn->withdrawn_at)->not->toBeNull()
        ->and($withdrawn->completed_at)->toBeNull()
        ->and(Veteran::find($veteran->id))->not->toBeNull(); // Veteran remains
});

it('refuses to withdraw a non-offered request', function (): void {
    $veteran = Veteran::factory()->create();
    $transfer = (new OfferTransferRequest)->handle($veteran);
    (new CompleteTransferRequest)->handle($transfer);

    expect(fn () => (new WithdrawTransferRequest)->handle($transfer))
        ->toThrow(RuntimeException::class, 'Only offered transfer requests can be withdrawn.');
});

it('records completed_at and withdrawn_at automatically on status change', function (): void {
    $veteran = Veteran::factory()->create();
    $transfer = (new OfferTransferRequest)->handle($veteran);

    $completed = (new CompleteTransferRequest)->handle($transfer);
    expect($completed->completed_at)->not->toBeNull();

    $veteran2 = Veteran::factory()->create();
    $transfer2 = (new OfferTransferRequest)->handle($veteran2);

    $withdrawn = (new WithdrawTransferRequest)->handle($transfer2);
    expect($withdrawn->withdrawn_at)->not->toBeNull();
});

it('Veteran scopeTransferable excludes Veterans with active offers', function (): void {
    $v1 = Veteran::factory()->create();
    $v2 = Veteran::factory()->create();
    $v3 = Veteran::factory()->create();

    (new OfferTransferRequest)->handle($v1); // has active offer
    $offeredV2 = (new OfferTransferRequest)->handle($v2);
    (new WithdrawTransferRequest)->handle($offeredV2); // withdrawn offer -> transferable

    $transferable = Veteran::transferable()->pluck('id')->all();

    expect($transferable)->toContain($v2->id) // withdrawn offer -> transferable
        ->and($transferable)->toContain($v3->id) // never offered -> transferable
        ->and($transferable)->not->toContain($v1->id); // active offer -> not transferable
});

it('TransferRequest model casts reward as array and dates as datetime', function (): void {
    $veteran = Veteran::factory()->create();
    $transfer = TransferRequest::create([
        'veteran_id' => $veteran->id,
        'status' => 'offered',
        'reward' => ['star_pieces' => 3],
    ]);

    expect($transfer->reward)->toBe(['star_pieces' => 3])
        ->and($transfer->created_at)->toBeInstanceOf(Carbon::class)
        ->and($transfer->isOffered())->toBeTrue()
        ->and($transfer->isCompleted())->toBeFalse()
        ->and($transfer->isWithdrawn())->toBeFalse();
});

it('TransferRequest status constants', function (): void {
    expect(TransferRequest::STATUS_OFFERED)->toBe('offered')
        ->and(TransferRequest::STATUS_COMPLETED)->toBe('completed')
        ->and(TransferRequest::STATUS_WITHDRAWN)->toBe('withdrawn');
});

it('lets one Veteran cycle offer, withdraw, offer, withdraw', function (): void {
    // The second withdraw is what the full unique index refused with `UNIQUE constraint failed:
    // transfer_requests.veteran_id, transfer_requests.status` (measured 2026-11-15). The partial
    // unique allows it: only the offered row is unique.
    $veteran = Veteran::factory()->create();

    $first = (new OfferTransferRequest)->handle($veteran);
    (new WithdrawTransferRequest)->handle($first);
    $second = (new OfferTransferRequest)->handle($veteran);
    (new WithdrawTransferRequest)->handle($second);

    expect(TransferRequest::where('veteran_id', $veteran->id)->where('status', 'withdrawn')->count())->toBe(2);
});

it('refuses a second offered row for one Veteran at the schema level', function (): void {
    $veteran = Veteran::factory()->create();
    (new OfferTransferRequest)->handle($veteran);

    expect(fn () => TransferRequest::create(['veteran_id' => $veteran->id, 'status' => 'offered']))
        ->toThrow(QueryException::class);
});

it('stamps the transferred Veteran label before the row is deleted, so the audit row still names her', function (): void {
    $veteran = Veteran::factory()->create();
    $name = $veteran->trainingRun->umamusume->name;

    $transfer = (new OfferTransferRequest)->handle($veteran);
    (new CompleteTransferRequest)->handle($transfer);

    $survivor = TransferRequest::find($transfer->id);

    expect($survivor)->not->toBeNull()
        ->and($survivor->veteran_id)->toBeNull()
        ->and($survivor->veteran_label)->toContain($name);
});

it('carries the board paging url so a page move stays on the board', function (): void {
    // The pager used `veteransIndexUrl` (the library) and left the board for a different screen
    // (fixed 2026-11-15); this pins the address the page moves through.
    test()->get(route('veterans.transfers'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Veterans/TransferRequests')
            ->where('transfersUrl', route('veterans.transfers'))
            ->where('veteransIndexUrl', route('veterans.index')));
});

/*
 * U9: the offer board is discoverable from the library and from a Veteran's own page, and its route
 * redirects stay on the board. Tab paging and the short-list fallback are read in source here; the
 * browser runner is under Gate #294 and was not executed.
 */
it('offers the transfer board from the library and from a Veteran page (U9)', function (): void {
    $veteran = Veteran::factory()->create();

    test()->get(route('veterans.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Veterans/Index')
            ->where('transfer_board_url', route('veterans.transfers')));

    test()->get(route('veterans.show', $veteran))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Veterans/Show')
            ->where('transferBoardUrl', route('veterans.transfers')));

    $index = (string) file_get_contents(base_path('resources/js/pages/Veterans/Index.vue'));
    $show = (string) file_get_contents(base_path('resources/js/pages/Veterans/Show.vue'));

    expect($index)->toContain(':href="props.transfer_board_url"')
        ->and($show)->toContain(':href="props.transferBoardUrl"')
        ->and($show)->toContain('>Transfer requests</a>');
});

it('offers a Veteran, keeps the offer on the board, and redirects complete and withdraw to it (U9)', function (): void {
    $veteran = Veteran::factory()->create();

    test()->post(route('veterans.transfers.store', $veteran), ['reward' => ['star_pieces' => 3]])
        ->assertRedirect(route('veterans.show', $veteran))
        ->assertSessionHas('success', 'Veteran offered for transfer.');

    $transfer = TransferRequest::query()->where('veteran_id', $veteran->id)->firstOrFail();

    // The Veteran's page now points at the board (transfer_url is null once an offer is active).
    test()->get(route('veterans.show', $veteran))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Veterans/Show')
            ->where('transferUrl', null)
            ->where('transferBoardUrl', route('veterans.transfers')));

    test()->delete(route('transfers.withdraw', $transfer))
        ->assertRedirect(route('veterans.transfers'))
        ->assertSessionHas('success', 'Transfer offer withdrawn.');

    expect($transfer->fresh()->status)->toBe(TransferRequest::STATUS_WITHDRAWN);
});

it('reads the tab fallback, pager and focus handling for a short list after page two (U9)', function (): void {
    $source = (string) file_get_contents(base_path('resources/js/pages/Veterans/TransferRequests.vue'));

    // The out-of-range page prints a "Go to first page" fallback rather than an empty tab.
    expect($source)->toContain('currentList.current_page > currentList.last_page')
        ->and($source)->toContain('Go to first page')
        // A pager move carries the active tab and page, and refocuses the tab afterwards.
        ->and($source)->toMatch('/router\.get\(props\.transfersUrl, \{ tab: activeTab\.value, page: pageNum \}, \{\s*onSuccess: \(\) => \{ document\.getElementById\(\'tab-\' \+ activeTab\.value\)\?\.focus\(\); \},\s*\}\);/s')
        // The chosen tab is written into the address so a reload returns to it.
        ->and($source)->toContain("url.searchParams.set('tab', key)")
        // The tab query is only read once on mount, so a tab switch is not overwritten by the prop.
        ->and($source)->toContain("const query = new URL(page.url, location.origin).searchParams.get('tab');");
});
