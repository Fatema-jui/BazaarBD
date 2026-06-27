<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class WebAuthController extends Controller
{
    public function register(){
        return view ('Frontend.Registration.registration');
    }

    public function registerStore(Request $request){
        $request->validate([
            'name'=>'required|string|max:255',
           'email'=>'required|email|unique:users',
           'phone'=>'required',
        'password'=>'required|min:6|confirmed'

        ]);
        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'password'=>bcrypt($request->password),
            'role'  =>'customer',
            'status'=>'active'

        ]);
        //Auto login
        auth()->login($user);
        return redirect()->route('website');
    }

    public function login(){
        return view ('Frontend.Login.login');
    }

    public function loginStore(Request $request){
        $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);
        if(auth()->attempt(['email'=>$request->email,'password'=>$request->password])){
            $role=auth()->user()->role;
            if($role=='admin'){
                return redirect()->route('admin.dashboard');
            }
            elseif($role=='seller'){
                return redirect()->route('seller.dashboard');
            }
            else{
                return redirect()->route('website');
            }
           
        }
       return back()->withErrors(['email'=>'Email or Password is incorrect']);  
    }

    public function logout(Request $request){
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('website');
    }
    
}
