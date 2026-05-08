<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Validator;
class CategoryController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:categories,name',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                "ok" => false,
                "message" => "Request didn't pass the validation",
                'errors' => $validator->errors()
            ], 400);
        }

        $validated = $validator->validated();
        $category = Category::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
        ]);

        return response()->json([
            "ok" => true,
            "message" => 'Category created successfully',
            'category' => $category
        ], 201);
    }

    public function index(){
        $categories = Category::whereNull('deleted_at')->get();
        return response()->json([
            'ok' => true,
            'message' => 'Categories retrieved successfully',
            'data' => $categories
        ], 200);
    }

    public function show($id){
        $category = Category::withTrashed()->find($id);
        if (!$category) {
            return response()->json([
                'ok' => false,
                'message' => 'Category not found'
            ], 404);
        }
        return response()->json([
            'ok' => true,
            'message' => 'Category retrieved successfully',
            'data' => $category
        ], 200);
    }

    public function update(Request $request, Category $category)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
            'status' => 'sometimes|in:active,inactive'
        ]);

        if ($validator->fails()) {
            return response()->json([
                "ok" => false,
                "message" => "Request didn't pass the validation",
                'errors' => $validator->errors()
            ], 400);
        }

        $validated = $validator->validated();
        $category->update($validated);

        return response()->json([
            "ok" => true,
            "message" => "Category updated successfully",
            "data" => $category
        ], 200);
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return response()->json([
            "ok" => true,
            "message" => "Category deleted successfully"
        ], 200);
    }
}
