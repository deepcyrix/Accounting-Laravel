<?php

/*
|--------------------------------------------------------------------------
| Source contract for the posted order particulars payload
|--------------------------------------------------------------------------
| The four Feature tests that own this payload --
| tests/Feature/Controllers/{Portal,Deep}/Inflows/{SalesOrder,JobOrder}ControllerTest.php
| and OrderParticularsPagesTest -- CANNOT run. tests/Pest.php:15-17 binds
| Tests\TestCase only ->in('Feature'), so a Feature test boots the application
| and dies at tests/TestCase.php:19 on the sqlite connection: sqlite is forced,
| there is no test database file, and 18 models hardcode
| protected $connection = 'mysql2'.
|
| They are kept anyway. They are the honest record of what a POST must contain,
| and they are the only place a cross-organization catalog id or a real
| updateOrCreate against a real row can be asserted. But "kept" is not "verified",
| and a suite that cannot execute does not catch a regression. This file is the
| substitute, and it is deliberately NARROWER than the Feature tests: it pins the
| shape of the payload contract from the two sides that survive without a
| database, and refuses to pretend to cover anything else.
|
| What it pins, and why each one is silent when it breaks:
|
|   1. so_lines is gone from the save path. It was a json_encode() blob of the
|      line array that the controller decoded itself. Reinstating it is not a
|      syntax error and not a missing column -- the browser simply stops sending
|      the field the reader wants, every order saves with zero lines, and the
|      order total is derived as 0.00 from an empty item_group. Every assertion
|      in the suite still passes. That is why this is worth a source gate.
|
|   2. total_amount is gone from the save path AND from OrderStoreRequest's
|      rules(). The money is derived from the persisted line amounts
|      (persistLine) and summed in storeOrder/updateOrder. A surviving
|      $request->total_amount would be a browser-authored grand total written
|      back onto the order.
|
|   3. item_group is read from BOTH write paths, in the native array shape, and
|      each line's money comes from quantity x unit_cost_display rather than a
|      posted subtotal. This is the positive half of (1) and (2): a controller
|      that stopped reading the payload entirely would satisfy a ban on the old
|      names, so the replacement has to be pinned too.
|
|   4. OrderStoreRequest still requires item_group, and requires it non-empty.
|      min:1 is load-bearing rather than incidental -- it is what keeps
|      pruneLines()'s "an empty keptIds means prune everything" branch
|      unreachable, since whereNotIn('id', []) is a SQL syntax error.
|
| Prose is stripped before every assertion, for the same reason
| OrderParticularsMountTest strips it: BaseOrderController:509 says "The browser
| used to post total_amount directly" in a comment, and OrderStoreRequest's
| class docblock names total_amount twice. Unstripped, a comment could both
| satisfy an assertion and be tripped by one. # comments are NOT stripped:
| BaseOrderController.php:210 carries a "#" inside a double-quoted string, so a
| #-stripper would mangle real code to keep prose tidy.
|
| The last test is the one that makes the rest trustworthy. A string search that
| can only go green is not a gate, so the same detector is re-run over a copy of
| the real storeOrder() with the pre-refactor reader spliced back in, and has to
| report it. If someone rewrites the detector into a no-op, that test fails.
|
*/

const ORDER_PAYLOAD_CONTROLLER = 'app/Http/Controllers/Inflows/BaseOrderController.php';

const ORDER_PAYLOAD_STORE_REQUEST = 'app/Http/Requests/Orders/OrderStoreRequest.php';

/**
 * A file's source with every comment removed.
 *
 * Block comments (docblocks included) first, then // line comments. The line
 * pattern requires the // to begin a line or follow whitespace, so the
 * protocol-relative and regex-ish forms such as regex:/^[A-Za-z0-9 ...]+$/ -- the
 * // there follows a colon -- survive intact.
 */
function orderPayloadExecutableSource(string $repoRelativePath): string
{
    $full = dirname(__DIR__, 4).'/'.$repoRelativePath;

    expect(is_file($full))->toBeTrue("The payload contract source is missing at {$full}; every assertion below reads it.");

    $source = (string) file_get_contents($full);

    $source = preg_replace('#/\*.*?\*/#s', '', $source);
    $source = preg_replace('#(^|\s)//.*$#m', '$1', $source);

    return $source;
}

/**
 * One method's body, by brace matching from its signature.
 *
 * Scoped per method so an assertion can say "storeOrder reads item_group"
 * instead of "the file mentions item_group twice somewhere". StoreOrder and
 * updateOrder are the two halves of the contract and they can diverge silently;
 * a whole-file count cannot tell which half lost it.
 */
