<?php

use App\Models\Broker;
use App\Notifications\NotifyUser;
use Illuminate\Support\Facades\Notification;



test('send email', function () {
    expect(true)->toBeTrue();
});

test('send NotifyUser email with first broker found in db', function () {
    Notification::fake();

    $broker = Broker::first();
    $user = $broker->user; // Assuming Broker has a relationship with User

    $user->notify(new NotifyUser());

    Notification::assertSentTo(
        [$user], 
        NotifyUser::class
    );
});
