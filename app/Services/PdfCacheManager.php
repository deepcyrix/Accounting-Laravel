<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class PdfCacheManager
{
    private const CACHE_DISK = 'local_public';
    private const CACHE_PATH = 'pdf-cache';
    private const CACHE_TTL = 86400; // 24 hours

    /**
     * Generate cache key for a payment request PDF
     *
     * @param int $module_id
     * @param string $updatedAt
     * @return string
     */
    public static function getCacheKey($module_id, $updatedAt)
    {
        return "module_{$module_id}_" . strtotime($updatedAt);
    }

    /**
     * Get cache file path
     *
     * @param string $organization_code
     * @param string $cacheKey
     * @return string
     */
    private static function getCachePath($organization_code, $cacheKey)
    {
        return self::CACHE_PATH . "/{$organization_code}/{$cacheKey}.pdf";
    }

    /**
     * Check if PDF is cached
     *
     * @param string $organization_code
     * @param string $cacheKey
     * @return bool
     */
    public static function isCached($organization_code, $cacheKey)
    {
        return Storage::disk(self::CACHE_DISK)->exists(self::getCachePath($organization_code, $cacheKey));
    }

    /**
     * Get cached PDF path
     *
     * @param string $organization_code
     * @param string $cacheKey
     * @return string|null
     */
    public static function getCachedFile($organization_code, $cacheKey)
    {
        $path = self::getCachePath($organization_code, $cacheKey);

        if (!Storage::disk(self::CACHE_DISK)->exists($path)) {
            return null;
        }

        return Storage::disk(self::CACHE_DISK)->path($path);
    }

    /**
     * Save PDF to cache
     *
     * @param string $cacheKey
     * @param string $pdfContent
     * @return string Path to cached file
     */
    public static function savePdf($organization_code, $cacheKey, $pdfContent)
    {
        $path = self::getCachePath($organization_code, $cacheKey);

        // Ensure cache directory exists
        Storage::disk(self::CACHE_DISK)->makeDirectory(self::CACHE_PATH, 0755, true);

        // Save PDF content
        Storage::disk(self::CACHE_DISK)->put($path, $pdfContent);

        return Storage::disk(self::CACHE_DISK)->path($path);
    }

    /**
     * Get or generate PDF (returns cached if available)
     *
     * @param string $cacheKey
     * @param callable $generator Function that generates PDF content
     * @return string Path to PDF file
     */
    public static function getOrGenerate($organization_code, $cacheKey, callable $generator)
    {
        // Check if cached
        $cachedPath = self::getCachedFile($organization_code, $cacheKey);
        if ($cachedPath && file_exists($cachedPath)) {
            // return $cachedPath;
        }

        // Generate new PDF
        $pdfContent = $generator();

        // Save to cache
        return self::savePdf($organization_code, $cacheKey, $pdfContent);
    }

    /**
     * Delete cached PDF
     *
     * @param string $cacheKey
     * @return bool
     */
    public static function delete($organization_code, $cacheKey)
    {
        $path = self::getCachePath($organization_code, $cacheKey);

        if (Storage::disk(self::CACHE_DISK)->exists($path)) {
            return Storage::disk(self::CACHE_DISK)->delete($path);
        }

        return false;
    }

    /**
     * Clear old cache files (older than TTL)
     *
     * @return int Number of files deleted
     */
    public static function clearOldCache($organization_code)
    {
        $files = Storage::disk(self::CACHE_DISK)->listContents(self::CACHE_PATH);
        $deletedCount = 0;
        $now = time();

        foreach ($files as $file) {
            // Skip directories
            if ($file->isDir()) {
                continue;
            }

            try {
                $filePath = $file->path();
                $lastModified = Storage::disk(self::CACHE_DISK)->lastModified($filePath);

                // Delete if older than TTL
                if (($now - $lastModified) > self::CACHE_TTL) {
                    if (Storage::disk(self::CACHE_DISK)->delete($filePath)) {
                        $deletedCount++;
                    }
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning("Error processing cache file during cleanup: " . $e->getMessage());
                continue;
            }
        }

        return $deletedCount;
    }

    /**
     * Invalidate cache for a payment request (when updated)
     *
     * @param int $module_id
     * @param string|null $oldUpdatedAt
     * @return bool
     */
    public static function invalidate($organization_code, $module_id, $oldUpdatedAt = null)
    {
        if ($oldUpdatedAt) {
            $cacheKey = self::getCacheKey($module_id, $oldUpdatedAt);
            return self::delete($organization_code, $cacheKey);
        }

        // Delete all cache files for this PR (if we don't know exact timestamp)
        $files = Storage::disk(self::CACHE_DISK)->listContents(self::CACHE_PATH);
        $deleted = false;

        foreach ($files as $file) {
            // Skip directories
            if ($file->isDir()) {
                continue;
            }

            try {
                $filePath = $file->path();
                $fileName = basename($filePath);

                if (strpos($fileName, "prf_{$module_id}_") === 0) {
                    if (Storage::disk(self::CACHE_DISK)->delete($filePath)) {
                        $deleted = true;
                    }
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning("Error invalidating cache file for PR {$module_id}: " . $e->getMessage());
                continue;
            }
        }

        return $deleted;
    }
}
