<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(){
     return CategoryResource::collection(Category::paginate(10));
    }
    public function show(Category $id){
        return new CategoryResource($id);
    }
    public function store(CategoryRequest $request){
        $valdited=$request->validated();
        $category=  Category::create($valdited);
        return new CategoryResource($category);
    }
    public function update(CategoryRequest $request, Category $category){

  $data=$request->validated();
  $category->update($data);
  return new CategoryResource($category);
    }
    public function deleted(Category $category){
        $category->delete();
        return response()->json([
            'message'=>'the category deleted successfuly'],200);
    }
public function toggle(Category $category){
    $category->is_active=!$category->is_active;
    $category->save();
    return new CategoryResource($category);
}
}
