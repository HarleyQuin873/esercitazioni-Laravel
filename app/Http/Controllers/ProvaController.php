<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProvaController extends Controller
{
    //
    public function provaFunction() {
        $calcolo=5+5;
        return $calcolo;//view('welcome');
        // return view('welcome');                   // "ciao sono prova"
    }

    public function provaData(Request $request) {
        // $calcolo=5+5;
        // return $calcolo;//view('welcome');
        // return view('welcome');                   // "ciao sono prova"
        return "Dati ricevuti: " . $request->input('data');
    }
}
