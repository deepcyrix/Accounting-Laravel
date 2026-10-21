<?php

/*
|--------------------------------------------------------------------------
| Source contract for the particulars blade
|--------------------------------------------------------------------------
|
| A rendered-page test for this view is NOT executable in this repository:
| tests/Pest.php:15-17 binds Tests\TestCase (->in('Feature')) and that case
| dies at tests/TestCase.php:19, so anything under tests/Feature/ cannot run.
| Bootstrapping the component to assert on its HTML has the same problem.
|
| This file is the substitute gate. It reads the blade as TEXT and pins the
| parts of it that silently corrupt data when they drift:
|
|   1. The per-row TaskSelect key. Miss the epoch or the index and a surviving
|      row that slides into a removed row's index inherits that row's child
|      instance; TaskSelect::mount() -- the only reader of 'preselected' -- never
|      re-runs, and the widget displays the deleted item while
|      items.{index}.item_id holds the survivor's. The user sees one item and
|      the server persists another. OrderItemInputMoneyTest encodes the
|      component half of that contract; this file pins the view half, which is
|      the only place it can actually break.
|
|   2. The posted payload, WITH the blade variables intact. OrderStoreRequest
|      validates exactly these keys, so a renamed or dropped name is either an
|      unvalidated field or a validation error the user cannot act on. The
|      row index and the breakdown index are pinned as the two distinct
|      variables they are: collapsing $bIndex to $index keeps the SHAPE of
|      every name and turns each row's breakdowns into one array key, so PHP
|      keeps only the last description and the subtotal stops matching the
|      rows on screen. Nothing crashes; that is why it has to be a test.
|
|   3. unit_cost / subtotal / the order total are DERIVED server-side
|      (OrderItemInput::calculateTotals). If any of them ever appears as a
|      posted input the browser becomes the authority on money.
|
|   4. The event routing. Livewire.dispatch('selectOrderItem', {...}) is a
|      silent no-op on a full page load (the snapshot carries no
|      effects.listeners) and, when it does fire, PHP 8.1+ spreads a
|      CustomEvent detail as NAMED arguments, so a single `array $payload`
|      parameter never matches and the container throws
|      BindingResolutionException. @this.call() is the only working form.
|
|   5. Staged delete. Removing a row must destroy nothing until the enclosing
|      form is saved, so the view may not make a request of its own -- by any
|      mechanism. The legacy view fired an immediate unscoped
|      DELETE /portal/orders/remove-item/{id} and Task 10 deletes that route
|      precisely because deleting a row and then abandoning the form destroyed
|      data.
|
| Every assertion reads the blade with PROSE REMOVED (particularsExecutable-
| Source). Without that, a deleted guard or an added branch can be reinstated
| as a comment and the gate stays green, and a legitimate edit that merely
| mentions the word "sales" in a comment fails the type check. The gate is
| meant to fire on executable code only.
|
| Source-level rather than rendered assertions on purpose: the point of this
| gate is to fail on a one-token edit to the blade, which a render test could
| only do by booting the app.
|
*/

const ORDER_ITEM_INPUT_VIEW_PATH = 'resources/views/livewire/inflows/order-components/order-item-input.blade.php';

/** The source as a single string, with a loud failure if the view moved. */
function particularsViewSource(): string
{
    $path = dirname(__DIR__, 3).'/'.ORDER_ITEM_INPUT_VIEW_PATH;

    expect(is_file($path))->toBeTrue(
        "The particulars view is missing at {$path}; every assertion below reads it."
    );

    return (string) file_get_contents($path);
}

/**
 * The blade with everything that is only prose stripped out.
 *
 * Blade comments, html comments, block comments, // line comments and data-cy
 * values. The line-comment pattern requires the // to start a line or follow
 * whitespace, so the xmlns="http://www.w3.org/2000/svg" URL in the delete
 * modal's <svg> survives intact.
 *
 * A negative assertion is only meaningful against code, and a positive one is
 * only meaningful if prose cannot satisfy it.
 */
function particularsExecutableSource(): string
{
    $source = particularsViewSource();

    $source = preg_replace('/\{\{--.*?--\}\}/s', '', $source);        // {{-- blade --}}
    $source = preg_replace('/<!--.*?-->/s', '', $source);             // <!-- html -->
    $source = preg_replace('#/\*.*?\*/#s', '', $source);               /* block */
    $source = preg_replace('#(^|\s)//.*$#m', '$1', $source);           // // line
    $source = preg_replace('/\bdata-cy="[^"]*"/', 'data-cy=""', $source);

    return $source;
}

