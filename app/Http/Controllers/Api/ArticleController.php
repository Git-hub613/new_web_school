<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ArticleResourse;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ArticleController extends Controller
{
    public function article()
    {
        $article = Article::all();
        return ArticleResourse::collection($article);
    }

    public function article_store(Request $request)
    {

        $validator = Validator::make($request->all(), [

            "title" => "required|max:100",
            "slug" => "required|max:100",
            "content" => "required",
            "image" => "required|image|mimes:png,jpg,jpeg,avif",
            "meta_keywords" => "required|max:255",
            "meta_description" => "required|max:255"

        ]);



        if ($validator->fails()) {

            return response()->json([
                "success" => false,
                "message" => $validator->error()
            ],404);

        }

        $article = new Article();
        $article->title = $request->title;
        $article->slug = $request->slug;
        $article->meta_keywords = $request->meta_keywords;
        $article->content = $request->content;
        $article->meta_description = $request->description;
        $file = $request->image;
        if($file){
            $file_name = time().".".$file->getClientOriginalExtension();
            $file->move("image",$file_name);
            $article->image = "image/$file_name";
        }

        $article->save();
        if($article){
            return response()->json([
                "success" => true,
                "message" => "Article Created Successfully."
            ]);
        }
    }

    public function article_delete($id)
    {
        $article = Article::find($id);
        $article->delete();

        if($article){
            return response()->json([
                "success" => true,
                "message" => "Article this id: $id Deleted Successfully."
            ]);
        }
    }
}
