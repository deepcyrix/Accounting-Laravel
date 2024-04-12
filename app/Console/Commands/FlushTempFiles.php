<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Console\Command\Command as SymfonyCommand;
use Illuminate\Contracts\Console\PromptsForMissingInput;
use Illuminate\Support\Facades\Validator;

class FlushTempFiles extends Command implements PromptsForMissingInput
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'maxima:flush-temporary-files {days : Number of days in past}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Deletes all the local files in storage that has temporary files';

    private string $disk;
    private string $diskName;
    private int $counter = 0;


    public function __construct()
    {
        parent::__construct();

        $this->disk = config('filesystems.disks.local_public.root');
        $this->diskName = 'local_public';

    }
    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->validateArguments();
        $days = $this->argument('days') != null ? $this->argument('days') : 15;
        $disk = Storage::disk($this->diskName);
        $allDirectories = $disk->allDirectories();
        
        $directoriesWithTemp = [];
        foreach ($allDirectories as $directory) {
            if ($disk->exists($directory . '/temp')) {
                $directoriesWithTemp[] = $directory . '/temp';
            }
        }
        foreach($directoriesWithTemp as $tempFolder) {
            $files = $disk->files($tempFolder);
            foreach ($files as $file) {
                if ($this->isDaysAgo(Carbon::createFromTimestamp($disk->lastModified($file)), $days)) {
                    $this->info("Deleted: {$file}");
                    $disk->delete($file);
                    $this->counter++;
                }
            }
        }
        $this->info("Temporary Files Flush Completed");
        $this->info("Deleted {$this->counter} files.");
        return Command::SUCCESS;
    }

    public function isDaysAgo(Carbon $dateTime, int $days): bool
    {
        $daysAgo = Carbon::now()->subDays($days)->startOfDay()->copy();
        
        return $daysAgo->gte($dateTime->startOfDay());
    }

    protected function validateArguments(): ?array
    {
        $validator = Validator::make($this->arguments(), [
            'days' => ['required', 'integer'],
        ]);

        if ($validator->fails()) {
            $this->error('Whoops! The given attributes are invalid.');

            collect($validator->errors()->all())
                ->each(fn ($error) => $this->line($error));
            exit;
        }

        return $validator->validated();
    }

    /**
     * Prompt for missing input arguments using the returned questions.
     *
     * @return array<string, string>
     */
    protected function promptForMissingArgumentsUsing(): array
    {
        return [
            'days' => 'Please provide the number of days from today for deletion.',
        ];
    }


}
