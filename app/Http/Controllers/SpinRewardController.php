<?php

namespace App\Http\Controllers;

use App\Models\SpinReward;
use Illuminate\Http\Request;

class SpinRewardController extends Controller
{
        public function store(Request $request){

         $spin = SpinReward::create([
             'reward_value' => $request->label,
             'reward_type' => 'gift'
         ]);
         return $spin;
    }
}
