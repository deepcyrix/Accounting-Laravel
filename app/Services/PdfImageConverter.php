<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

/**
 * Converts external/SFTP images to base64 data URIs for PDF rendering
 *
 * Cloudflare's browser may not have reliable access to external image URLs
 * This converts images to embedded data URIs so they're guaranteed to render
 */
class PdfImageConverter
{
    /**
     * Convert an SFTP or external image URL to a base64 data URI
     *
     * @param string|null $url The image URL (SFTP or external)
     * @return string|null Data URI or original URL if conversion fails
     */
    public static function toDataUri($url)
    {
        if (!$url) {
            return null;
        }

        try {
            // Try to download the image
            $imageContent = self::downloadImage($url);

            if ($imageContent === null) {
                Log::warning("Failed to download image for data URI conversion: {$url}");
                return $url; // Fallback to original URL
            }

            // Detect MIME type
            $mimeType = self::detectMimeType($imageContent, $url);

            if (!$mimeType) {
                Log::warning("Could not detect MIME type for image: {$url}");
                return $url; // Fallback to original URL
            }

            // Convert to base64 data URI
            $base64 = base64_encode($imageContent);
            $dataUri = "data:{$mimeType};base64,{$base64}";

            Log::info("Successfully converted image to data URI: {$url}", [
                'mime_type' => $mimeType,
                'size' => strlen($imageContent),
            ]);

            return $dataUri;

        } catch (\Exception $e) {
            Log::warning("Error converting image to data URI: " . $e->getMessage(), ['url' => $url]);
            return $url; // Fallback to original URL
        }
    }

    /**
     * Download image content from URL
     *
     * @param string $url
     * @return string|null Image content or null if failed
     */
    private static function downloadImage($url)
    {
        try {
            $context = stream_context_create([
                'http' => [
                    'timeout' => 10, // 10 second timeout
                    'user_agent' => 'Mozilla/5.0 (Compatible; MaximaPDF)',
                ],
                'https' => [
                    'timeout' => 10,
                    'user_agent' => 'Mozilla/5.0 (Compatible; MaximaPDF)',
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ],
            ]);

            $imageContent = @file_get_contents($url, false, $context);
            return $imageContent !== false ? $imageContent : null;

        } catch (\Exception $e) {
            Log::debug("Error downloading image: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Detect MIME type from image content or URL
     *
     * @param string $content Image binary content
     * @param string $url Original URL for fallback detection
     * @return string|null MIME type (e.g., 'image/png')
     */
    private static function detectMimeType($content, $url)
    {
        // Try to detect from content using getimagesizefromstring
        if (function_exists('getimagesizefromstring')) {
            $info = @getimagesizefromstring($content);
            if ($info !== false && isset($info['mime'])) {
                return $info['mime'];
            }
        }

        // Fallback: detect from file extension in URL
        $extension = strtolower(pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION));

        $mimeTypes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
        ];

        return $mimeTypes[$extension] ?? 'image/png'; // Default to PNG
    }

    /**
     * Check if a URL is external/remote
     *
     * @param string $url
     * @return bool
     */
    public static function isExternal($url)
    {
        $parseUrl = parse_url($url);
        return isset($parseUrl['scheme']) && in_array($parseUrl['scheme'], ['http', 'https']);
    }

    /**
     * Batch convert multiple image URLs to data URIs
     *
     * @param array $urls Array of image URLs
     * @return array Array of data URIs (or original URLs if conversion failed)
     */
    public static function toDataUriMultiple($urls)
    {
        return array_map(function ($url) {
            return self::toDataUri($url);
        }, $urls);
    }
}
