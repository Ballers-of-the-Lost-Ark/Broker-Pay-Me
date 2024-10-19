<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Throwable;
use App\Models\Search;
use App\Models\Broker;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\NotifyUser;
use App\Mail\SearchFailed;

class SearchBroker implements ShouldQueue
{
    use Queueable;

    // todo
    // change for prod to 3
    public $tries = 1;
    public $timeout = 330;
    public $retryAfter = 60;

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
            $this->fail(new \Exception("Error code " . implode($response->status()) . " Respond: " . $response->json()));
        }

        $data = array_merge(...$response->json());
        $data['mc'] = $this->mc;
        if (isset($data['effective_date'])) {
            $data['effective_date'] = Carbon::createFromFormat('m/d/Y', $data['effective_date'])->format('Y-m-d');
        }

        if (isset($data['cancellation_date'])) {
            $data['cancellation_date'] = Carbon::createFromFormat('m/d/Y', $data['cancellation_date'])->format('Y-m-d');
        }

        if ($data['active'] != $data['broker_authority_status_is_active']) {
            Log::debug("Active mismatch: " . $data['active'] . " vs " . $data['broker_authority_status_is_active'] . " for MC: " . $this->mc);
        }

        Log::info('mc: ' . $this->mc);
        Log::info($data);

        $broker = Broker::create($data);
        Log::info($broker);

        Search::create([
            'broker_id' => $broker->id,
            'user_id' => $this->user->id,
        ]);

        Mail::to($this->user->email)->send(new NotifyUser($broker));
    }

    /**
     * Handle a job failure.
     */
    public function failed(?Throwable $exception): void
    {
        Mail::to($this->user->email)->send(new SearchFailed($this->mc));
    }
}
