<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $company = Company::first();
        return view("admin.company.index",compact('company'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.company.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "name" => "required|max:35",
            "email" => "required|email",
            "phone" => "required|digits:10",
            "logo" => "nullable|required|mimes:png,jpg,avif,jpeg|max:50"
        ]);
        $company = new Company();
        $company->name = $request->name;
        $company->email = $request->email;
        $company->phone = $request->phone;
        $file = $request->logo;
        if ($file) {
    $fileName = time() . "." . $file->getClientOriginalExtension();
    $file->move("images",$fileName);
    $company->logo = "images/$fileName";
     }
     $company->save();
     toast("Company Created Successfully!","success");
     return redirect()->route("admin.company.create");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
      $company = Company::findOrFail($id);

      return view("admin.company.edit",compact("company"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
     $request->validate([
            "name" => "required|max:35",
            "email" => "required|email",
            "phone" => "required|digits:10",
            "logo" => "nullable|image|mimes:png,jpg,avif,jpeg|max:50"
        ]);
        $company = Company::findOrFail($id);
        $company->name = $request->name;
        $company->email = $request->email;
        $company->phone = $request->phone;
        $file = $request->logo;
        if ($file) {
    $fileName = time() . "." . $file->getClientOriginalExtension();
    $file->move("images",$fileName);
    $company->logo = "images/$fileName";
     }
     $company->save();
     toast("Company updated Successfully!","success");
     return redirect()->route("admin.company.create");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $company = Company::destroy($id);
        return view("admin.company.index", compact("company"));
    }
}
