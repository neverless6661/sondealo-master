<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Plan;
use Hash;

class LandingController extends Controller
{
    public function home() {
        $plan1 = Plan::where('id', '=', 6)->first();
        $plan2 = Plan::where('id', '=', 4)->first();
        $plan3 = Plan::where('id', '=', 5)->first();
        return view('home', ['plan1' => $plan1, 'plan2' => $plan2, 'plan3' => $plan3]);
    }

}
