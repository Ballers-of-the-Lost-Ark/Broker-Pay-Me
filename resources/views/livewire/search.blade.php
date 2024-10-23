<div class="max-w-2xl mx-auto">
    <h1 class="text-4xl font-bold mb-8 text-center">Not Paid For a Load?</h1>
    <h2 class="text-2xl text-center">You can get what you're owed by filing a claim. Each broker must legally have a $75,000 insurance policy - find the info you need fast, just enter their MC number below.</h2>
    <div class="max-w-3xl mx-auto mt-10 p-8 bg-white rounded-lg shadow-2xl  ">
        @if ($error)
            <div class="mt-6 p-4 mb-6 bg-red-100 text-red-700 rounded-md text-lg">
                {{ $error }}
                @isset($errorLink)
                    <a href="{{ $errorLink }}" class="text-blue-500 hover:underline">{{$errorLink}}</a>
                @endisset
            </div>
        @endif

        @if ($step === 1)
            <form wire:submit.prevent="nextStep" class="space-y-6">
                <div>
                    <label for="mcNumber" class="block text-lg font-medium text-gray-700">MC Number</label>
                    <input type="number" min="1" max="999999999" id="mcNumber" wire:model.defer="mcNumber"
                        value="{{ old('mcNumber') }}"
                        class="mt-2 block w-full rounded-md shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50 text-lg {{ $errors->has('mcNumber') ? 'border-red-500' : '' }}"
                        placeholder="Enter brokers MC number">
                    @error('mcNumber')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <x-button :text="'Next'" />
            </form>
        @elseif ($step === 2)
            <form wire:submit.prevent="search" class="space-y-6">
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
                    <p class="text-blue-700 text-lg">
                        Our search will take a few minutes, enter your email below and we'll send it to you as soon as
                        it's ready.
                    </p>
                </div>

                <div>
                    <label for="userEmail" class="block text-lg font-medium text-gray-700">Your Email</label>
                    <input type="email" id="userEmail" wire:model.defer="userEmail" value="{{ old('userEmail') }}"
                        class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50 text-lg {{ $errors->has('userEmail') ? 'border-red-500' : '' }}"
                        placeholder="Enter your email">
                    @error('userEmail')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="userRole" class="block text-lg font-medium text-gray-700">Your Role</label>
                    <select id="userRole" wire:model.defer="userRole" value="{{ old('userRole') }}"
                        class="z-10 mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50 text-lg {{ $errors->has('userRole') ? 'border-red-500' : '' }}">
                        <option value="">Select your role</option>
                        <option value="owner_op">Owner Op</option>
                        <option value="back_office">Back Office</option>
                        <option value="company_driver">Company Driver</option>
                        <option value="other">Other</option>
                    </select>
                    @error('userRole')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" wire:model.defer="agreeToTerms" class="form-checkbox">
                        <span class="ml-2 text-gray-700">I agree to the <a target="_blank" href="{{ route('privacy') }}"
                                class="text-blue-500 hover:underline">Privacy Policy</a> and <a target="_blank"
                                href="{{ route('tos') }}" class="text-blue-500 hover:underline">Terms of
                                Service</a></span>
                    </label>
                    @error('agreeToTerms')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div x-data="{ loading: false, text: 'Continue' }">
                    <x-button type="submit" x-bind:disabled="loading" x-bind:class="loading ? '!bg-gray-500 !hover:bg-gray-500' : '' " @submit="loading = true; text = '';">
                        <span x-show="loading" class="loader"></span>
                        <span x-show="!loading" x-text="text"></span>
                    </x-button>
                </div>
                <x-negative-button wire:click.prevent="resetSearch" :text="'Go Back'" />

            </form>
        @elseif ($step === 3)
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-6 md:p-10 mb-6">
                <div class="flex justify-center mb-6">
                    <svg class="w-24 h-24 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>

            <p class="text-lg">We are searching now. Please check your email, it will be available in a few minutes.</p>
            </div>

            <x-button wire:click="resetSearch" :text="'New Search'" />
        @endif
    </div>

    <a href="{{route('faq')}}" class="text-center block underline text-2xl mt-16">How This Works</a>
</div>
