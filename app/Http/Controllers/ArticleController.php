<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class ArticleController extends Controller
{
    //
    public function index()
    {
        $articles = Article::orderBy('id','desc')->paginate(5);
        return view('Article.index', compact('articles'));
    }
    public function create()
    {
        return view('article.create');
    }
}