/**
 * Every posted name, un-normalised, in source order.
 *
 * The lookbehind keeps data-name="..." from being read as a posted name: \b
 * matches between the hyphen and the n, so a bare \b would have pulled every
 * renamed attribute into this list.
 */
function particularsPostedNames(string $source): array
{
    preg_match_all('/(?<![-\w])name="([^"]*)"/', $source, $matches);

    return $matches[1];
}

/**
 * The distinct posted names, braces normalised to `{{ $var }}` and the VARIABLE
 * KEPT.
 *
 * Collapsing every {{ $x }} to {*} is what let the breakdown loop variable be
 * renamed from $bIndex to $index without a single test failing, while PHP then
 * received one array key per row and silently kept the last description posted
 * under it. Whitespace inside the braces is normalised so that a cosmetic
 * reformat is not a failure; the variable name itself is load-bearing.
 */
function particularsPostedNameSet(string $source): array
{
    $set = [];

    foreach (particularsPostedNames($source) as $name) {
        $set[preg_replace('/\{\{\s*\$(\w+)\s*\}\}/', '{{ \$$1 }}', $name)] = true;
    }

    return array_keys($set);
}

// ------------------------------------------------------------ the posted payload

test('the particulars view posts exactly the nine item_group names the request validates', function () {
    // OrderStoreRequest::rules() reads item_group.{N}.{item_id,item,description,
    // quantity,unit_cost_display,breakdowns.{J}.{description,qty}} and
    // BaseOrderController keys its updateOrCreate on the line id, so [id] and
    // the breakdown [id] are load-bearing too.
    //
    // EXACTLY these nine, not "at least": a tenth name means the browser is
    // supplying a field the server does not validate, and the set comparison
    // catches that as well as a rename.
    //
    // The variables are part of each name, not decoration. {{ $index }} is the
    // row and {{ $bIndex }} is the breakdown within it; see the next test.
    expect(particularsPostedNameSet(particularsExecutableSource()))->toEqualCanonicalizing([
        'item_group[{{ $index }}][id]',
        'item_group[{{ $index }}][item_id]',
        'item_group[{{ $index }}][item]',
        'item_group[{{ $index }}][description]',
        'item_group[{{ $index }}][quantity]',
        'item_group[{{ $index }}][unit_cost_display]',
        'item_group[{{ $index }}][breakdowns][{{ $bIndex }}][id]',
        'item_group[{{ $index }}][breakdowns][{{ $bIndex }}][description]',
        'item_group[{{ $index }}][breakdowns][{{ $bIndex }}][qty]',
    ]);
});

test('the row index and the breakdown index are two distinct loop variables', function () {
    $source = particularsExecutableSource();

    // The corruption the test above has to catch is only possible if the two
    // loops share a variable, so the declarations are pinned as well: one row
    // loop, one breakdown loop, two different names. Exactly two loops, because
    // a second breakdown loop reusing $bIndex would post every breakdown of a
    // row under one key -- the same silent loss, with a set of names that still
    // compares equal.
    expect(substr_count($source, '@foreach'))->toBe(2)
        ->and($source)->toContain('@foreach ($items as $index => $item)')
        ->and($source)->toContain("@foreach (\$item['breakdowns'] as \$bIndex => \$breakdown)")
        ->not->toContain('@foreach ($items as $bIndex');

    // The same collapse is available on the state side: bindings all writing to
    // breakdowns.{index} overwrite each other in the payload, which Livewire
    // then round-trips back into the view.
    expect($source)
        ->toContain('wire:model.live="items.{{ $index }}.breakdowns.{{ $bIndex }}.description"')
        ->toContain('wire:model.live="items.{{ $index }}.breakdowns.{{ $bIndex }}.qty"')
        ->not->toContain('breakdowns.{{ $index }}');
});

test('item_group is a native array whose keys are blade indices, not a JSON blob', function () {
    $source = particularsExecutableSource();
    $names = particularsPostedNames($source);

    // Not vacuous: an empty list skips every assertion below, which is how the
    // json_encode guard this test used to carry could pass with the markup
    // emptied out. Nothing here may be conditional on the loop running.
    expect($names)->not->toBeEmpty();

    // A source-level ban, asserted ONCE here rather than from inside the loop
    // below: so_lines was json_encode($itemArray), Task 10 deletes its reader,
    // and json_encode must not come back under any name.
    expect(strtolower($source))->not->toContain('json_encode');

    foreach ($names as $name) {
        expect($name)->toStartWith('item_group[')
            ->and($name)->toMatch('/^item_group\[\{\{\s*\$\w+\s*\}\}\](?:\[[^\]]*\])+$/');
    }
});

