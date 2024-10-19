@extends('components.layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto">
        <h1 class="text-2xl md:text-3xl font-bold mb-6 text-center text-gray-800">About {{env('APP_NAME')}}</h1>
        <p class="mb-4 text-gray-600">Broker Pay Me is a service designed to help truckers and trucking companies get the money they are owed.</p>
        <p class="mb-4 text-gray-600">Our platform provides easy access to broker details, including bonding information, contact details, and addresses, all searchable by MC number.</p>
        <p class="mb-4 text-gray-600">We strive to maintain up-to-date and accurate information to support the trucking industry in making informed decisions and fostering transparent business relationships.</p>
    </div>

    <a href="{{route('index')}}" class="block text-center mt-6 w-full bg-primary-600 text-white text-lg py-3 px-4 rounded-md hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">Try Now</a>

@endsection