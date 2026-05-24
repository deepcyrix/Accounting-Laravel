<?php

return [
    /*
     * PDF Generation Rate Limiting Configuration
     *
     * This handles rate limiting for PDF generation with Cloudflare Browser Rendering
     */

    'cloudflare_browser' => [
        'enabled' => env('PDF_RATE_LIMITING_ENABLED', true),

        /*
         * Tier determines the rate limit
         * 'free': 1 request per 10 seconds
         * 'paid': 10 requests per second
         */
        'tier' => env('CLOUDFLARE_TIER', 'free'),

        // Rate limits (in seconds between requests)
        'limits' => [
            'free' => 15,   // 1 per 10 seconds
            'paid' => 2.0,  // 10 per second
        ],
    ],

    /*
     * Queue configuration for batch PDF exports
     * When generating many PDFs, consider using queued job dispatch
     */
    'queue' => [
        'enabled' => env('PDF_EXPORT_QUEUE_ENABLED', false),
        'connection' => env('QUEUE_CONNECTION', 'sync'),
        'timeout' => 3600, // 1 hour
    ],
];
