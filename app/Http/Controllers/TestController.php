<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\NotifyUser;
use App\Mail\SearchFailed;
use App\Models\Broker;

class TestController extends Controller
{
    public function test()
    {
        $broker = Broker::all()->last();
        Mail::to('nzinn43@gmail.com')->send(new NotifyUser($broker));
        // Mail::to('test@gmail.com')->send(new SearchFailed(123456, 'The company does not exist'));
        return 'Email sent';
    }
}
