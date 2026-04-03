<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trial;

class TrialController extends Controller
{
    public function showTrial() {
        $trials = Trial::all();
        return view('trials', [
        'trials' => $trials
        ]);
    }
}
