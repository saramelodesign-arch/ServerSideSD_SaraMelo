<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    //As funções ficam aqui, dentro da classe:
    public function home() {
        $tecnologias = ['Laravel', 'PHP', 'MySQL', 'Blade'];
        return view('utils.home', ['tecnologias' => $tecnologias]);
    }
}