function orderPayloadMethodSource(string $repoRelativePath, string $method): string
{
    $source = orderPayloadExecutableSource($repoRelativePath);

    expect(preg_match("/function\s+{$method}\s*\(/", $source, $matches, PREG_OFFSET_CAPTURE))
        ->toBe(1, "{$repoRelativePath} no longer declares {$method}(), so the payload contract has moved and this gate must be rewritten.");

    $start = $matches[0][1];
    $opening = strpos($source, '{', $start + strlen($matches[0][0]));

    expect($opening)->not->toBeFalse();

    $depth = 0;

    for ($i = $opening, $length = strlen($source); $i < $length; $i++) {
        if ($source[$i] === '{') {
            $depth++;
        } elseif ($source[$i] === '}') {
            $depth--;

            if ($depth === 0) {
                return substr($source, $start, $i - $start + 1);
            }
        }
    }

    throw new RuntimeException("Unbalanced braces while reading {$method}() out of {$repoRelativePath}.");
}

/**
 * Whether the source mentions a name, as a word.
 *
 * The word boundary is what keeps 'so_lines' from matching inside a longer
 * identifier, and what keeps the ban from tripping on prose that was already
 * stripped.
 */
function orderPayloadReferences(string $source, string $name): bool
{
    return preg_match('/(?<![A-Za-z0-9_])'.preg_quote($name, '/').'(?![A-Za-z0-9_])/', $source) === 1;
}

/** Both write paths, as [label => method source]. */
function orderPayloadWritePaths(): array
{
    return [
        'storeOrder' => orderPayloadMethodSource(ORDER_PAYLOAD_CONTROLLER, 'storeOrder'),
        'updateOrder' => orderPayloadMethodSource(ORDER_PAYLOAD_CONTROLLER, 'updateOrder'),
    ];
}

/**
 * The keys a rules() body declares, as key => [source, isArray].
 *
 * SHAPE, not formatting, which is the whole point. The earlier version of this
 * gate asserted the exact literal `'item_group' => ['required', 'array', 'min:1']`
 * and, for the scalar fields, the exact prefix `'date' => [`. Both are assertions
 * about how a rule is SPELT rather than about what it requires, so a harmless
 * reformat, a reorder, or a rule rewritten as a pipe string
 * (`'date' => 'required|date'`) either breaks a passing test or, in the pipe
 * case's direction, satisfies a needle meant for an array of rules. Reading the
 * keys out structurally and reporting whether each value is an array or a bare
 * string makes both the presence and the kind of a rule visible, and makes
 * reformatting a no-op.
 *
 * The value slice runs from a key's arrow to the NEXT declared key, so a
 * multi-line rule array is captured whole and a trailing rule is captured to the
 * end of the method.
 *
 * @return array<string, array{source: string, isArray: bool}>
 */
function orderPayloadRuleShapes(string $source): array
{
    preg_match_all("/'([A-Za-z0-9_.*-]+)'\s*=>/", $source, $matches, PREG_OFFSET_CAPTURE);

    $shapes = [];
    $count = count($matches[0]);

    for ($i = 0; $i < $count; $i++) {
        $arrow = $matches[0][$i][1] + strlen($matches[0][$i][0]);
        $next = $i + 1 < $count ? $matches[0][$i + 1][1] : strlen($source);
        $value = ltrim(substr($source, $arrow, $next - $arrow));

        $shapes[$matches[1][$i][0]] = [
            'source' => $value,
            'isArray' => str_starts_with($value, '['),
        ];
    }

    return $shapes;
}

// ------------------------------------------- the legacy envelope is unreadable

test('neither write path reads the legacy so_lines json envelope', function (string $source) {
    // so_lines was json_encode($lineArray) and the controller decoded it. Nothing
    // reads it now; a surviving reference means the save path is waiting on a
    // field no page posts, which persists the order with no lines and a 0.00
    // total while every test that only asserts sales_orders keeps passing.
    expect(orderPayloadReferences($source, 'so_lines'))->toBeFalse();
})->with(orderPayloadWritePaths());

test('no other method in the save path resurrects so_lines', function () {
    // Scoped separately from the two write paths on purpose: so_lines used to be
    // decoded in a helper, and a ban that only covered storeOrder/updateOrder
    // would miss it being reintroduced one level down.
    expect(orderPayloadReferences(orderPayloadExecutableSource(ORDER_PAYLOAD_CONTROLLER), 'so_lines'))->toBeFalse();
});

// ----------------------------------------------- the total is derived, not posted

