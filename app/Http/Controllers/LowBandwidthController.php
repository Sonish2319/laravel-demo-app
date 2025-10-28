<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LowBandwidthController extends Controller
{
    public function toggle(Request $request)
    {
        $isLowBandwidth = session('low_bandwidth', false);

        session(['low_bandwidth' => !$isLowBandwidth]);

        return redirect()->back();
    }
}