test('item name field is a hidden input for all users', function () {
    $source = particularsExecutableSource();

    // All users now use the task-select dropdown. The item name is a hidden
    // input populated from the selected item. No free-text branch exists.
    expect($source)->toMatch(
        '/<input\s+type="hidden"\s+name="item_group\[\{\{\s*\$index\s*\}\}\]\[item\]"\s+value="{{ \$item\[\x27item\x27\] }}"/'
    );
    expect($source)->not->toMatch(
        '/@else\b.*?<input\s+type="text"\s+name="item_group\[\{\{\s*\$index\s*\}\}\]\[item\]"/s'
    );
});

// ------------------------------------------------ derived money is never posted

test('unit_cost, subtotal and the order total are display only', function () {
    $source = particularsExecutableSource();
    $names = particularsPostedNames($source);

    expect($names)->not->toBeEmpty();

    foreach ($names as $name) {
        // 'unit_cost]' does not match 'unit_cost_display]' -- the trailing ]
        // is what makes the check exact rather than a prefix collision.
        expect($name)->not->toContain('unit_cost]')
            ->and($name)->not->toContain('subtotal]')
            ->and($name)->not->toContain('total_amount');
    }

    // And the legacy escape hatches, by name, gone. BaseOrderController:473 and
    // :535 still read $request->total_amount; Task 10 is what stops reading it.
    expect($names)->not->toContain('total_amount')
        ->and($names)->not->toContain('so_lines');
});

test('the money field the browser does supply is bound back to the component', function () {
    $source = particularsExecutableSource();

    // wire:model.blur -- the server only reads on blur/submit; no live
    // round-trip while typing. x-mask:dynamic is inert (see comment below);
    // parseMoney() strips commas server-side.
    expect($source)
        ->toContain('name="item_group[{{ $index }}][unit_cost_display]"')
        ->toContain('wire:model.blur="items.{{ $index }}.unit_cost_display"')
        ->toContain('x-mask:dynamic="$money($input)"');
    
    // The unit_cost_display input must NOT have a value attribute (would cause
    // Livewire morph to clobber user typing). Other inputs in the same file
    // correctly have value attributes, so we check the specific input line.
    $unitCostLine = collect(explode("\n", $source))
        ->first(fn (string $line) => str_contains($line, 'name="item_group[{{ $index }}][unit_cost_display]"'));
    expect($unitCostLine)->not->toContain('value=');
});

test('the quantity field does not round-trip while typing', function () {
    $source = particularsExecutableSource();

    // The same defect the unit cost field shipped with (commit d7c9eef60):
    // wire:model.live sends a request per keystroke and the morph then writes
    // the server's view of the value back into the input. Quantity is parsed
    // server-side, so "1." comes back as "1" -- the decimal point, and any
    // digit typed before the response lands, is deleted under the user.
    //
    // wire:model.blur defers the sync to blur/submit; Alpine's recalc() (the
    // x-on:input handler) keeps the subtotal live in the browser, so nothing
    // is lost by not asking the server on every keystroke.
    expect($source)
        ->toContain('wire:model.blur="items.{{ $index }}.quantity"')
        ->not->toContain('wire:model.live="items.{{ $index }}.quantity"');

    // A value= attribute makes the input controlled: the morph re-applies the
    // last server-known value, which lags behind the keystrokes. Read the whole
    // tag so the check does not depend on which line the attribute sits on.
    preg_match('/<input\s+type="number"\s+name="item_group\[\{\{ \$index \}\}\]\[quantity\]"[^>]*>/s', $source, $matches);

    expect($matches)->toHaveCount(1, 'the quantity input could not be located in the view.');

    expect($matches[0])->not->toContain('value=');
});

// ---------------------------------------------------- the picker key contract

test('the per-row TaskSelect key is exactly order-item-{index}-{pickerEpoch}', function () {
    $source = particularsExecutableSource();

    // One widget per row and one key, so the key captured below is THE key.
    expect(substr_count($source, "@livewire('task-select'"))->toBe(1)
        ->and(substr_count($source, 'key('))->toBe(1);

    preg_match("/@livewire\('task-select'.*?\]\s*,\s*key\((.*?)\)\)/s", $source, $matches);

    expect($matches)->toHaveCount(2)
        ->and($matches[1])->toBe('"order-item-{$index}-{$pickerEpoch}"');
});

