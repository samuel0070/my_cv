<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;


class AboutController extends Controller
{
    //
    // public function aboutMe()
    // {
    //     $articles = Article::where('menu','=','about')->first();
    //     return view('about.aboutMe',['profile'=>$articles]);
    // }
    public function create()
    {
        return view('article.create');
    }
    public function profile()
    {
        $profiles= Article::where('menu','=','about')->first();
        return view('/profile',['profile'=>$profiles]);
    }
    public function skills()
    {
        $skills= Article::where('menu','=','skill')->first();
        return view('/profile',['skills'=>$skills]);
    }
    public function resume()
    {
        $cv= Article::where('menu','=','resume')->first();
        return view('/profile',['resume'=>$cv]);
    }
    public function profiles()
    {
        $profiles= Article::where('status',1)->get();
        return view('/profile',['profile'=>$profiles]);
    }
}
