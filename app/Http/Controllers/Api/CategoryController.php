<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
   public function categories()
    {
        $category = Category::all();
        return CategoryResource::collection($category);
    }

    public function category_store(Request $request)
     {

        $validator = Validator::make($request->all(), [

           "title" => "required|max:100",
           "slug" => "required|max:100"

        ]);

        if ($validator->fails()) {

            return response()->json([
                "success" => false,
                "message" => $validator->error()
            ],404);

        }

        $category = new Category();
        $category->title = $request->title;
        $category->slug = $request->slug;

        $category->save();

        return response()->json([
            "success" => true,
            "message" => "Category Created Successfully."
        ]);
    }

    public function category_delete($id)
    {
        $category = Category::find($id);

        $category->delete();
     if($category){
        return response()->json([
            "success" => true,
            "message" => "category this id: $category->id deleted successfully."
        ]);
     }
    }

    public function category_update(Request $request,$id)
    {
        $category = Category::find($id);

        $category->title = $request->title;
        $category->slug = $request->slug;

        $category->save();

        if($category){
            return response()->json([
                "success" => true,
                "message" => "Category Updated Successfully."
            ]);
        }

    }
}