test('the controller never reads a browser posted total', function () {
    // $order->amount is assigned from round($total, 2) in both write paths, and
    // $total is the sum of the persisted SalesOrderItem::amount values. A
    // $request->total_amount here would let the browser author the order total.
    expect(orderPayloadReferences(orderPayloadExecutableSource(ORDER_PAYLOAD_CONTROLLER), 'total_amount'))->toBeFalse();
});

test('each write path derives the order total from the lines it persisted', function (string $source) {
    expect($source)->toContain("\$request->input('item_group'")
        ->and($source)->toContain('$order->amount = round($total, 2);');
})->with(orderPayloadWritePaths());

test('a line subtotal is quantity times the display cost, not a posted subtotal', function () {
    $persistLine = orderPayloadMethodSource(ORDER_PAYLOAD_CONTROLLER, 'persistLine');

    // The native-array shape: quantity and unit_cost_display are read off the
    // posted row, and unit_cost_display is comma stripped because the field is a
    // formatted string the user types into. 'subtotal' was the browser's own
    // multiplication of the same two numbers, and trusting it let a payload
    // assert its own arithmetic.
    expect($persistLine)->toContain("\$row['unit_cost_display']")
        ->and($persistLine)->toContain("\$row['quantity']")
        ->and($persistLine)->toContain('round($qty * $unitCost, 2)')
        // 'subtotal' is still the NAME of the local the multiplication lands in,
        // so the ban is on the posted key, not the word: the old payload carried
        // its own 'subtotal' per line and trusting it let a crafted payload
        // assert its own arithmetic. The absence asserted here is specifically
        // "$row['subtotal']".
        ->and($persistLine)->not->toContain("\$row['subtotal']")
        ->and($persistLine)->not->toContain('subtotal"]');
});

test('line breakdowns are read from the posted row as a native array', function () {
    $persistLine = orderPayloadMethodSource(ORDER_PAYLOAD_CONTROLLER, 'persistLine');
    $persistBreakdowns = orderPayloadMethodSource(ORDER_PAYLOAD_CONTROLLER, 'persistBreakdowns');

    expect($persistLine)->toContain("\$row['breakdowns']")
        ->and($persistBreakdowns)->toContain("\$breakdown['qty']")
        ->and($persistBreakdowns)->toContain("\$breakdown['description']");
});

// -------------------------------------------------------------- the request side

test('the store request requires the particulars array and nothing legacy', function () {
    $rules = orderPayloadRuleShapes(orderPayloadMethodSource(ORDER_PAYLOAD_STORE_REQUEST, 'rules'));

    // The positive half. A ban on 'so_lines' alone is satisfiable by a request
    // that validates neither shape, and then every POST fails on a missing field
    // the request never asked for.
    expect($rules)->toHaveKey('item_group')
        ->and($rules['item_group']['isArray'])->toBeTrue()
        ->and($rules['item_group']['source'])->toContain("'required'")
        ->and($rules['item_group']['source'])->toContain("'array'")
        // min:1 is load-bearing rather than incidental -- it is what keeps
        // pruneLines()'s "an empty keptIds prunes everything" branch unreachable,
        // since whereNotIn('id', []) is a SQL syntax error.
        ->and($rules['item_group']['source'])->toContain("'min:1'")
        // total_amount is derived server-side, so there is nothing to validate.
        // A rule here would be either dead (the field is never posted) or a trap
        // for anyone who posts it. Key ABSENCE, not a formatting ban.
        ->and(array_keys($rules))->not->toContain('so_lines')
        ->and(array_keys($rules))->not->toContain('total_amount');
});

test('the update request adds only ownership scoping on top of the store rules', function () {
    $rulesForLines = orderPayloadMethodSource('app/Http/Requests/Orders/OrderUpdateRequest.php', 'rulesForLines');

    // rulesForLines() returns $this->rules() and adds two keys. If it ever stops
    // delegating -- building its own array instead -- the particulars rules are
    // silently lost on every update while the store path keeps validating them.
    expect($rulesForLines)->toContain('$rules = $this->rules();')
        // Read as a reference rather than as a formatted assignment, so a
        // reformat of the offset assignment is not a failure.
        ->and(orderPayloadReferences($rulesForLines, 'item_group.*.id'))->toBeTrue()
        ->and(orderPayloadReferences($rulesForLines, 'item_group.*.breakdowns.*.id'))->toBeTrue()
        ->and(orderPayloadReferences($rulesForLines, 'total_amount'))->toBeFalse();
});

