<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;


class RegisterUserController extends Controller
{
    public function create(){
        return view('auth.register');
    }

  public function store(){
        // dd(request()->all());
            $attributes = request()->validate([
            'first_name'=>['required'],
            'last_name'=>['required'],
            'email'=>['required', 'email'],
            'password'=>['required', 
            Password::min(5)->letters()->numbers()->mixedCase(), 
            'confirmed']
        ]);

        $user = User::create($attributes);

        Auth::login($user);

        return redirect('/jobs');
        }
    }
