<div>
    {{-- style="margin-top: 20%;" --}}
<h1 class="text-4xl font-bold mt-9 mb-8 text-center" >Broker Pay Me</h1>
<h2 class="text-2xl text-center">Broker didn't pay you? They legally have to, enter their MC number to get their bond info. </h2>

<div class="max-w-3xl mx-auto mt-10 p-8 bg-white rounded-lg shadow-xl border border-gray-100 ">
    @if ($step === 1)
        <form wire:submit.prevent="nextStep" class="space-y-6">
            <div>
                <label for="mcNumber" class="block text-lg font-medium text-gray-700">MC Number</label>
                <input type="text" id="mcNumber" wire:model.defer="mcNumber" class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50 text-lg" placeholder="Enter MC Number">
                @error('mcNumber') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <x-button :text="'Next'"/>
        </form>
    @elseif ($step === 2)
        <form wire:submit.prevent="search" class="space-y-6">
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
                <p class="text-blue-700 text-lg">
                    Our search will take a couple minutes, add your email below and we'll send it to you as soon as it's ready.
                </p>
            </div>

            <div>
                <label for="userEmail" class="block text-lg font-medium text-gray-700">Your Email</label>
                <input type="email" id="userEmail" wire:model.defer="userEmail" class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50 text-lg" placeholder="Enter your email">
                @error('userEmail') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="userRole" class="block text-lg font-medium text-gray-700">Your Role</label>
                <select id="userRole" wire:model.defer="userRole" class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50 text-lg">
                    <option value="">Select your role</option>
                    <option value="driver">Truck Driver</option>
                    <option value="company">Trucking Company</option>
                </select>
                @error('userRole') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <x-button type="submit" :text="'Search'"/>
        </form>
    @elseif ($step === 3)
        @if ($brokerInfo)
            <div class="mt-8 p-6 bg-gray-100 rounded-md space-y-4">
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

        <x-button wire:click="resetSearch" :text="'New Search'"/>
    @endif
</div>
</div>