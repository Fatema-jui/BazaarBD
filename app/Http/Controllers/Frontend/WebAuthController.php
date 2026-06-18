<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WebAuthController extends Controller
{
    public function register(){
        return view ('Frontend.Registration.registration');
    }

    public function login(){
        return view ('Frontend.Login.login');
    }
}
