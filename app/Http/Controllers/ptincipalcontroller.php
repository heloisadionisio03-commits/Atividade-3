<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ptincipalcontroller extends Controller
{
    public function bakery(){
        return view('bakery');
    }
    public function sobrenos(){
        return view('sobre-nos');
    }

    public function contato(){
        return view('contato');
    }

}
