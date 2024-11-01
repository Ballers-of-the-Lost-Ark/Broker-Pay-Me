@extends('components.layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold mb-10 text-center">Contact Us</h1>
        
        <div class="text-xl space-y-4 text-center">
            <p>We love to hear from you. Please email us at <a href="mailto:hello@brokerpayme.com" class="underline">hello@brokerpayme.com</a></p>
        </div>

        <a href="{{route('index')}}" class="block text-center mt-10 w-full mx-auto bg-primary-600 text-white text-lg py-3 px-4 rounded-md hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">Broker Not Paying? Try Now</a>
    </div>


@endsection