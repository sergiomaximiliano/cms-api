<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Repositories\Interfaces\CategoryRepositoryInterface;

class CategoryController extends Controller
{
    protected $categoryRepository;

    public function __construct(CategoryRepositoryInterface $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    public function index()
    {
        $categories = $this->categoryRepository->all();

        return response()->json($categories, 200);
    }

    public function show($id)
    {
        $category = $this->categoryRepository->find($id);

        return response()->json($category, 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive'
        ]);

        $category = $this->categoryRepository->create($validated);

        return response()->json($category, 201);
    }

    public function update(Request $request, $id)
    {
        $category = $this->categoryRepository->find($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|required|in:active,inactive'
        ]);

        $updated = $this->categoryRepository->update($category, $validated);

        return response()->json($updated, 200);
    }

    public function destroy($id)
    {
        $category = $this->categoryRepository->find($id);

        try {
            $this->categoryRepository->delete($category);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 400);
        }

        return response()->json([
            'message' => 'Categoría eliminada correctamente'
        ], 200);
    }
}
