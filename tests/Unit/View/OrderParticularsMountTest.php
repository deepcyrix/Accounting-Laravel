<?php

/*
|--------------------------------------------------------------------------
| Source contract for the four particulars mount points
|--------------------------------------------------------------------------
|
| The other gate in this directory, OrderItemInputViewContractTest, pins the
| SHARED view that renders a line item. This file pins the four PAGES that mount
| it, because the mount points are where the two modules are still allowed to
| disagree -- and every way they can disagree is silent:
|
|   1. type. 'sales' and 'service' are the only values that resolve in
|      OrderCatalog, and for() silently falls back to 'sales' for anything else
|      (OrderCatalog.php:116). A typo, or a copy-paste of the other module's
|      value, draws a Job Order's rows from product_items. Nothing throws; the
|      save is rejected against the wrong table, or worse, resolves.
|
|   2. submitStatus, and this is the sharpest edge in the set.
|      _partials/order-items-submit-js.blade.php:14 defaults the parameter to
|      'sent' with `$submitStatus ?? 'sent'`. A misspelled or omitted include key
|      therefore does not fail -- it silently submits as 'sent'. Every page now
|      sends 'sent', so the default happens to match and a dropped key is
|      invisible; that is exactly why the argument is still matched as a SET
|      rather than as "the include is present". An omitted key, a misspelled key
|      and a wrong value all fail here.
|
|      History: sales-orders/edit used to send 'draft' on both buttons, and the
|      parameter existed because the two modules genuinely disagreed. That was
|      changed to 'sent' to match Job Order, so all four call sites now agree.
|      The set-matching is kept because the default and the intended value are
|      the same, which makes an omission the one failure mode nothing else
|      would catch.
|
|   3. The legacy component. `@livewire('order-component', ...)` is still a real
|      component with a real blade; a regression reinstates it silently and the
|      page posts so_lines again. The needle carries its closing quote, because
|      the bare string 'order-component' is a substring of the NEW name
|      'inflows.order-components.order-item-input' and a naive ban would make
|      this file fail the moment the shared component is mounted.
|
|   4. Knockout. ~900 lines of it left the Job Order pages in Task 9. Any symbol
|      back in any of the four files is a leftover. The needles are lowercase
|      and case-SENSITIVE on purpose: 'hasKnockout' is spelled with a capital K,
|      so a lowercase 'knockout' does not collide with the flag the pages are
|      required to pass.
|
|   5. hasKnockout. _partials/form-group-buttons.blade.php:9,28 emits
|      data-bind='click: draftForm' and 'click: submitForm' when it is true.
|      While the old handlers existed, true meant both Knockout and the new
|      jQuery partial bound the same button; now it means a data-bind attribute
|      pointing at a function no longer defined on the page, and the button
|      stops submitting. Both Job Order pages had it true and had to be changed.
|
|   6. 'module' => 'job-orders' on job-orders/edit. A copy-paste bug that made
|      the Job Order edit page fetch SALES ORDER signatory options.
|
| Prose is stripped before every assertion (orderParticularsExecutable). Two
| reasons, and the second is the one that bites here: a Blade comment must not
| be able to SATISFY an assertion -- the 'draft' note above
| _partials.order-items-submit-js on sales-orders/edit literally contains the
| word draft, and an unstripped read would let that comment stand in for the
| value. And a comment explaining a rule must not be able to BREAK one.
|
| Source-level rather than rendered assertions on purpose: a render test for
| these pages would live in tests/Feature, and nothing there can run -- see
| tests/TestCase.php:19. This is the only executable gate available for Blade
| in this repository.
|
*/

/**
 * The four pages, with the value each one is required to carry.
 *
 * submitStatus is transcribed from each page's own button handler.
 * sales-orders/create wrote 'sent', job-orders/create wrote 'sent' on submit,
 * job-orders/edit wrote 'sent'. sales-orders/edit used to write 'draft' on BOTH
 * buttons — its pre-refactor handler, preserved through the refactor as a
 * deliberate decision — and has since been changed to 'sent' to match Job
 * Order. All four therefore send 'sent' today; the parameter is still asserted
 * per page so an omission is still caught.
 */
