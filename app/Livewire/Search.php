<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Broker;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Jobs\SearchBroker;
use Carbon\Carbon;
use App\Mail\NotifyUser;
use Illuminate\Support\Facades\Mail;

class Search extends Component
{
    public $step = 1;
    public $mcNumber;
    public $userEmail;
    public $userRole;
    public $brokerInfo;
    public $agreeToTerms;
    public $error;

    protected $rules = [
        'mcNumber' => 'required|numeric',
        'userEmail' => 'required|email',
        'userRole' => 'required|in:owner_op,back_office,company_driver,other',
        'agreeToTerms' => 'accepted'
    ];

    public function nextStep()
    {
        $this->validateOnly('mcNumber');
        $this->step = 2;
    }

    public function search()
    {
        $this->validate();

        $user = User::firstOrCreate(
            ['email' => $this->userEmail],
            ['email' => $this->userEmail, 'role' => $this->userRole]
        );

        $broker = Broker::firstWhere('mc', $this->mcNumber);
        
        if (!$broker->active) {
            // todo
            // add frontend to this
            // todo
            // add monthly checks to see if brokers reactivate again. this can be done through the fmcsas website
            $this->error = 'Broker is inactive.';
            return;
        }

        if (!$broker->isBroker()) {
            // todo
            // add frontend to this
            $this->error = 'This is not a broker.';
            return;
        }

        // todo
        // check if broker is inactive and return instantly or maybe send email
        if ($broker != null && $broker->searches()->latest()->first()->created_at->greaterThanOrEqualTo(Carbon::now()->subWeek())) {
            // broker cached
            Mail::to($user->email)->send(new NotifyUser($broker));

            dd('cached broker');
            // todo
            // return data after 30 seconds
            return;
        }

        SearchBroker::dispatch($this->mcNumber, $user);



        $this->brokerInfo = $this->fetchBrokerInfo($this->mcNumber);

        if (!$this->brokerInfo) {
            $this->error = 'No broker information found for the given MC number.';
        }

        $this->step = 3;
    }

    private function fetchBrokerInfo($mcNumber)
    {
        // Simulated data - replace with actual API call
        $brokers = [
            '12345' => [
                'name' => 'ABC Freight Brokers',
                'bondingCompany' => 'XYZ Bonding Co.',
                'phone' => '(555) 123-4567',
                'address' => '123 Main St, Anytown, USA 12345',
                'email' => 'info@abcfreight.com',
            ],
        ];

        return $brokers[$mcNumber] ?? null;
    }

    public function resetSearch(){
        $this->step = 1;
        $this->reset(); 
        $this->resetValidation(); 
    }

    public function render()
    {
        return view('livewire.search');
    }
}
