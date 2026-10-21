<?php

/*
|--------------------------------------------------------------------------
| jquery.repeater must be loaded by every page that boots the signatories JS
|--------------------------------------------------------------------------
|
| _partials/signatories/create-page-js.blade.php:200 and edit-page-js.blade.php:201
| both call $('.signatory-repeater').repeater({...}) unconditionally inside
| $(document).ready. That method is defined ONLY by
| public/doi/js/vendors/jquery.repeater.min.js -- jQuery core does not ship it.
| If the page does not load the plugin first, the browser throws
|
|     Uncaught TypeError: $(...).repeater is not a function
|
| and every handler registered AFTER that line in the same ready() block never
| runs, so the page loads "fine" with silently dead signatory add/remove.
|
| This happened for real: commits 9c41ba81e (Sales Orders) and a28575e49 (Job
| Orders) deleted the script tag from the vendor-scripts section while removing
| the old Knockout breakdown, not noticing the signatories partial still needed
| it. The two deletions looked obviously safe -- the other scripts on those
| lines WERE Knockout-only -- which is exactly why the dependency is pinned here
| rather than left to review.
|
| Load ORDER matters too: vendor-scripts is yielded before page-scripts
| (_layouts/portal.blade.php:165,167), so a tag inside page-scripts AFTER the
| signatories include would load the plugin too late to help. The assertion
| therefore compares positions, not just presence.
|
| Prose is stripped first (same reason as OrderParticularsMountTest): a Blade or
| HTML comment mentioning the filename must not satisfy the assertion.
|
*/

/** Every page that includes a signatories *-page-js partial. */
function signatoriesRepeaterPages(): array
{
    return [
        ['label' => 'sales-orders create', 'path' => 'resources/views/portal/inflows/sales-orders/create.blade.php'],
        ['label' => 'sales-orders edit', 'path' => 'resources/views/portal/inflows/sales-orders/edit.blade.php'],
        ['label' => 'job-orders create', 'path' => 'resources/views/portal/inflows/job-orders/create.blade.php'],
        ['label' => 'job-orders edit', 'path' => 'resources/views/portal/inflows/job-orders/edit.blade.php'],
    ];
}

/** Page source with Blade/HTML/block comments removed. */
function signatoriesRepeaterSource(string $path): string
{
    $full = dirname(__DIR__, 3).'/'.$path;

    expect(is_file($full))->toBeTrue("The page is missing at {$full}; every assertion below reads it.");

    $source = (string) file_get_contents($full);

    $source = preg_replace('/\{\{--.*?--\}\}/s', '', $source);
    $source = preg_replace('/<!--.*?-->/s', '', $source);

    return preg_replace('#/\*.*?\*/#s', '', $source);
}

test('a page that boots the signatories repeater JS loads jquery.repeater.min.js first', function (string $label, string $path) {
    $source = signatoriesRepeaterSource($path);

    $plugin = strpos($source, 'jquery.repeater.min.js');

    // Match the *-page-js include specifically, not the bare signatories
    // markup partial: _partials/signatories/create-page sits in the content
    // section (yielded first) and never calls .repeater(), so it must not be
    // the anchor the plugin position is compared against.
    preg_match('/@include\(\'_partials\.signatories\.(?:create|edit)-page-js\'/', $source, $matches, PREG_OFFSET_CAPTURE);
    $signatories = $matches[0][1] ?? false;

    // The page must actually include the signatories JS -- if a future edit
    // drops the partial, the plugin is genuinely unneeded and this dataset row
    // should be removed along with it, deliberately.
    expect($signatories)->not->toBeFalse(
        "{$label} no longer includes a signatories *-page-js partial; remove it from signatoriesRepeaterPages()."
    );

    expect($plugin)->not->toBeFalse(
        "{$label} includes the signatories partial, which calls .repeater(), but never loads jquery.repeater.min.js. ".
        'The browser throws Uncaught TypeError: $(...).repeater is not a function and every handler after it dies.'
    );

    // Position, not just presence: vendor-scripts is yielded before
    // page-scripts, so the plugin tag must appear above the partial include.
    expect($plugin)->toBeLessThan($signatories);
})->with(array_map(
    fn (array $page) => [$page['label'], $page['path']],
    signatoriesRepeaterPages()
));
