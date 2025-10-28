<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CardAllController extends Controller
{
    //
     public function index()
    {
        return view("pages.all_card");
    }

     public function Souvenirs()
    {
        return view("pages.souvenirs");
    }
}
