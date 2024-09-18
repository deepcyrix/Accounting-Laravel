<?php

use App\Models\Inflows\Invoice;
use Illuminate\Http\Testing\File;
use Illuminate\Http\Testing\FileFactory;

beforeEach(function () {
    // $this->actingAs(
    //     so::factory()->create(['email' => 'admin@admin.com'])
    // );
    $this->signInClient();
    $this->seed(\Database\Seeders\ProjectSeeder::class);
    $this->seed(\Database\Seeders\CustomerSeeder::class);
    $this->seed(\Database\Seeders\SolarFlowSeeder::class);

    $this->withoutExceptionHandling();
});

test('displays index view with progress billing invoices', function () {
    $user = $this->signInClient();
    $invoices = Invoice::factory()
        ->count(5)
        ->create(['collection_status' => 'unpaid', 'category' => 'progress-billing', 'creator_id' => $user->id]);

    $response = $this->get(route('portal.progress-billing-invoices.index'));

    //make sure the route is correct
    $response
        ->assertOk()
        ->assertViewIs('portal.inflows.progress-billing-invoices.index') //Make sure the file is located correctly
        ->assertViewHas('invoices');
});

test('stores the progress billing invoice draft', function () {
    $qty = $this->faker->randomNumber(2);
    $unit_cost = $this->faker->randomNumber(5);
    $amount = $unit_cost * $qty;
    $vat = $amount * 0.12;
    $invLines = [[
        'item' => 'item',
        'description' => 'description',
        'quantity' => $qty,
        'unit_cost' => $unit_cost,
        'subtotal' => $amount,
        'vat_type' => $this->faker->randomElement(['VATable', 'VAT Exempt', 'VAT Zero_Rated']),
        'breakdowns' => [[
            'brk_desc' => 'Description',
            'brk_qty' => $qty,
        ]],
    ]];
    $downpayments = [[
        'dwn_desc' => 'description',
        'dwn_amt' => 200,
        'dwn_percent' => 3,
    ]];
    $data = Invoice::factory()
        ->make([
            'category' => 'progress-billing',
            // 'type' => 'ExVAT',
            'invStatus' => 'draft',
            'invLines' => json_encode($invLines),
            'vat' => $vat,
            'totalDue' => $amount,
            'downpayments' => json_encode($downpayments),
            'subtotalSales' => $amount,
        ])
        ->toArray();

    $response = $this->post(route('portal.progress-billing-invoices.store'), $data);

    $inv = Invoice::latest('id')->first();

    //assert that it gets the latest data first
    $this->assertDatabaseHas('invoices', ['code' => $inv->code]);
});

test('updates the progress billing invoice draft', function () {
    $user = $this->signInClient();
    $qty = $this->faker->randomNumber(2);
    $unit_cost = $this->faker->randomNumber(5);
    $amount = $unit_cost * $qty;
    $vat = $amount * 0.12;
    $invLines = [[
        'item' => 'item',
        'description' => 'description',
        'quantity' => $qty,
        'unit_cost' => $unit_cost,
        'subtotal' => $amount,
        'vat_type' => $this->faker->randomElement(['VATable', 'VAT Exempt', 'VAT Zero_Rated']),
        'breakdowns' => [[
            'brk_desc' => 'Description',
            'brk_qty' => $qty,
        ]],
    ]];
    $downpayments = [[
        'dwn_desc' => 'description',
        'dwn_amt' => 200,
        'dwn_percent' => 3,
    ]];
    $inv = Invoice::factory()->create(['creator_id' => $user->id]);
    $data = [
        'inv_date' => $this->faker->date,
        'due_date' => $this->faker->date,
        'vatable' => $this->faker->randomNumber(3),
        'vatz' => $this->faker->randomNumber(2),
        'vatx' => $this->faker->randomNumber(2),
        'customer_id' => $this->faker->numberBetween(1, 5),
        'category' => 'progress-billing',
        'type' => 'ExVAT',
        'invStatus' => 'draft',
        'invLines' => json_encode($invLines),
        'vat' => $vat,
        'totalDue' => $amount,
        'downpayments' => json_encode($downpayments),
        'subtotal' => $amount,
        'total' => $amount,
    ];

    $response = $this->patch(route('portal.progress-billing-invoices.update', $inv), $data);

    $data['id'] = $inv->id;

    $this->assertDatabaseHas('invoices', ['id' => $data['id']]);

    $response->assertRedirect(route('portal.progress-billing-invoices.index'));
});

test('stores the progress billing invoice submit', function () {
    $qty = $this->faker->randomNumber(2);
    $unit_cost = $this->faker->randomNumber(5);
    $amount = $unit_cost * $qty;
    $vat = $amount * 0.12;
    $invLines = [[
        'item' => 'item',
        'description' => 'description',
        'quantity' => $qty,
        'unit_cost' => $unit_cost,
        'subtotal' => $amount,
        'vat_type' => $this->faker->randomElement(['VATable', 'VAT Exempt', 'VAT Zero_Rated']),
        'breakdowns' => [[
            'brk_desc' => 'Description',
            'brk_qty' => $qty,
        ]],
    ]];
    $downpayments = [[
        'dwn_desc' => 'description',
        'dwn_amt' => 200,
        'dwn_percent' => 3,
    ]];
    $data = Invoice::factory()
        ->make([
            'category' => 'progress-billing',
            // 'type' => 'IncVAT',
            'invStatus' => 'sent',
            'invLines' => json_encode($invLines),
            'vat' => $vat,
            'totalDue' => $amount,
            'downpayments' => json_encode($downpayments),
            'subtotalSales' => $amount,
        ])
        ->toArray();

    $response = $this->post(route('portal.progress-billing-invoices.store'), $data);

    $inv = Invoice::latest('id')->first();

    //assert that it gets the latest data first
    $this->assertDatabaseHas('invoices', ['code' => $inv->code]);
});

