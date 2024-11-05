<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Broker;
use App\Models\Search as SearchModel;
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
    public $errorLink;

    protected $rules = [
        'mcNumber' => 'required|numeric',
        'userEmail' => 'required|email',
        'userRole' => 'required|in:owner_op,back_office,company_driver,other',
        'agreeToTerms' => 'accepted'
    ];

    public function nextStep()
    {
        $this->validateOnly('mcNumber');
        $broker = Broker::firstWhere('mc', $this->mcNumber);

        $this->error = null;
        $this->errorLink = null;

        // broker does not exist
        if (!isset($broker)) {
            $this->step = 2;
            return;
        }

        // not found
        if (isset($broker->error_message)) {
            $this->error = $broker->error_message;
            return;
        }

        // not a broker
        if (!$broker->isBroker()) {
            $this->error = "MC: {$this->mcNumber} is not a broker.";
            return;
        }
        
        // broker is not active
        if (!$broker->active) {
            // todo
            // add a record of this search
            // todo
            // add monthly checks to see if brokers reactivate again. this can be done through the fmcsas website
            $this->error = "The broker is out of business. Click to see the most recent info.";
            $this->errorLink = route('broker.show', $broker->slug);
            return;
        }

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
        
        // broker cached
        // todo
        // add a way to recehck the broker if over a week. make sure to update the broker and not create a new one
        // if (isset($broker) && $broker->searches()->latest()->first()->created_at->greaterThanOrEqualTo(Carbon::now()->subWeek())) {
        if(isset($broker)){
            SearchModel::create([
                'broker_id' => $broker->id,
                'user_id' => $user->id,
            ]);

            Mail::to($user->email)->send(new NotifyUser($broker));
            $this->step = 3;
            return;
        }

        SearchBroker::dispatch($this->mcNumber, $user);
        $this->step = 3;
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
