<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function categoryIndex(){
        $categories=Category::all();
        return view ('Admin_Panel.Category.category_list',compact('categories'));
    }

    public function categoryForm(){
        return view ('Admin_Panel.Category.category_form');
    }

    public function categoryStore(Request $request){
         
    $request->validate([
            'name'=>'required|string|max:255',
    'description' =>'nullable|string',
        'status'  => 'required|string|max:255'

        ]);

       Category::create([
             'name'=>$request->name,
      'description'=>$request->description,
            'image'=>$request->image,
            'status'=>$request->status
       
            ]);
      return redirect()->route('category.list');
    }
}
