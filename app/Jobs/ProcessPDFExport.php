<?php
// app/Jobs/ProcessPDFExport.php
namespace App\Jobs;

use App\Models\User;
use App\Models\Organization;
use App\Notifications\ExportDoneNotification;
use App\Notifications\FailedExportNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class ProcessPDFExport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, IsMonitored, Queueable, SerializesModels;

    public array $actions = [];

    public function __construct(
        public string $controllerClass,
        public string $controllerMethod,
        public array $requestData,
        public string $fileName,
        public User $user,
        public ?int $organizationId = null,
        public ?array $additionalParams = [],
        public ?string $disk = 'local_public'
    ) {
        $this->onConnection('redis')->onQueue('exportpdf');
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // Set up the authenticated user for the job
        auth()->setUser($this->user);
        
        // If your app uses a custom auser() helper, set it in the container
        app()->instance('auth_user', $this->user);
        
        // Set organization context if available
        if ($this->organizationId) {
            $organization = Organization::find($this->organizationId);
            session(['organization_id' => $this->organizationId]);
        }
        
        // Reconstruct request from stored data
        request()->merge($this->requestData);
        
        // Create an instance of the specified controller
        $controller = app()->make($this->controllerClass);
        
        // Prepare parameters for the controller method
        $params = $this->additionalParams ?? [];
        
        // Call the controller method dynamically
        $pdfData = call_user_func_array([$controller, $this->controllerMethod], $params);
        
        // Check if pdfData has the expected structure
        if (!isset($pdfData['pdfContent']) || !isset($pdfData['filename'])) {
            throw new \Exception('PDF data structure is invalid');
        }
        
        // Store the PDF
        $storagePath = "exports/temp/{$this->fileName}.pdf";
        Storage::disk($this->disk)->put($storagePath, $pdfData['pdfContent']);
        
        // Prepare download action
        $this->actions[] = [
            'type' => 'url',
            'display' => 'Download PDF File',
            'link' => Storage::url($storagePath),
        ];
        
        // Send notification
        Notification::send(
            $this->user,
            new ExportDoneNotification(
                $this->user,
                new \stdClass(),
                $this->actions
            )
        );
    }

    public function failed(?\Throwable $exception)
    {
        \Log::error('PDF Export failed: ' . $exception->getMessage(), [
            'trace' => $exception->getTraceAsString(),
            'controller' => $this->controllerClass,
            'method' => $this->controllerMethod,
            'user_id' => $this->user->id ?? null,
            'file_name' => $this->fileName
        ]);
        
        Notification::send(
            $this->user,
            new FailedExportNotification(
                null,
                $this->user->id,
            )
        );
    }
}