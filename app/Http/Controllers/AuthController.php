<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{

    function login(){
        return view('login');
    }

    function loginPost(Request $r){

        $user = DB::table('users')
        ->where('email',$r->email)
        ->where('password',md5($r->password))
        ->first();

        if($user){

            session([
                'id'=>$user->id,
                'name'=>$user->name,
                'role'=>$user->role
            ]);

            if($user->role == 'admin'){
                return redirect('/admin');
            }else{
                return redirect('/home');
            }

        }else{
            return back()->with('error','Login gagal');
        }

    }

    function register(){
        return view('register');
    }

    function registerPost(Request $r){

        DB::table('users')->insert([
            'name'=>$r->name,
            'email'=>$r->email,
            'password'=>md5($r->password),
            'role'=>'user'
        ]);

        return redirect('/login');

    }

    function logout(){
        session()->flush();
        return redirect('/');
    }

}