test('updates the progress billing invoice submit', function () {
    $user = $this->signInClient();
    $qty = $this->faker->randomNumber(2);
    $unit_cost = $this->faker->randomNumber(5);
    $amount = $unit_cost * $qty;
    $vat = $amount * 0.12;
    $invLines = [[
        'item' => 'item',
        'description' => 'description',
        'quantity' => $qty,
        'unit_cost' => $unit_cost,
        'subtotal' => $amount,
        'vat_type' => $this->faker->randomElement(['VATable', 'VAT Exempt', 'VAT Zero_Rated']),
        'breakdowns' => [[
            'brk_desc' => 'Description',
            'brk_qty' => $qty,
        ]],
    ]];
    $downpayments = [[
        'dwn_desc' => 'description',
        'dwn_amt' => 200,
        'dwn_percent' => 3,
    ]];
    $inv = Invoice::factory()->create(['creator_id' => $user->id]);
    $data = [
        'inv_date' => $this->faker->date,
        'due_date' => $this->faker->date,
        'vatable' => $this->faker->randomNumber(3),
        'vatz' => $this->faker->randomNumber(2),
        'vatx' => $this->faker->randomNumber(2),
        'customer_id' => $this->faker->numberBetween(1, 5),
        'category' => 'progress-billing',
        // 'type' => 'IncVAT',
        'invStatus' => 'sent',
        'invLines' => json_encode($invLines),
        'vat' => $vat,
        'subtotal' => $amount,
        'total' => $amount,
        'totalDue' => $amount,
        'downpayments' => json_encode($downpayments),
    ];

    $response = $this->patch(route('portal.progress-billing-invoices.update', $inv), $data);

    $data['id'] = $inv->id;

    $this->assertDatabaseHas('invoices', ['id' => $data['id']]);

    $response->assertRedirect(route('portal.progress-billing-invoices.index'));
});

test('soft deletes the progress billing invoice', function () {
    $user = $this->signInClient();
    $order = Invoice::factory()
        ->create(['category' => 'progress-billing', 'creator_id' => $user->id]);

    $response = $this->delete(route('portal.progress-billing-invoices.destroy', $order));

    $response->assertRedirect(route('portal.progress-billing-invoices.index'));

    //This is for soft delete
    $this->assertSoftDeleted('invoices', ['id' => $order->id]);
});

test('restore the progress billing invoice', function () {
    $user = $this->signInClient();
    $order = Invoice::factory()
        ->create(['category' => 'progress-billing', 'creator_id' => $user->id]);

    $response = $this->delete(route('portal.progress-billing-invoices.destroy', $order));

    $response->assertRedirect(route('portal.progress-billing-invoices.index'));

    //This is for soft delete
    $this->assertSoftDeleted('invoices', ['id' => $order->id]);

    //Check if it can view the archives first
    $response = $this->get(route('portal.progress-billing-invoices.archives'));
    $response
        ->assertOk()
        ->assertViewIs('portal.inflows.progress-billing-invoices.archives');

    $response = $this->get(route('portal.progress-billing-invoices.restore', $order->id));

    $response->assertRedirect(route('portal.progress-billing-invoices.archives'));

    //This is for normal delete
    $this->assertDatabaseHas('invoices', ['id' => $order->id, 'deleted_at' => null]);
});

test('force deletes the progress billing invoice', function () {
    $user = $this->signInClient();
    $order = Invoice::factory()
        ->create(['category' => 'progress-billing', 'creator_id' => $user->id]);

    $response = $this->delete(route('portal.progress-billing-invoices.destroy', $order));

    $response->assertRedirect(route('portal.progress-billing-invoices.index'));

    //This is for soft delete
    $this->assertSoftDeleted('invoices', ['id' => $order->id]);

    //Check if it can view the archives first
    $response = $this->get(route('portal.progress-billing-invoices.archives'));
    $response
        ->assertOk()
        ->assertViewIs('portal.inflows.progress-billing-invoices.archives');

    $response = $this->delete(route('portal.progress-billing-invoices.forceDelete', $order->id));

    $response->assertRedirect(route('portal.progress-billing-invoices.archives'));

    //This is for normal delete
    $this->assertModelMissing($order);
});

test('upload main file on progress billing invoices', function () {
    // Create a test file
    //$file = File::create('test.pdf', 100, 'application/pdf');
    $user = $this->signInClient();
    $order = Invoice::factory()
        ->create(['category' => 'progress-billing', 'creator_id' => $user->id]);

    // Create a file upload object
    $fileFactory = new FileFactory();

    //$fileUpload = $fileFactory->create($file->getPathname(), $file->getClientOriginalName(), $file->getClientMimeType(), $file->getSize(), null, true);
    $pdfFile = $fileFactory->create('test.pdf', 100, 'application/pdf');

    $data = [
        'entity_upload_file' => $pdfFile,
    ];

    $response = $this->post(route('portal.progress-billing-invoices.upload', encrypt($order->code)), $data);
    expect(storage_path('app/invoices/'.$order->organization->code.'/'.$order->attachments()->first()->name))->toBeFile();
    //$response->assertRedirect(route('portal.progress-billing-orders.show',encrypt($order->code)));
});
