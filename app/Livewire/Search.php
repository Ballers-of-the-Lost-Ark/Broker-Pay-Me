<?php

namespace App\Livewire;

use Livewire\Component;

class Search extends Component
{
    public $step = 1;
    public $mcNumber;
    public $userEmail;
    public $userRole;
    public $brokerInfo;
    public $error;

    protected $rules = [
        'mcNumber' => 'required|numeric',
        'userEmail' => 'required|email',
        'userRole' => 'required|in:driver,company',
    ];

    public function updatedMcNumber()
    {
        $this->validateOnly('mcNumber');
    }

    public function nextStep()
    {
        $this->validateOnly('mcNumber');
        $this->step = 2;
    }

    public function search()
    {
        $this->validate();

        // Simulate API call to fetch broker information
        // In a real-world scenario, you would make an actual API call here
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
        $this->reset(['step', 'mcNumber', 'userEmail', 'userRole', 'brokerInfo', 'error']);
    }

    public function render()
    {
        return view('livewire.search');
    }
}