test('the required scalar document fields are still declared, as rule arrays', function () {
    $rules = orderPayloadRuleShapes(orderPayloadMethodSource(ORDER_PAYLOAD_STORE_REQUEST, 'rules'));

    // date, status and customer_id back NOT NULL columns on sales_orders, and the
    // controller dereferences $request->customer_id and $order->project without a
    // guard. A payload that drops them fails in the database or fatals, rather
    // than being rejected with a message naming the field.
    //
    // isArray is the load-bearing half. The previous version asserted the literal
    // prefix `'date' => [`, which a pipe string satisfies just as well: swapping
    // the array for `'date' => 'required|date'` is a real change to the rules and
    // the old needle could not see it.
    foreach (['date', 'status', 'customer_id', 'project_id'] as $field) {
        expect($rules)->toHaveKey($field)
            ->and($rules[$field]['isArray'])->toBeTrue(
                "{$field} is declared as a bare string rather than an array of rules; a pipe string is a different declaration and needs its own check."
            );
    }
});

// ------------------------------------------------------------- the gate itself

test('the payload detectors fail on a reintroduced so_lines reader', function () {
    $storeOrder = orderPayloadMethodSource(ORDER_PAYLOAD_CONTROLLER, 'storeOrder');

    // Green against the real source.
    expect(orderPayloadReferences($storeOrder, 'so_lines'))->toBeFalse();

    // Now the pre-refactor read, spliced in exactly where item_group is read
    // today. The same detector has to report it -- if the detector were a
    // no-op, or the word-boundary regex too strict to match a real identifier,
    // this assertion is where it shows.
    $reintroduced = str_replace(
        "\$request->input('item_group', [])",
        "json_decode(\$request->input('so_lines'), true)",
        $storeOrder
    );

    expect($reintroduced)->not->toBe($storeOrder)
        ->and(orderPayloadReferences($reintroduced, 'so_lines'))->toBeTrue();
});

test('the payload detectors fail on a reintroduced browser total', function () {
    $updateOrder = orderPayloadMethodSource(ORDER_PAYLOAD_CONTROLLER, 'updateOrder');

    expect(orderPayloadReferences($updateOrder, 'total_amount'))->toBeFalse();

    $reintroduced = str_replace(
        '$order->amount = round($total, 2);',
        '$order->amount = (float) $request->total_amount;',
        $updateOrder
    );

    expect($reintroduced)->not->toBe($updateOrder)
        ->and(orderPayloadReferences($reintroduced, 'total_amount'))->toBeTrue();
});

test('comment stripping is proven on the comments themselves, not on their wording', function () {
    // The reason every assertion above reads the stripped source: both files
    // carry comments, and an unstripped read would let a comment satisfy a ban
    // (a file whose only mention of so_lines was prose would pass) or trip one
    // (editing a comment would fail a passing test).
    //
    // The previous version of this test asserted the exact PROSE -- that
    // BaseOrderController contains "The browser used to post" and OrderStoreRequest
    // contains "deliberately absent" -- which meant reword either comment and the
    // gate went red for a change that altered no behaviour, and deleting either
    // comment entirely made the test vacuously true. What is pinned here is the
    // MECHANISM, from both directions and without naming a single word of it:
    //
    //   1. the raw source really does contain block comments and `//` line
    //      comments, so the needles below are needles that exist;
    //   2. the stripped source contains neither, so no comment can reach an
    //      assertion;
    //   3. the stripped source is materially shorter, so the stripper is not
    //      passing by accident on a file that had little to remove;
    //   4. the stripped source still has the code.
    $files = [
        ORDER_PAYLOAD_CONTROLLER => 3000,
        ORDER_PAYLOAD_STORE_REQUEST => 3000,
    ];

    foreach ($files as $path => $minimumRemovedBytes) {
        $raw = (string) file_get_contents(dirname(__DIR__, 4).'/'.$path);
        $stripped = orderPayloadExecutableSource($path);

        expect($raw)->toContain('/*')
            ->and($raw)->toContain('//')
            ->and($stripped)->not->toContain('/*')
            // The same (^|\s)// pattern the stripper uses, so the check cannot
            // pass by disagreeing with it about what a line comment is.
            ->and(preg_match('#(^|\s)//#m', $stripped))->toBe(0)
            ->and(strlen($raw) - strlen($stripped))->toBeGreaterThan($minimumRemovedBytes)
            ->and($stripped)->toContain('=>');
    }

    // Still real code, in both files.
    expect(orderPayloadExecutableSource(ORDER_PAYLOAD_CONTROLLER))->toContain("\$request->input('item_group'");
});
