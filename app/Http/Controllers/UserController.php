<?php

namespace App\Http\Controllers;

use App\Models\User;
use Directory;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    //
    protected function showLogin(){
        return view('auth.login');
    }
    protected function login(Request $request){
        $email = $request->email;
        $password = $request->password;
        if(Auth::attempt(['email'=>$email,'password'=>$password])){
            if(Auth::user()->role==0){
                return redirect('/');
            }else{
                return redirect('/dashboard');
            }
        }else{
            return redirect('/login');
        }
    }
    protected function showRegister(){
        return view('auth.register');
    }
    protected function register(Request $request){
        try{
            $input = $request->validate([
                'name' => 'required',
                'email' => 'required|email',
                'password'=>'required|min:4'
            ]);
            $input['password'] = Hash::make($request->password);
            $register=User::create($input);
            if($register){
                return redirect('/login');
            }
        }catch(Exception $e){
            return back()->withErrors(['error' => 'Registration failed.']);
        }
    }
    protected function renderDashboard(){
        if(Auth::user()->role==0){
            return redirect('/');
        }
        return view('admin.index');
    }
}
