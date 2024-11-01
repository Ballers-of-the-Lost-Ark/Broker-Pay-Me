@extends('components.layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    @isset($broker->cancellation_date)
        @if($broker->cancellation_date->addDays(30)->isFuture())
            <div id="cancellationTimer" class="text-center top-4 right-4 bg-red-600 text-white p-4 rounded-lg shadow-lg z-50 mb-10">
                <p class="text-lg mb-2">You have</p>
                <div id="countdown" class="text-2xl font-bold"></div>
                <p class="text-lg mt-2 mb-2">to file a claim and get paid</p>
                <a href="{{ route('faq') }}#is-it-too-late" class="underline text">Why am I seeing this?</a>
            </div>
        @else
            <div class="text-center top-4 right-4 bg-primary-500 text-white p-4 rounded-lg shadow-lg z-50 mb-10">
                <p class="text-lg font-bold mb-2">{{!$broker->active ? 'This broker is out of business. ' : ''}} The bond has already been canceled. You can still get paid by the shipper. <a href="" target="_blank" class=" underline">Click here to learn more</a></p>
                <a href="{{ route('faq') }}#broker-out-of-business" class="underline text">Why am I seeing this?</a>
            </div>
        @endif
    @endisset

    <div class="bg-white rounded-lg shadow-md p-4">
        <div class="mb-8 p-4 bg-blue-50 border-l-4 border-blue-500 rounded">
            <h2 class="font-bold mb-2 text-2xl">Steps For Getting Paid</h2>
            <ol class="list-decimal text-lg list-inside space-y-2">
                <li>Get your ratecon, BOL, and invoice.</li>
                <li>Contact the bonding company using the phone/fax below. You will need the policy number.</li>
                <li>Follow the bonding company's instructions. This usually means emailing them with the ratecon, BOL, and invoice.</li>
            </ol>
            <a href="{{ route('faq') }}/#how-to-use" class="underline mt-2 block text-lg">Have questions? Click here</a>
        </div>

        <h1 class="text-3xl text-center uppercase font-bold mb-6">
            {{ $broker->legal_name }}
        </h1>

        @if(isset($broker->dba_name))
            <h2 class="text-center text-2xl font-bold capitalize mb-8">
                Doing Business As: <br> {{$broker->dba_name}}
            </h2>
        @endif

        <div class="mb-8">
            <h2 class="text-2xl font-bold mb-4">Bond Information</h2>
            @if(isset($broker->attention))
                <p class="text-lg mb-3 capitalize"><span class="font-semibold">Attention:</span> {{ $broker->attention }}</p>
            @endif
            <p class="text-lg mb-3 capitalize"><span class="font-semibold">Bonding Company:</span> {{ $broker->bonding_company ?? 'NA' }}</p>
            <p class="text-lg mb-3 capitalize"><span class="font-semibold">Policy Number:</span> {{ $broker->policy_number ?? 'NA' }}</p>
            <p class="text-lg mb-3 capitalize"><span class="font-semibold">Phone:</span> {{ $broker->phone ?? 'NA' }}</p>
            <p class="text-lg mb-3 capitalize"><span class="font-semibold">Fax:</span> {{ $broker->fax ?? 'NA' }}</p>
            <p class="text-lg mb-3 uppercase"><span class="font-semibold">Address:</span> {{ $broker->insurance_address ?? 'NA' }}</p>
            @isset($broker->cancellation_date)
                <p class="text-lg mb-3 capitalize"><span class="font-semibold">Cancellation Date:</span> {{ $broker->cancellation_date->format('m/d/Y') ?? 'NA' }}</p>
            @endisset
        </div>

        <div x-data="{ open: false }" class="mb-8">
            <button @click="open = !open" class="w-full flex justify-between items-center p-4 bg-gray-100 hover:bg-gray-200 rounded">
                <span class="text-lg font-semibold">Additional Broker Information</span>
                <svg :class="{'rotate-180': open}" class="w-5 h-5 transition-transform duration-200" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
            </button>
            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform scale-y-90" x-transition:enter-end="opacity-100 transform scale-y-100" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 transform scale-y-100" x-transition:leave-end="opacity-0 transform scale-y-90" class="mt-4 p-4rounded">
                @isset($broker->dba_name)
                    <p class="text-lg mb-3 capitalize"><strong>DBA Name:</strong> {{ $broker->dba_name ?? 'N/A' }}</p>
                @endisset
                <p class="text-lg mb-3 capitalize"><strong>MC Number:</strong> {{ $broker->mc }}</p>
                <p class="text-lg mb-3 capitalize"><strong>Type:</strong> {{ ucfirst($broker->type) }}</p>
                <p class="text-lg mb-3 uppercase"><strong>Business Address:</strong> {{ $broker->business_address ?? 'N/A' }}</p>
                <p class="text-lg mb-3 capitalize"><strong>Business Tel & Fax:</strong> {{ $broker->business_tel_and_fax ?? 'N/A' }}</p>
                <p class="text-lg mb-3 uppercase"><strong>Mailing Address:</strong> {{ $broker->mail_address ?? 'N/A' }}</p>
                <p class="text-lg mb-3 capitalize"><strong>Mailing Tel & Fax:</strong> {{ $broker->mail_tel_and_fax ?? 'N/A' }}</p>
                <p class="text-lg mb-3 capitalize"><strong>Undeliverable Mail:</strong> {{ $broker->undeliverable_mail ? 'Yes' : 'No' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if(isset($broker->cancellation_date) && $broker->cancellation_date->addDays(30)->isFuture())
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