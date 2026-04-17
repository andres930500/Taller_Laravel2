<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class CategoryController extends Controller
{
    public function activeWithComputers(): JsonResponse
    {
        $categories = Category::active()
            ->with('computers')
            ->orderBy('display_order')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $categories,
            'message' => 'Active categories with computers fetched successfully.',
        ], Response::HTTP_OK);
    }

    public function index(): JsonResponse
    {
        $categories = Category::orderBy('display_order')->get();

        return response()->json([
            'success' => true,
            'data' => $categories,
            'message' => 'Categories fetched successfully.',
        ], Response::HTTP_OK);
    }

    public function store(CreateCategoryRequest $request): JsonResponse
    {
        $category = Category::create($request->validated());

        return response()->json([
            'success' => true,
            'data' => $category,
            'message' => 'Category created successfully.',
        ], Response::HTTP_CREATED);
    }

    public function show(int $id): JsonResponse
    {
        $category = Category::find($id);

        if (! $category) {
            return response()->json([
                'success' => false,
                'data' => null,
                'message' => 'Category not found.',
            ], Response::HTTP_NOT_FOUND);
        }

        return response()->json([
            'success' => true,
            'data' => $category,
            'message' => 'Category fetched successfully.',
        ], Response::HTTP_OK);
    }

    public function update(UpdateCategoryRequest $request, Category $category): JsonResponse
    {
        $category->update($request->validated());

        return response()->json([
            'success' => true,
            'data' => $category,
            'message' => 'Category updated successfully.',
        ], Response::HTTP_OK);
    }

    public function destroy(Category $category): JsonResponse
    {
        $category->delete();

        return response()->json([
            'success' => true,
            'data' => null,
            'message' => 'Category deleted successfully.',
        ], Response::HTTP_OK);
    }
}
