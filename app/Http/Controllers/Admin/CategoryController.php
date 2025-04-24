<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\Categories\StoreRequest;
use App\Http\Requests\Admin\Categories\UpdateRequest;
use App\Models\Category;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Auth\Access\AuthorizationException;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $validatedData = $request->validated();

        try {

            $category = Category::create([
                'name' => $validatedData['name'],
            ]);

            if (!$category) {
                throw new \Exception("Kategori oluşturulamadı!");
            }

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, $id)
    {
        $validatedData = $request->validated();

        try {
            $category = Category::findOrFail($id);

            if (!$category) {
                throw new \Exception("Güncellenecek kategori bulunamadı!");
            }

            $category->update([
                'name' => $validatedData['name'],
            ]);

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $category = Category::findOrFail($id);

            if (!$category) {
                throw new \Exception("Silinecek kategori bulunamadı!");
            }

            $category->delete();

            return redirect()->route('admin.categories.index')->with('success', 'Menü başlığı başarıyla silindi.');

        }  catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    /**
     * Category - Product ilişkisi.
     */
    public function product()
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}
