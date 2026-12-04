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
          $categories = json_decode(
            File::get(resource_path('data/categories.json')),
            true
        );

      $courses = collect(json_decode(
    File::get(resource_path('data/courses.json')),
    true
))->where('demand', 'High')->values()->all();

        // return $courses;

        return view('frontend.pages.home.home', compact('categories', 'courses'));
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
