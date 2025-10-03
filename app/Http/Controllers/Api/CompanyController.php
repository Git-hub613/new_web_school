<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CompanyResource;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CompanyController extends Controller
{
    public function company ()
    {
        $company = Company::first();
        if($company){
            return new CompanyResource($company);
        } else{
            return response()->json([
                "success" => false,
                "message" => "Company not found."
            ],404);
        }
    }

    public function delete($id)
    {
        $company = Company::find($id);
        $company->delete();

        if($company){
            return response()->json([
                "success" => true,
                "message" => "Company Deleted Successfully"
            ]);
        } else{
            return response()->json([
                "success" => false,
                "message" => "Page not found"
            ],422);
        }


    }

    public function store(Request  $request)
    {

        $validator = Validator::make($request->all(), [

            "name" => "required|max:100",
            "phone" => "required|max_digits:10",
            "email" => "required|email",
            "logo" => "required|image|mimes:png,jpg,jpeg,avif"

        ]);



        if ($validator->fails()) {

            return response()->json([
                "success" => false,
                "message" => $validator->error()
            ],404);

        }

        $company = new Company();
        $company->name = $request->name;
        $company->phone = $request->phone;
        $company->email = $request->email;
        $file = $request->logo;
        if($file){
            $file_name = time().".".$file->getClientOriginalExtension();
            $file->move("image",$file_name);
            $company->logo = "image/$file_name";
        }

        $company->save();

        return response()->json([
            "success" => true,
            "message" => "Company Created Successfully."
        ]);
    }

    public function update(Request $request,$id)
    {

        $company = Company::findOrFail($id);
        $company->name = $request->name;
        $company->phone = $request->phone;
        $company->email = $request->email;
        $file = $request->logo;
        if($file){
            $file_name = time().".".$file->getClientOriginalExtension();
            $file->move("image",$file_name);
            $company->logo = "image/$file_name";
        }
        $company->save();
        return response()->json([
            "success" => true,
            "message" => "Company Updated Successfully."

        ]);
    }


}
