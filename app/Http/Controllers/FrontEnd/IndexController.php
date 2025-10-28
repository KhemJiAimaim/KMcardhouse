<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    //
    public function index()
    {
        return view("pages.welcome");
    }

     public function CardOnline()
    {
        return view("pages.card_online");
    }
    public function OrderPrint()
    {
        return view("pages.orderPrint");
    }
   public function AboutUs()
    {
        return view("pages.aboutUs");
    } 
}
