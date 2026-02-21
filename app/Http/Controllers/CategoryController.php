<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    // Create a new Category
    public function createCategory(Request $request){
        $validated = $request->validate([
            'name'=>'required|string|unique:Categorys,name',
            'description'=>'nullable|string|max:1000',
        ]);
        
        try {
            $Category = Category::create($validated);
            return response()->json([
                'success' => true,
                'Category' => $Category
            ]);
        } catch(\Exception $exception){
            return response()->json([
                'error'=>'Failed to save Category',
                'message'=> $exception->getMessage()
            ]);
        }
    }

    // Get all Categorys
    public function readAllCategorys(){
        try{
            $Categorys = Category::all();
            return response()->json($Categorys);
        } catch(\Exception $exception){
            return response()->json([
                'error'=> 'Failed to fetch Categorys',
                'message'=> $exception->getMessage()
            ]);
        }
    }

    // Get a single Category
    public function readCategory($id){
        try {
            $Category = Category::findOrFail($id);
            return response()->json($Category);
        } catch(\Exception $exception){
            return response()->json([
                'error'=> 'Failed to fetch the Category with ID: '.$id,
                'message'=> $exception->getMessage()
            ]);
        }
    }

    // Update a Category
    public function updateCategory(Request $request, $id){
        try{
            $validated = $request->validate([
                'name'=>'required|string|unique:Categorys,name,'.$id,
                'description'=>'nullable|string|max:1000',
            ]);

            $existingCategory = Category::findOrFail($id);
            $existingCategory->update($validated);

            return response()->json([
                'success' => true,
                'Category' => $existingCategory
            ]);
        } catch(\Exception $exception){
            return response()->json([
                'error'=> 'Failed to update the Category with ID: '.$id,
                'message'=> $exception->getMessage()
            ]);
        }
    }

    // Delete a Category
    public function deleteCategory($id){
        try{
            $Category = Category::findOrFail($id);
            $Category->delete();
            return response()->json([
                'success' => true,
                'message' => 'Category deleted successfully'
            ]);
        } catch(\Exception $exception){
            return response()->json([
                'error'=> 'Failed to delete the Category',
                'message'=> $exception->getMessage()
            ]);
        }
    }
}