function orderParticularsPages(): array
{
    return [
        [
            'label' => 'sales-orders create',
            'path' => 'resources/views/portal/inflows/sales-orders/create.blade.php',
            'type' => 'sales',
            'submitStatus' => 'sent',
            'orderId' => 'null',
        ],
        [
            'label' => 'sales-orders edit',
            'path' => 'resources/views/portal/inflows/sales-orders/edit.blade.php',
            'type' => 'sales',
            'submitStatus' => 'sent',
            'orderId' => '$order->id',
        ],
        [
            'label' => 'job-orders create',
            'path' => 'resources/views/portal/inflows/job-orders/create.blade.php',
            'type' => 'service',
            'submitStatus' => 'sent',
            'orderId' => 'null',
        ],
        [
            'label' => 'job-orders edit',
            'path' => 'resources/views/portal/inflows/job-orders/edit.blade.php',
            'type' => 'service',
            'submitStatus' => 'sent',
            'orderId' => '$order->id',
        ],
    ];
}

/** The two Job Order pages, for the assertions that only apply to them. */
function orderParticularsJobOrderPages(): array
{
    return array_values(array_filter(
        orderParticularsPages(),
        fn (array $page) => str_contains($page['path'], 'job-orders/')
    ));
}

/**
 * orderParticularsPages() wrapped for ->with().
 *
 * Pest 2 SPREADS each dataset row into the closure as positional arguments
 * (TestCaseMethodFactory::createTestMethod calls the bound closure with
 * ...func_get_args()). A row that is a bare associative array is therefore
 * passed element by element, and a closure typed `array $page` receives the
 * row's first VALUE -- a string -- and dies with a TypeError instead of a
 * useful assertion failure. Wrapping each row in a single-element list makes
 * the row arrive whole.
 *
 * @return array<int, array<int, array<string, string>>>
 */
function orderParticularsDataset(?array $pages = null): array
{
    return array_map(fn (array $page) => [$page], $pages ?? orderParticularsPages());
}

/** The submitStatus each page is required to carry, keyed by path. */
function orderParticularsSubmitStatuses(): array
{
    $statuses = [];

    foreach (orderParticularsPages() as $page) {
        $statuses[$page['path']] = $page['submitStatus'];
    }

    return $statuses;
}

/** The page's source, with a loud failure if the file moved. */
function orderParticularsSource(string $path): string
{
    $full = dirname(__DIR__, 3).'/'.$path;

    expect(is_file($full))->toBeTrue("The particulars page is missing at {$full}; every assertion below reads it.");

    return (string) file_get_contents($full);
}

/**
 * The page with everything that is only prose stripped out.
 *
 * Blade comments, html comments, block comments and // line comments. The
 * line-comment pattern requires the // to begin a line or follow whitespace, so
 * the protocol-relative script sources such as src="//cdn.jsdelivr.net/..."
 * survive intact -- stripping those would quietly un-assert nothing and hide
 * the vendor block.
 */
function orderParticularsExecutable(string $path): string
{
    $source = orderParticularsSource($path);

    $source = preg_replace('/\{\{--.*?--\}\}/s', '', $source);
    $source = preg_replace('/<!--.*?-->/s', '', $source);
    $source = preg_replace('#/\*.*?\*/#s', '', $source);
    $source = preg_replace('#(^|\s)//.*$#m', '$1', $source);

    return $source;
}

/**
 * The @include/@livewire argument array of every occurrence of $needle, as a
 * set of 'key => value' strings with whitespace normalised.
 *
 * Returns the arguments of EVERY match, so a caller can assert both how many
 * there are and what each carries. Whitespace inside a value is preserved; only
 * runs of whitespace are collapsed, so a cosmetic re-indent is not a failure
 * while a changed value is.
 *
 * @return array<int, array<int, string>>
 */