test('the picker key interpolates the row index and the epoch, and nothing else', function () {
    // Stated separately from the literal match above so a failure says WHICH
    // half of the corruption contract broke. Dropping $pickerEpoch reuses the
    // removed row's TaskSelect; dropping $index does the same to a row that
    // never moves.
    $source = particularsExecutableSource();

    preg_match('/key\("(.*?)"\)/', $source, $matches);

    expect($matches)->toHaveCount(2)
        ->and($matches[1])->toContain('{$index}')
        ->and($matches[1])->toContain('{$pickerEpoch}')
        // Order matters only for readability, but pinning it keeps the two
        // halves from being transposed into a shape nothing generates.
        ->and($matches[1])->toBe('order-item-{$index}-{$pickerEpoch}');
});

test('the row element keys and the breakdown element keys both carry the epoch', function () {
    $source = particularsExecutableSource();

    // A row and its breakdowns are separate keyed subtrees. Without the epoch
    // on the row, a survivor reuses the removed row's DOM subtree; without it
    // on a breakdown, addBreakRow/removeBreakRow reuse a deleted row's inputs
    // and post its description under the wrong index.
    expect($source)->toContain('wire:key="order-item-{{ $index }}"')
        ->and($source)->toContain('wire:key="break-{{ $index }}-{{ $bIndex }}-{{ $pickerEpoch }}"')
        ->and($source)->toContain('wire:key="row-remove-{{ $index }}-{{ $pickerEpoch }}"');
});

// ------------------------------------------------------------ event routing

test('the taskSelectChanged listener filters on the row selects by name', function () {
    $source = particularsExecutableSource();

    // Scoped to the listener BODY, read with prose removed. A guard that only
    // exists in a comment, or anywhere outside this handler, satisfies nothing.
    preg_match(
        "/(Livewire\.on\('taskSelectChanged', function \(payload\) \{.*?\n {4}\}\);)/s",
        $source,
        $matches
    );

    expect($matches)->toHaveCount(2);

    // The anchored regex is the only thing that stops this component reacting
    // to the branch, customer and project selects; the early return is the
    // guard. Without it, selecting a branch runs selectOrderItem here and
    // organizationWide()->findOrFail() throws ModelNotFoundException on an
    // unrelated control.
    expect($matches[1])
        ->toContain('/^order_item_select_(\d+)$/')
        ->toContain('if (! match) return;')
        // match[1] is the row index and data.value the picked id, positionally:
        // selectOrderItem($index, $itemId) takes untyped named parameters.
        ->toContain('@this.call(\'selectOrderItem\', match[1], data.value)');

    // The widget is named from the same expression the regex captures, so the
    // two cannot drift apart without this failing.
    expect($source)->toContain('\'name\'        => "order_item_select_{$index}"');
});

test('the view calls the component with @this.call, never Livewire.dispatch', function () {
    $source = particularsExecutableSource();

    expect($source)->toContain('@this.call(\'selectOrderItem\'')
        ->toContain('@this.call(\'removeOrderRow\'')
        ->toContain('@this.call(\'selectOrderItem\', match[1], data.value)')
        // Dispatching is a no-op on a full page load and a
        // BindingResolutionException when it does fire: PHP 8.1+ spreads a
        // CustomEvent detail as named arguments.
        ->and($source)->not->toContain('Livewire.dispatch')
        // The listeners are untyped named parameters; a positional array here
        // is the other half of that failure.
        ->and($source)->not->toContain('index: match[1]');
});

// ------------------------------------------------------------- staged delete

test('confirming the delete modal only unsets the row from component state', function () {
    $source = particularsExecutableSource();

    // Nothing is destroyed until the surrounding plain form is saved. The
    // confirm path goes through removeOrderRow and nowhere else.
    expect($source)
        ->toContain('id="modal-order-item-delete"')
        ->toContain('data-bs-target="#modal-order-item-delete"')
        ->toContain('@this.call(\'removeOrderRow\'')
        ->toContain('@this.call(\'removeOrderRow\', index)');
});

test('the view makes no request of its own, so removing a row destroys nothing', function () {
    $source = particularsExecutableSource();

    // Staged deletion is the entire point of the confirm modal, and the legacy
    // implementation violated it from exactly here: an immediate unscoped
    // DELETE /portal/orders/remove-item/{id} fired on confirm, so deleting a
    // row and then abandoning the form had already destroyed the line. Task 10
    // deletes that route; until then this is what keeps it unreachable.
    //
    // The gate is on the MECHANISM, not on two attribute spellings. Grepping
    // for method="POST" left fetch('/orders/items/'+index, {method: 'POST'})
    // sitting next to removeOrderRow with the whole suite green.
    //
    // Chained, one needle per assertion, deliberately: Pest's toContain is
    // variadic, so toContain($needle, $message) asserts the source CONTAINS
    // $message as well -- which makes not->toContain() a tautology that never
    // fires.
    expect($source)
        ->not->toContain('fetch(')
        ->not->toContain('XMLHttpRequest')
        ->not->toContain('axios')
        ->not->toContain('$.ajax')
        ->not->toContain('$.post')
        ->not->toContain('method="POST"')
        ->not->toContain('method="DELETE"')
        ->not->toContain('method="PUT"')
        ->not->toContain('method="PATCH"');
});

