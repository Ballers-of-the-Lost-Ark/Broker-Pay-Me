<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Throwable;
use App\Models\User;
use App\Models\Broker;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SearchBroker implements ShouldQueue
{
    use Queueable;

    // todo
    // change for prod to 3
    public $tries = 1;
    public $timeout = 320;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public int $mc,
        public User $user
    )
    {
        
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $actorId = env('APIFY_ACTOR_ID');
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('APIFY_KEY'),
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->timeout(300)->post("https://api.apify.com/v2/acts/{$actorId}/run-sync-get-dataset-items?timeout=300&format=json", [
            'mc' => $this->mc
        ]);

        if (!$response->successful()) {
            Log::info($response->status());
            Log::info($response->json());
            $this->fail(new \Exception("Error code " . $response->status() . " Respond: " . $response->json()));
        }

        $data = array_merge(...$response->json());
        $data['mc'] = $this->mc;

        $formattedData = array_map(function($d){
            if ($d['effective_date']) {
                return Carbon::createFromFormat('m/d/Y', $value)->format('Y-m-d');
            }
        }, $data);

        Log::info($data);
        Broker::create($data);
        // create search
    }

    /**
     * Handle a job failure.
     */
    public function failed(?Throwable $exception): void
    {
        // Send user notification of failure, etc...
    }
}