function orderParticularsIncludeArgs(string $source, string $needle): array
{
    $quoted = preg_quote($needle, '/');

    // The single quotes around the partial name are part of the pattern, not
    // decoration: without them the regex expects @include(_partials... and
    // matches nothing at all, which reads as "this page includes nothing" rather
    // than as a broken assertion.
    preg_match_all("/@include\('{$quoted}',\s*\[(.*?)\]\s*\)/s", $source, $matches);

    return array_map(function (string $args): array {
        $args = preg_replace('/\s+/', ' ', trim($args));

        $parts = array_map('trim', explode(',', $args));

        return array_values(array_filter($parts, fn ($part) => $part !== ''));
    }, $matches[1]);
}

// --------------------------------------------------------------- the mount

test('each page mounts the shared particulars component exactly once', function (array $page) {
    $source = orderParticularsExecutable($page['path']);

    // Once, on all four pages. A second mount renders two stacked tables that
    // both post item_group.{N}.*, so the last row of each index wins and rows are
    // silently lost -- and count-1 is what catches the LEGACY component being
    // reinstated alongside it.
    expect(preg_match_all(
        "/@livewire\('inflows\.order-components\.order-item-input'/",
        $source
    ))->toBe(1);
})->with(orderParticularsDataset());

test('each page passes exactly the type and order id its module requires', function (array $page) {
    $source = orderParticularsExecutable($page['path']);

    preg_match_all(
        "/@livewire\('inflows\.order-components\.order-item-input',\s*\[(.*?)\]\s*\)/s",
        $source,
        $matches
    );

    expect($matches[1])->toHaveCount(1);

    $args = preg_replace('/\s+/', ' ', trim($matches[1][0]));
    $argSet = array_values(array_filter(array_map('trim', explode(',', $args)), fn ($a) => $a !== ''));

    // A SET, canonicalised, so the two arguments may be written in either order.
    //
    // type is the whole point of this assertion: OrderCatalog::for() falls back
    // to 'sales' for an unrecognised value (OrderCatalog.php:116), so 'servcie'
    // or a leftover 'sales' on a Job Order page resolves silently to the product
    // catalog. Nothing throws, so this comparison is the only thing standing
    // between a typo and a Job Order whose rows are validated against
    // product_items.
    //
    // The argument list is compared EXACTLY. A third argument is a new claim
    // about how the component is configured that nothing here has verified, and
    // the set comparison catches it alongside a rename or a drop.
    expect($argSet)->toEqualCanonicalizing([
        "'type' => '{$page['type']}'",
        "'orderId' => {$page['orderId']}",
    ]);
})->with(orderParticularsDataset());

// ------------------------------------------------------------ submitStatus

test('each page passes submitStatus explicitly, with its own value', function (array $page) {
    $source = orderParticularsExecutable($page['path']);

    $all = orderParticularsIncludeArgs($source, '_partials.order-items-submit-js');

    // Exactly one include, and it carries an argument list -- the bare
    // @include('_partials.order-items-submit-js') form has no [] and returns an
    // empty array, which fails the count below rather than passing it.
    expect($all)->toHaveCount(1);

    // The arguments as an EXACT set. This is the assertion that makes the
    // partial's `$submitStatus ?? 'sent'` default unreachable from these pages:
    // an omitted key and a misspelled key ('submitstatus', 'submit_status')
    // both leave this list without the expected member and fail. A 'contains'
    // assertion would not -- a page passing BOTH the right key and a typo'd one
    // would still pass it.
    expect($all[0])->toEqual(["'submitStatus' => '{$page['submitStatus']}'"]);
})->with(orderParticularsDataset());