// ------------------------------------------------- the view does not know type

test('the view never branches on sales versus service', function () {
    $source = particularsExecutableSource();

    // OrderCatalog is the only place allowed to know which master list a row
    // came from. A $type check in the markup is how the two modules fork again,
    // which is the entire thing this refactor exists to stop.
    //
    // Read with prose removed, so a comment that mentions the two module names
    // while explaining the rule is not a false positive, and a commented-out
    // $type branch is not a pass.
    expect($source)
        ->not->toContain('$type')
        ->not->toContain('sales')
        ->not->toContain('service')
        // ...while still asking the component, rather than hardcoding a list.
        // `$this->` is required: Blade compiles a bare `$foo()` as a plain PHP
        // function call, and Livewire exposes properties, not methods, to a view.
        ->toContain('$this->catalogPermission()')
        ->toContain('$this->masterListUrl()')
        ->toContain('$this->masterListLabel()');
});

test('the catalog options are reshaped for the shared dropdown widget', function () {
    $source = particularsExecutableSource();

    // task-select reads $options as an id => label MAP: it emits the array key
    // as the <option> value and, for an array entry, looks up 'text'.
    // OrderItemInput::$itemOptions is a LIST of ['id' => .., 'name' => ..]
    // rows, so handing it over unchanged makes every option's value the
    // positional index: the dropdown labels the rows 0, 1, 2 ... , the trigger
    // falls back to the placeholder because isset($options[$selected]) is false
    // for a real id, search matches nothing, and picking one posts id 0 --
    // findOrFail(0) throws. The map is built here so the component's own
    // $itemOptions shape stays as its public contract.
    expect($source)
        ->toContain('collect($itemOptions)->pluck(\'name\', \'id\')->toArray()')
        ->and($source)->toContain('\'preselected\' => $item[\'item_id\'] ?? null');
});

test('every field the server rules require has a visible error slot', function () {
    $source = particularsExecutableSource();

    // OrderStoreRequest requires item, item_id, description, quantity and
    // unit_cost_display. A 422 that has no @error block for a field renders the
    // form with nothing telling the user what failed -- the request rejects,
    // the page comes back, and the message is invisible.
    //
    // Read the required keys off the request itself so this cannot drift:
    // a field added to the rules and not to the view fails here.
    $request = file_get_contents(
        dirname(__DIR__, 3).'/app/Http/Requests/Orders/OrderStoreRequest.php'
    );

    preg_match_all("/'item_group\.\*\.(item_id|item|description|quantity|unit_cost_display)'/", $request, $matches);

    $required = array_values(array_unique($matches[1]));

    expect($required)->not->toBeEmpty();

    $missing = array_values(array_filter(
        $required,
        fn (string $field) => ! str_contains($source, "@error('item_group.'.\$index.'.{$field}')")
    ));

    expect($missing)->toBe([], 'required fields with no @error block: '.implode(', ', $missing));
});

test('component methods are called through $this, never bare', function () {
    // Blade compiles a BARE `$foo()` as a plain PHP function call. Livewire
    // exposes public properties to the view, not methods, so a bare call raises
    // "Undefined variable" and the whole page 500s. `$this->foo()` is correct.
    //
    // This view shipped with `$catalogPermission()` bare and every source-text
    // test in this file still passed -- reading the markup as a string cannot
    // catch a render-time scoping error. Only this shape of check can.
    //
    // The one legitimate bare match is the Alpine directive, whose argument is a
    // JS expression inside an attribute, never PHP.
    $source = particularsExecutableSource();

    preg_match_all('/(?<![-\w$])\$([a-zA-Z_]\w*)\(/', $source, $matches);

    // Allow Alpine magic properties ($watch, $root) and the $money directive.
    $allowedBare = ['money', 'watch', 'root'];

    $bare = array_values(array_unique(array_diff($matches[1], $allowedBare)));

    expect($bare)->toBe([], 'bare component method calls in the view: '.implode(', ', $bare));

    // And positively: the three it actually needs are reached via $this.
    foreach (['catalogPermission', 'masterListUrl', 'masterListLabel'] as $method) {
        expect($source)->toContain('$this->'.$method.'()');
    }
});
