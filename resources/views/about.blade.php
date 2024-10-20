@extends('components.layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold mb-10 text-center">About {{env('APP_NAME')}}</h1>
        
        <div class="text-xl space-y-4">
            <p>Broker Pay Me was created by a manager of a small trucking company who was frustrated by unpaid loads and the hassle of tracking down broker bond information. After dealing with this firsthand, we built this tool to help others in the trucking industry get the information they need to file a claim.</p>
            <p>We pull the broker's bond data from the FMCSA so you can quickly find what you need without navigating multiple sites. But we don’t stop there—we also aim to educate truckers and companies on their options for getting paid when brokers don’t follow through.</p>
            <h2 class="font-bold">Why we built Broker Pay Me:</h2>
            <ul class="list-disc list-inside space-y-2">
                <li>We understand the challenge of unpaid loads.</li>
                <li>We wanted a simple way to get bond information fast.</li>
                <li>We believe in helping truckers learn about all the options they have to recover payments.</li>
            </ul>
            <p>Broker Pay Me is a straightforward tool, created by people who know what it’s like to be in your position. We're here to make the process easier and help you understand your rights when it comes to getting paid.</p>
        </div>

        <a href="{{route('index')}}" class="block text-center mt-10 w-full mx-auto bg-primary-600 text-white text-lg py-3 px-4 rounded-md hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">Try Now</a>
    </div>


@endsection