test('all four pages agree on submitStatus, and the agreement is pinned', function () {
    // Stated separately so a future change to any one page's status has to be a
    // deliberate edit to this test rather than a drive-by.
    //
    // History: sales-orders/edit sent 'draft' on both buttons -- its
    // pre-refactor handler, preserved through the refactor as a decision --
    // so an order edited on the Sales Order page could never be sent to the
    // client, while the same edit on the Job Order page could. That asymmetry
    // has been resolved: all four pages now send 'sent', matching Job Order.
    //
    // The per-page assertions in 'each page passes submitStatus explicitly'
    // still matter on their own, precisely BECAUSE the partial's default is
    // also 'sent': with every value equal to the default, a dropped key is the
    // one failure nothing else would notice.
    $values = orderParticularsSubmitStatuses();

    expect($values)->toHaveCount(4)
        ->and(array_unique(array_values($values)))->toBe(['sent'])
        ->and($values['resources/views/portal/inflows/sales-orders/edit.blade.php'])->toBe('sent');
});

test('the submit partial is included once per page, from the page-scripts block', function (array $page) {
    $source = orderParticularsSource($page['path']);

    // Included from the PAGE, exactly once, and only after @section('page-scripts')
    // opens.
    //
    // Carry-forward requirement, and it is a live hazard rather than a style
    // point: the partial wraps its handlers in $(document).ready(...). Livewire
    // swaps a component's root HTML on every render, so an include inside the
    // OrderItemInput template would re-run that ready block on every keystroke
    // that triggers a round trip and stack a fresh #draft-btn / #submit-btn
    // handler each time. The page is a plain form rendered once, so the handler
    // is bound once.
    expect(substr_count($source, '_partials.order-items-submit-js'))->toBe(1);

    $scriptsAt = strpos($source, "@section('page-scripts')");
    $includeAt = strpos($source, '_partials.order-items-submit-js');

    expect($scriptsAt)->not->toBeFalse()
        ->and($includeAt)->not->toBeFalse()
        ->and($includeAt)->toBeGreaterThan($scriptsAt);
})->with(orderParticularsDataset());

// ----------------------------------------------------- the legacy particulars

test('no page mounts the legacy particulars component', function (array $page) {
    $source = orderParticularsExecutable($page['path']);

    // With the closing quote, because 'order-component' bare is a substring of
    // the NEW component name 'inflows.order-components.order-item-input'.
    // Ban the substring and this file goes red the moment the shared component
    // is correctly mounted.
    expect($source)->not->toContain("@livewire('order-component'");

    // The same guard without the quoting assumption, so a different call
    // spelling (@livewire("order-component") or a double-quoted key) is caught
    // too. The trailing negative lookahead exempts 'order-components'; the
    // leading one stops a match starting mid-word.
    expect(preg_match('/(?<![-\w])order-component(?!s)/', $source))->toBe(0);
})->with(orderParticularsDataset());

test('no page posts the legacy so_lines or total_amount payload', function (array $page) {
    $source = orderParticularsExecutable($page['path']);

    // so_lines was a json_encode blob of the line array and total_amount was a
    // browser-authored grand total. Both are gone because OrderItemInput
    // derives the money server-side (calculateTotals) and posts item_group as a
    // native array instead -- see OrderItemInputViewContractTest for the view
    // half. A surviving reference means the page is posting a field the server
    // no longer reads.
    //
    // Chained one needle per assertion: Pest's toContain is variadic, so
    // not->toContain('a', 'b') asserts "not (contains a AND contains b)", which
    // passes whenever either is absent and is a near-tautology.
    expect($source)->not->toContain('so_lines')
        ->and($source)->not->toContain('total_amount');
})->with(orderParticularsDataset());

// ------------------------------------------------------------------ knockout

test('no page carries a Knockout symbol', function (array $page) {
    $source = orderParticularsExecutable($page['path']);

    // Case-sensitive needles on purpose. 'hasKnockout' is spelled with a capital
    // K, so a lowercase 'knockout' cannot collide with the flag the pages are
    // REQUIRED to pass (asserted separately below). A case-insensitive ban would
    // forbid the fix.
    expect($source)->not->toContain('data-bind')
        ->and($source)->not->toContain('ko.')
        ->and($source)->not->toContain('knockout-validation')
        ->and($source)->not->toContain('observable')
        ->and($source)->not->toContain('pureComputed')
        ->and($source)->not->toContain('applyBindings')
        ->and($source)->not->toContain('ItemLine')
        ->and($source)->not->toContain('ItemBreakdown')
        ->and($source)->not->toContain('ItemTotal')
        ->and($source)->not->toContain('orderservices')
        ->and($source)->not->toContain('notGreater')
        ->and($source)->not->toContain('getServiceItems');
})->with(orderParticularsDataset());

