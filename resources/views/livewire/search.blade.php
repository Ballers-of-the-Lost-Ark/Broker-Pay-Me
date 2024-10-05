<div>
    {{-- style="margin-top: 20%;" --}}
    <h1 class="text-4xl font-bold mb-8 text-center">Broker Pay Me</h1>
    <h2 class="text-2xl text-center">Broker didn't pay you? They legally have to, enter their MC number to get their bond
        info. </h2>

    <div class="max-w-3xl mx-auto mt-10 p-8 bg-white rounded-lg shadow-2xl  ">
        @if ($step === 1)
            <form wire:submit.prevent="nextStep" class="space-y-6">
                <div>
                    <label for="mcNumber" class="block text-lg font-medium text-gray-700">MC Number</label>
                    <input type="number" min="1" max="999999999" id="mcNumber" wire:model.defer="mcNumber"
                        value="{{ old('mcNumber') }}"
                        class="mt-2 block w-full rounded-md shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50 text-lg {{ $errors->has('mcNumber') ? 'border-red-500' : '' }}"
                        placeholder="Enter MC Number">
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
                        Our search will take a few minutes, add your email below and we'll send it to you as soon as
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

                <x-button type="submit" :text="'Continue'" />
                <x-negative-button wire:click.prevent="resetSearch" :text="'Go Back'" />

            </form>
        @elseif ($step === 3)
            @if ($brokerInfo)
                <div class="mt-8 p-6 bg-gray-100 rounded-md space-y-4 break-words">
                    <h2 class="text-2xl font-semibold mb-4">Broker Information</h2>
                    <p class="text-lg"><strong>Name:</strong> {{ $brokerInfo['name'] }}</p>
                    <p class="text-lg"><strong>Bonding Company:</strong> {{ $brokerInfo['bondingCompany'] }}</p>
                    <p class="text-lg"><strong>Phone:</strong> {{ $brokerInfo['phone'] }}</p>
                    <p class="text-lg"><strong>Address:</strong> {{ $brokerInfo['address'] }}</p>
                    <p class="text-lg"><strong>Email:</strong> {{ $brokerInfo['email'] }}</p>
                </div>
            @endif

            @if ($error)
                <div class="mt-6 p-4 bg-red-100 text-red-700 rounded-md text-lg">
                    {{ $error }}
                </div>
            @endif

            <x-button wire:click="resetSearch" :text="'New Search'" />
            {{-- <x-negative-button wire:click="resetSearch" :text="'New Search'" class="mt-8"/> --}}
        @endif
    </div>
</div>
