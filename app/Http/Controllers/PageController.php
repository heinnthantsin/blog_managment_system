<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


class PageController extends Controller
{
    public function dashboard()
    {

        $name = "Heinn Thant Sin";
        $age = 25;
        $hobbies = ['Reading', 'Traveling', 'Coding'];
        return view('dashboard',compact('name','age','hobbies'));
    }

    public function welcome()
    {
        $user = "Guest";
        return view('welcome')->with('user',$user);
    }

    public function about()
    {
        return view('about');
    }
}
