<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\NotifyUser;
use App\Models\Broker;

class TestController extends Controller
{
    public function test()
    {
        $broker = Broker::first();
        Mail::to('test@gmail.com')->send(new NotifyUser($broker));
        return 'Email sent';
    }
}
