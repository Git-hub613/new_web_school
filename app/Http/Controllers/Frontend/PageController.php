<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Company;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\View;

class PageController extends Controller
{

    public function __construct()
    {
        $company = Company::first();
        $categories = Category::all();
      View::share([
         "company" => $company,
         "categories" => $categories
      ]);
    }
    public function home()

    {
        $latest_article = Article::latest()->first();
        $first_article = Article::latest()->take(1)->first();
        $latest_articles = Article::latest()->skip(1)->take(2)->get();
        $tranding_article = Article::orderBy("views","desc")->limit(5)->get();
        return view("frontend.home" ,compact("latest_article","latest_articles" ,"tranding_article","first_article"));
    }
    public function category($slug)
    {
        $category = Category::where("slug",$slug)->first();
        return view("frontend.category",compact("category"));
    }
    public function article($slug)
    {
        $article = Article::where("slug",$slug)->first();
        $data = Cookie::get("$slug");
        if(!$data){
            $article->increment("views");
            $cookie = Cookie::queue("$slug" , "true");
        };
        return view("frontend.article",compact("article"));
    }
}
