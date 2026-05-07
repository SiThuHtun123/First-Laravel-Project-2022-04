<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryApiController extends Controller
{
    //Get /api/categories
    public function index()
    {
        return Category::all();
    }

    //Post /api/categories
    public function store(Request $request)
    {
        $validator = validator(request()->all(), [
            "name" => "required"
        ]);

        if($validator->fails()) {
            return response($validator->errors(), 400);
        }

        $category = new Category;
        $category->name = request()->name;
        $category->save();

        return $category;
    }

    //Get /api/categories/id
    public function show($id)
    {
        return Category::find($id);
    }

    //Put /api/categories/id
    public function update(Request $request, $id)
    {
        $validator = validator(request()->all(), [
            "name" => "required"
        ]);

        if($validator->fails()) {
            return response($validator->errors(), 400);
        }

        $category = Category::find($id);
        $category->name = request()->name;
        $category->save();

        return $category;
    }

    //Delete /api/categories/id
    public function destroy($id)
    {
        $category = Category::find($id);
        $category->delete();

        return $category;
    }
}