test('the Job Order pages no longer pull in the particulars-only partials', function (array $page) {
    $source = orderParticularsExecutable($page['path']);

    // _partials.order-service-items defines getServiceItems(), the global jQuery
    // filler that raced with each line's own options load. _partials.modals.
    // repeater-delete is the generic row-delete modal; OrderItemInput ships its
    // own #modal-order-item-delete.
    expect($source)->not->toContain('_partials.order-service-items')
        ->and($source)->not->toContain('_partials.modals.repeater-delete');
})->with(orderParticularsDataset(orderParticularsJobOrderPages()));

test('all four pages pass hasKnockout as false', function (array $page) {
    $source = orderParticularsExecutable($page['path']);

    // form-group-buttons.blade.php:9,28 emits data-bind='click: draftForm' and
    // data-bind='click: submitForm' when $hasKnockout is true. Both Job Order
    // pages shipped it as true. While the Knockout view models existed that
    // double-bound the button against the new jQuery partial; now it leaves a
    // data-bind attribute pointing at draftForm/submitForm, which are no longer
    // defined on the page, and the button stops submitting.
    //
    // The Sales Order pages were already false and are asserted too, so a future
    // flip anywhere is caught rather than only the two that happened to need it.
    $all = orderParticularsIncludeArgs($source, '_partials.form-group-buttons');

    expect($all)->toHaveCount(1)
        ->and($all[0])->toEqual(["'hasKnockout' => false"]);
})->with(orderParticularsDataset());

// --------------------------------------------------------------- signatories

test('job-orders/edit asks for job-orders signatories, not sales-orders', function () {
    $source = orderParticularsExecutable('resources/views/portal/inflows/job-orders/edit.blade.php');

    // The copy-paste bug: the page passed 'module' => 'sales-orders' to
    // _partials.signatories.edit-page-js, so editing a Job Order listed SALES
    // ORDER signatories. Read with prose stripped, so the explanatory comment
    // cannot satisfy this.
    $all = orderParticularsIncludeArgs($source, '_partials.signatories.edit-page-js');

    expect($all)->toHaveCount(1)
        ->and($all[0])->toContain("'module' => 'job-orders'")
        ->and($all[0])->not->toContain('sales-orders');
});

// ------------------------------------------------------ 422 renders, not bounces

test('every page includes the validation helper, so a 422 round-trips visibly', function (array $page) {
    $source = orderParticularsExecutable($page['path']);

    // Behaviour change carried forward from the Knockout pages, asserted so it
    // cannot be undone silently: the old handlers refused to submit when
    // grandTotal() was 0 or when the Knockout validation group had errors, and
    // flashed a message instead. The plain-jQuery partial has no such guard, so
    // a zero-total or non-numeric order now POSTs and is rejected by
    // OrderStoreRequest (min:0.01 on item_group.*.quantity and
    // .unit_cost_display) as a 422 that redirects back with errors.
    //
    // That is the intended trade: the guard moved from the browser to the only
    // place that cannot be bypassed. What it REQUIRES is that the pages still
    // carry _partials.validation-js, which binds the .needs-validation submit
    // handler, and that the page renders @error blocks and _partials.error-alert
    // so the user sees the message rather than a silent bounce. Both are on all
    // four pages; this pins the half that is a single @include away from gone.
    expect($source)->toContain("@include('_partials.validation-js')")
        ->and($source)->toContain("@include('_partials.error-alert')");
})->with(orderParticularsDataset());
