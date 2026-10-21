<?php

/*
|--------------------------------------------------------------------------
| The Reference Code pattern attribute must compile in the browser
|--------------------------------------------------------------------------
|
| sales-orders/{create,edit} and job-orders/{create,edit} render the Reference
| Code field with
|
|     pattern="^[A-Za-z0-9 _\\-()]{0,30}$"
|
| Chrome compiles <input pattern> as a REGULAR EXPRESSION WITH THE `v` FLAG
| (the HTML spec changed to match ES2024 Unicode sets mode). Under `v`, the
| punctuators ( ) [ ] { } / - | must be escaped inside a character class, so
| the unescaped `(` `)` -- and the doubled backslash, which leaves a bare `-`
| behind -- make the attribute an invalid regexp. Chrome does not fail quietly:
| it logs, on every interaction that validates the field,
|
|     Pattern attribute value ^[A-Za-z0-9 _\\-()]{0,30}$ is not a valid
|     regular expression: Uncaught SyntaxError: Invalid regular expression:
|     /^[A-Za-z0-9 _\\-()]{0,30}$/v: Invalid character in character class
|
| which is what QA saw when typing into the field. The corrected value
|
|     pattern="^[A-Za-z0-9 _\-\(\)]{0,30}$"
|
| compiles under both `v` and `u` and accepts exactly the same characters the
| server rule allows (OrderStoreRequest:78, regex:/^[A-Za-z0-9 _\-()]+$/ -- a
| PCRE character class, where parens are literal and need no escaping).
|
| The first test asks Node to compile each value exactly the way Chrome does,
| so it checks the real semantics rather than my reading of the spec. The
| second test is the dependency-free backstop: no node binary, no skipped
| coverage of this defect class.
|
| Scope note: the same broken string is copy-pasted into ~25 other views
| (invoices, vouchers, cash advances). It was deliberately left alone in this
| branch -- only the four pages in the QA report were corrected -- so this
| dataset lists those four and must be extended if the others are fixed too.
|
*/

/** The four order Create/Edit pages covered by the QA report. */
function orderPagePatternPages(): array
{
    return [
        ['label' => 'sales-orders create', 'path' => 'resources/views/portal/inflows/sales-orders/create.blade.php'],
        ['label' => 'sales-orders edit', 'path' => 'resources/views/portal/inflows/sales-orders/edit.blade.php'],
        ['label' => 'job-orders create', 'path' => 'resources/views/portal/inflows/job-orders/create.blade.php'],
        ['label' => 'job-orders edit', 'path' => 'resources/views/portal/inflows/job-orders/edit.blade.php'],
    ];
}

/** Literal pattern="..." values on the page (they contain no Blade echoes). */
function orderPagePatternValues(string $path): array
{
    $full = dirname(__DIR__, 3).'/'.$path;

    expect(is_file($full))->toBeTrue("The page is missing at {$full}; every assertion below reads it.");

    preg_match_all('/pattern="([^"]*)"/', (string) file_get_contents($full), $matches);

    return $matches[1];
}

test('every pattern attribute on an order page compiles as a browser v-flag regexp', function (string $label, string $path) {
    $values = orderPagePatternValues($path);

    expect($values)->not->toBeEmpty(
        "{$label} has no pattern attribute any more; drop it from orderPagePatternPages() if that is deliberate."
    );

    $node = trim((string) shell_exec('command -v node 2>/dev/null'));

    if ($node === '') {
        $this->markTestSkipped('node is not installed; the unescaped-parenthesis test below still guards this defect.');
    }

    // Chrome compiles the attribute as `new RegExp(value, 'v')`; ask the same
    // engine rather than re-implementing its grammar in PHP (PCRE accepts an
    // unescaped paren inside a class, which is exactly why PHP cannot catch
    // this bug).
    $script = 'const list = JSON.parse(process.argv[1]);'
        .'const bad = [];'
        .'for (const p of list) { try { new RegExp(p, "v"); } catch (e) { bad.push(p + " :: " + e.message); } }'
        .'if (bad.length) { console.log(bad.join("\n")); process.exit(1); }'
        .'console.log("ok");';

    $command = $node.' -e '.escapeshellarg($script).' '.escapeshellarg((string) json_encode($values));
    $output = trim((string) shell_exec($command.' 2>&1'));

    expect($output)->toBe(
        'ok',
        "{$label} ships a pattern the browser cannot compile, so Chrome logs a SyntaxError when the field validates: {$output}"
    );
})->with(array_map(
    fn (array $page) => [$page['label'], $page['path']],
    orderPagePatternPages()
));

test('order page pattern attributes contain no unescaped parentheses', function (string $label, string $path) {
    foreach (orderPagePatternValues($path) as $pattern) {
        // Under the `v` flag an unescaped ( or ) inside a character class is
        // a SyntaxError. Lookbehind keeps the correctly escaped \( \) out of
        // the match.
        expect(preg_match('/(?<!\\\\)[()]/', $pattern))->toBe(
            0,
            "{$label} pattern \"{$pattern}\" has an unescaped parenthesis; escape it as \\( \\) or Chrome rejects the whole attribute."
        );
    }
})->with(array_map(
    fn (array $page) => [$page['label'], $page['path']],
    orderPagePatternPages()
));
