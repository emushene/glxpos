<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProvisionStatusController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $tenant = $user->tenant;

        return view('status', ['tenant' => $tenant]);
    }
}
