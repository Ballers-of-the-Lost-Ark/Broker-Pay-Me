<?php

use App\HelloWorld;
use function Pest\Laravel\get;
use function Pest\Laravel\post;
use function Pest\Laravel\put;
use function Pest\Laravel\delete;
use function Pest\Laravel\patch;
use function Pest\Laravel\options;
use function Pest\Laravel\head;
use function Pest\Laravel\trace;

it('should return hello world', function () {
    $response = get('/hello');

    $response->assertOk();
    $response->assertSee('Hello World');
});

it('should return the name', function () {
    $response = get('/hello/John');

    $response->assertOk();
    $response->assertSee('Hello John');
});

it('should return a 404 error', function () {
    $response = get('/goodbye');

    $response->assertNotFound();
});