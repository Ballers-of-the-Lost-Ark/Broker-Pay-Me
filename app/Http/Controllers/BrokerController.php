<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Broker;

class BrokerController extends Controller
{
    public function show(Broker $broker)
    {
        return view('broker', compact('broker'));
    }
}
