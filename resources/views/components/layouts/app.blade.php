<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Broker Pay Me</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    @livewireStyles
    @vite('resources/css/app.css')
</head>
<body class="bg-white px-6 pt-2 ">
    <div id="app" class="h-screen flex items-center justify-center flex-col">
        {{-- style="margin-top: 20%;" --}}
        <h1 class="text-4xl font-bold mt-9 mb-8 text-center" >Broker Pay Me</h1>
        <h2 class="text-2xl text-center">Broker didn't pay you? They legally have to, enter their MC number to get their bond info. </h2>
        {{ $slot }}
    </div>

    @livewireScripts
    @vite('resources/js/app.js')
</body>
</html>