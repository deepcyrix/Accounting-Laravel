<?php

namespace App\Console\Commands;

use App\Models\EmailStatistic;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendMonthlyEmailStatistics extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'maxima:email-statistics';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Log email statistics monthly for failed and successfull emails.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $month = date('m');
        $year = date('Y');

        $logs = Log::where('channel', 'mail')
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->get();

        $successful_emails = $logs->where('level', 'info')->count();
        $failed_emails = $logs->where('level', 'error')->count();

        EmailStatistic::create([
            'month' => $month,
            'year' => $year,
            'total_emails' => $logs->count(),
            'successful_emails' => $successful_emails,
            'failed_emails' => $failed_emails,
        ]);

        foreach ($logs as $log) {
            Log::channel('mail')->info($log->message);
            $data = json_decode($log->context['data'], true);
            $sender = $data['from']['address'];
            $recipient = $data['to'][0]['address'];
            $subject = $data['subject'];
            $timestamp = $log->created_at;

            // Write the information to the mail.log file
            Log::channel('mail')->info("Sender: {$sender}");
            Log::channel('mail')->info("Recipient: {$recipient}");
            Log::channel('mail')->info("Subject: {$subject}");
            Log::channel('mail')->info("Timestamp: {$timestamp}");
        }
    }
}
