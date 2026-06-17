<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function categoryIndex(){
        return view ('Admin_Panel.Category.category_list');
    }

    public function categoryForm(){
        return view ('Admin_Panel.Category.category_form');
    }
}
