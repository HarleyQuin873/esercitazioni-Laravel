<?php

namespace App\Http\Controllers;

use App\Events\UserRegistered;
use App\Mail\WelcomeEmail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;


class UserController extends Controller
{
    public function showRegistrationForm(){

        return view('register');
    }

    public function register(Request $request){

        $validateData = $request->validate([
            'name'=> 'required|string|max:255',
            'email'=> 'required|string|email|max:255|unique:users,email',
            'password'=> 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name'=>$validateData['name'],
            'email'=>$validateData['email'],
            'password'=>Hash::make($validateData['password']),
        ]);


        Mail::to($user->email)->send(new WelcomeEmail($user));
        event(new UserRegistered($user));

        Auth::login($user);

        return redirect()->route('login')->with('success', 'Registrazione avvenuta con successo! Sei stato 
        loggato automaticamente.');
        //  return redirect()->route('showRegisterForm')->with('success', 'Registrazione avvenuta con successo! Sei stato 
        // loggato automaticamente.');

    }

    public function showLoginForm(){
        return view('login');
    }

    public function login(Request $request){

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if(Auth::attempt($credentials)){
            $request->session()->regenerate();

        return redirect()->intended('/')->with('success', 'Login effettuato con successo');
        }

        return back()->withErrors([
            'email'=> 'Le credenziali fornite non sono corrette.',
        ])->onlyInput('email');
    }

    public function logout(Request $request){

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logout effettuato con successo!');
    }

    public function uploadImage(Request $request){
        $request->validate([
            'profile-image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $user= Auth::user();

        if($user->profile_image){
            Storage::delete('public/' . $user->profile_image);
        }

        $path=$request->file('profile-image')->store('profile_images', 'public');

        $user->profile_image = $path;
        $user->save();

        return redirect()->route('home')->with('success', 'Immagine caricata con successo!');
    }
}
