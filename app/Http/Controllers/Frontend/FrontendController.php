<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Counsellor;
use App\Models\Course;
use Illuminate\Support\Facades\File;

class FrontendController extends Controller
{


    public function homePage()
    {
      
        return view('frontend.pages.home.home');
    }

  
   
    public function registration()
    {
        return view('frontend.pages.register');
    }

      public function login()
    {
        return view('frontend.pages.login');
    }
   
}
