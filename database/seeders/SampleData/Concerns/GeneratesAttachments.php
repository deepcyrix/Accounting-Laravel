<?php

namespace Database\Seeders\SampleData\Concerns;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

trait GeneratesAttachments
{
    protected function attachSampleFiles(Model $doc, Carbon $at, bool $withSupporting = false): void
    {
        if (! $this->config->withAttachments || ! method_exists($doc, 'attachments')) {
            return;
        }

        $class = class_basename($doc);
        $code = $doc->code ?? $doc->getAttribute('id');
        $creator = $this->config->creatorId;

        $this->makeMedia($doc, "samples/{$class}/{$code}.pdf", "Sample {$class} {$code}.pdf", 'ff', $at, $creator);

        if ($withSupporting) {
            $this->makeMedia($doc, "samples/{$class}/{$code}-supporting.pdf", "Sample {$class} {$code} Supporting.pdf", 'sf', $at, $creator);
        }
    }

    protected function makeMedia(Model $doc, string $path, string $name, string $type, Carbon $at, ?int $creator): void
    {
        if ($this->config->uploadFiles) {
            $file = UploadedFile::fake()->create(basename($path), 256, 'application/pdf');
            storeSftpFile($path, $file);
        }

        $media = $doc->{'attachments'}()->firstOrCreate(
            [
                'attachment' => $path,
                'type' => $type,
            ],
            [
                'name' => $name,
                'uuid' => (string) Str::uuid(),
                'document_link' => 'https://drive.google.com/drive/home',
                'creator_id' => $creator,
            ]
        );

        if ($media->wasRecentlyCreated) {
            $media->timestamps = false;
            $media->created_at = $at;
            $media->updated_at = $at;
            $media->saveQuietly();
            $media->timestamps = true;
        }
    }
}
