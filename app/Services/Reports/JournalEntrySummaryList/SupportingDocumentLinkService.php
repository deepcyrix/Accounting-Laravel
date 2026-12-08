<?php

namespace App\Services\Reports\JournalEntrySummaryList;

use App\Models\MediaFile;
use Illuminate\Database\Eloquent\Model;

class SupportingDocumentLinkService
{
    /**
     * Load the attachments of every source transaction in one query.
     */
    public function preload($journals): void
    {
        $journables = $journals->pluck('journable')
            ->filter()
            ->groupBy(fn (Model $model) => $model->getMorphClass());

        foreach ($journables as $type => $models) {
            $attachments = MediaFile::query()
                ->where('mediable_type', $type)
                ->whereIn('mediable_id', $models->pluck('id'))
                ->get()
                ->groupBy('mediable_id');

            foreach ($models as $model) {
                if (method_exists($model, 'attachments')) {
                    $model->setRelation('attachments', $attachments->get($model->id, collect()));
                }
            }
        }
    }

    /**
     * List every uploaded supporting document of a source transaction.
     */
    public function resolveDocs(?Model $journable): array
    {
        return $this->attachments($journable)
            ->filter(fn ($file) => $file->attachment && ! $this->isTaxCertificate($file))
            ->map(fn ($file) => route('portal.media-files.retrieve', $file->uuid))
            ->values()
            ->all();
    }

    /**
     * List every external supporting document link of a source transaction.
     */
    public function resolveLinks(?Model $journable): array
    {
        return $this->attachments($journable)
            ->filter(fn ($file) => $file->document_link && ! $this->isTaxCertificate($file))
            ->pluck('document_link')
            ->values()
            ->all();
    }

    private function attachments(?Model $journable)
    {
        if (! $journable || ! method_exists($journable, 'attachments')) {
            return collect();
        }

        return $journable->attachments ?? collect();
    }

    private function isTaxCertificate($file): bool
    {
        return str_contains((string) $file->remarks, 'Tax certificate');
    }
}
