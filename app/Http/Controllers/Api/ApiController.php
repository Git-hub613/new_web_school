<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleResourse;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\CompanyResource;
use App\Http\Resources\FirstarticleResource;
use App\Http\Resources\LatestarticleResource;
use App\Http\Resources\LatestarticlesResource;
use App\Models\Article;

class ApiController extends Controller
{
    public function tranding_article()
    {
        $tranding_article = Article::orderBy("views","desc")->where("status","show")->limit(5)->get();
        return ArticleResourse::collection($tranding_article);

    }
    public function first_article()
    {
        $first_article = Article::latest()->take(1)->first();

        return new FirstarticleResource($first_article);
    }
    public function latest_article()
    {
        $latest_article = Article::latest()->first();
        return new LatestarticleResource($latest_article);
    }

    public function latest_articles()
    {
        $latest_articles = Article::latest()->skip(1)->take(2)->get();

        return LatestarticlesResource::collection($latest_articles);
    }
}
