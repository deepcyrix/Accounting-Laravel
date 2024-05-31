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

    /**
     * Generate fake file for general use.
     *
     * @param string $path
     * @return array<string, mixed>
     */
    public function generalFileUpload($path)
    {
        $file = UploadedFile::fake()->image('file1.png', 600, 600);
        $uuid = Str::uuid();
        $basicName = filePrefix($uuid) . $file->getClientOriginalExtension();
        $filename = $path . $basicName;

        $path = $filename;
        storeSftpFile($path, $file);

        return $this->state(function (array $attributes) use ($path, $basicName, $uuid) {
            return [
                'name' => $basicName,
                'uuid' => $uuid,
                'attachment' => $path,
                'type' => 'ff',
                'creator_id' => 1,
            ];
        });
    }

    /**
     * Generate fake file for the items.
     *
     * @param  \App\Models\Outflows\PaymentRequestItem  $pri
     * @return array<string, mixed>
     */
    public function forPaymentRequestItem(PaymentRequestItem $pri)
    {
        $file = UploadedFile::fake()->image('file1.png', 600, 600);
        $uuid = Str::uuid();
        $basicName = filePrefix($uuid) . $file->getClientOriginalExtension();
        $filename = $pri->organization->code . "/payment-request-items/{$pri->paymentRequest->code}/sf/" . $basicName;
        $path = $filename;
        storeSftpFile($path, $file);

        return $this->state(function (array $attributes) use ($path, $basicName, $uuid) {
            return [
                'name' => $basicName,
                'uuid' => $uuid,
                'attachment' => $path,
                'type' => 'ff',
                'creator_id' => 1,
            ];
        });
    }
}
