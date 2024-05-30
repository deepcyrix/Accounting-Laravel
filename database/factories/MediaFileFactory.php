<?php

namespace Database\Factories;

use App\Models\Outflows\PaymentRequestItem;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MediaFile>
 */
class MediaFileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'name' => $this->faker->word(),
            'uuid' => $this->faker->uuid(),
            'attachment' => $this->faker->uuid() . $this->faker->fileExtension(),
            'type' => $this->faker->word(),
            'creator_id' => 1,
        ];
    }

    public function forPaymentRequestItem(PaymentRequestItem $pri)
    {
        // $path = 'prf-items/' . $pri->organization->code . '/payment-request-items/sf';

        // if (!Storage::directoryExists($path)) {
        //     Storage::createDirectory($path);
        // }

        $file = UploadedFile::fake()->image('file1.png', 600, 600);
        $uuid = Str::uuid();
        $basicName = filePrefix($uuid) . $file->getClientOriginalExtension();
        $filename = $pri->organization->code . "/payment-request-items/{$pri->paymentRequest->code}/sf/" . $basicName;
        $path = $filename;
        storeSftpFile($path, $file);

        return $this->state(function (array $attributes) use ($path, $basicName, $uuid) {
            return [
                // 'mediable_type' => $pri::class,
                // 'mediable_id' => $pri->id,
                // 'type' => 'ff',
                // 'uuid' => pathinfo($file, PATHINFO_FILENAME),
                // 'attachment' => $path . '/' . $file,
                'name' => $basicName,
                'uuid' => $uuid,
                'attachment' => $path,
                'type' => 'ff',
                'creator_id' => 1,
            ];
        });
    }
}
