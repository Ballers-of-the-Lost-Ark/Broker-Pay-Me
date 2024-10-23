<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Broker;

class BrokerController extends Controller
{
    public function show(Broker $broker)
    {
        if (isset($broker->error_message)) {
            return redirect()->back()->with('error', $broker->error_message);
        }

        return view('broker', compact('broker'));
    }
}
