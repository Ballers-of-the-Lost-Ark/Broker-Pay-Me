<!-- resources/views/brokers/show.blade.php -->
@extends('components.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-2">
    @isset($broker->cancellation_date)
        @if($broker->cancellation_date->addDays(30)->isFuture())
            <div id="cancellationTimer" class="text-center top-4 right-4 bg-red-600 text-white p-4 rounded-lg shadow-lg z-50 mb-10">
                <p class="text-lg font-bold mb-2">You have</p>
                <div id="countdown" class="text-2xl font-mono"></div>
                <p class="text-lg font-bold mt-2 mb-2">to file a claim and get paid</p>
            </div>
        @else
            <div class="text-center top-4 right-4 bg-primary-500 text-white p-4 rounded-lg shadow-lg z-50 mb-10">
                <p class="text-lg font-bold mb-2">The bond has already been canceled. You can still get paid by the shipper. <a href="" target="_blank" class="text-underline text-blue-500 underline">Click here to learn more</a></p>
            </div>
        @endif
    @endisset

    <div class="bg-white rounded-lg shadow-md p-6">
        <h1 class="text-3xl text-center font-bold mb-8">
            {{ $broker->legal_name }}
            @if(isset($broker->dba_name))
                <br>
                <strong>DBA:</strong> {{ $broker->dba_name }}
            @endif
        </h1>
        
        <div class="mb-8 p-4 bg-blue-50 border-l-4 border-blue-500 rounded">
            <h2 class="text-xl font-semibold mb-2">Get Paid By Filing Against Their Bond</h2>
            <ol class="list-decimal list-inside space-y-2">
                <li>Get your ratecon, BOL/POD, and invoice.</li>
                <li>Contact the bonding company using the phone/fax below. You will need the policy number.</li>
                <li>Follow the bonding company's instructions. This usually means emailing with the ratecon, BOL/POD, and invoice.</li>
            </ol>
        </div>

        <div class="mb-8">
            <h2 class="text-2xl font-semibold mb-4">Bond Information</h2>
            <p class="text-lg"><strong>Attention:</strong> {{ $broker->attention }}</p>
            <p class="text-lg"><strong>Bonding Company:</strong> {{ $broker->bonding_company }}</p>
            <p class="text-lg"><strong>Policy Number:</strong> {{ $broker->policy_number }}</p>
            <p class="text-lg"><strong>Phone:</strong> {{ $broker->phone }}</p>
            <p class="text-lg"><strong>Fax:</strong> {{ $broker->fax }}</p>
            <p class="text-lg"><strong>Address:</strong> {{ $broker->insurance_address }}</p>
        </div>

        <div x-data="{ open: false }" class="mb-8">
            <button @click="open = !open" class="w-full flex justify-between items-center p-4 bg-gray-100 hover:bg-gray-200 rounded">
                <span class="text-lg font-semibold">Additional Broker Information</span>
                <svg :class="{'rotate-180': open}" class="w-5 h-5 transition-transform duration-200" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
            </button>
            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform scale-y-90" x-transition:enter-end="opacity-100 transform scale-y-100" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 transform scale-y-100" x-transition:leave-end="opacity-0 transform scale-y-90" class="mt-4 p-4 bg-gray-50 rounded">
                <p><strong>DBA Name:</strong> {{ $broker->dba_name ?? 'N/A' }}</p>
                <p><strong>MC Number:</strong> {{ $broker->mc }}</p>
                <p><strong>Type:</strong> {{ ucfirst($broker->type) }}</p>
                <p><strong>Business Address:</strong> {{ $broker->business_address ?? 'N/A' }}</p>
                <p><strong>Business Tel & Fax:</strong> {{ $broker->business_tel_and_fax ?? 'N/A' }}</p>
                <p><strong>Mailing Address:</strong> {{ $broker->mail_address ?? 'N/A' }}</p>
                <p><strong>Mailing Tel & Fax:</strong> {{ $broker->mail_tel_and_fax ?? 'N/A' }}</p>
                <p><strong>Undeliverable Mail:</strong> {{ $broker->undeliverable_mail ? 'Yes' : 'No' }}</p>
                <p><strong>Broker Authority Status:</strong> {{ $broker->broker_authority_status_is_active ? 'Active' : 'Inactive' }}</p>
                <p><strong>Pending Cancellation:</strong> {{ $broker->pending_cancellation ? 'Yes' : 'No' }}</p>
                <p><strong>Policy Number:</strong> {{ $broker->policy_number ?? 'N/A' }}</p>
                <p><strong>Coverage Amount:</strong> ${{ number_format($broker->coverage_amount ?? 0) }}</p>
                <p><strong>Effective Date:</strong> {{ $broker->effective_date ? $broker->effective_date->format('m/d/Y') : 'N/A' }}</p>
                <p><strong>Cancellation Date:</strong> {{ $broker->cancellation_date ? $broker->cancellation_date->format('m/d/Y') : 'N/A' }}</p>
                <p><strong>Insurance Address:</strong> {{ $broker->insurance_address ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if(isset($broker->cancellation_date) && $broker->cancellation_date->isFuture())
<script>
    function updateCountdown() {
        const cancellationDate = new Date("{{ $broker->cancellation_date->addDays(30)->toIso8601String() }}").getTime();
        const now = new Date().getTime();
        const timeLeft = cancellationDate - now;

        const days = Math.floor(timeLeft / (1000 * 60 * 60 * 24));
        const hours = Math.floor((timeLeft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);

        document.getElementById('countdown').innerHTML = 
            `${days}d ${hours}h ${minutes}m ${seconds}s`;

        if (timeLeft < 0) {
            clearInterval(countdownTimer);
            document.getElementById('countdown').innerHTML = "EXPIRED";
        }
    }

    const countdownTimer = setInterval(updateCountdown, 1000);
    updateCountdown(); // Initial call to avoid delay
</script>
@endif
@endpush