<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
       function addtasksToCategory(Request $request,$id)
    {
        $cate=Category::findOrFail($id);
        $cate->tasks()->attach($request->task_id);
        return response()->json( 'successful',200);
        
    }
    
    function getCtegoryTask($id)
    {
        $tasks=Category::findOrFail($id)->tasks;
        return response()->json( $tasks,200);
    }
}
