<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class HomeController extends Controller
{
        //This Method Will Show Our Home Page
        public function index(){
            return view('front.home');   
        }
        
          //This Method Will Show Our Contact Page
          public function Contact(){
            return view('front.contact');   
        }
}
