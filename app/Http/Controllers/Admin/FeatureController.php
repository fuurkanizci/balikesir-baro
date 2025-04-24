<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Features\StoreRequest;
use App\Http\Requests\Admin\Features\UpdateRequest;
use App\Models\Feature;
use Illuminate\Http\Request;

class FeatureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $features = Feature::all();
        return view('admin.features.index', compact('features'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.features.create');

    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(StoreRequest $request)
    {

        $validatedData = $request->validated();
        try {
            $features = Feature::create([
                'title' => $validatedData['title'],
                'description' => $validatedData['description'],
            ]);

            if (!$features) {
                throw new \Exception("Öne çıkan paylaşım oluşturulamadı!");
            }

            if ($request->has('logo') && count($request->logo) == 1) {
                foreach ($request->logo as $document) {
                    Helper::handleUploadedSingleFile($features, $document, 'logo');
                }
            }

            return response()->json(['success' => true]);

        }catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $feature = Feature::findOrFail($id);
        return view('admin.features.edit', compact('feature'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, $id)
    {
        try {
            $feature = Feature::findOrFail($id);

            if (!$feature) {
                throw new \Exception("Güncellenecek öne çıkan paylaşım bulunamadı!");
            }

            $validatedData = $request->validated();

            $feature->update([
                'title' => $validatedData['title'],
                'description' => $validatedData['description'],
            ]);

            if ($request->has('logo') && count($request->logo) == 1) {
                foreach ($request->logo as $document) {
                    Helper::handleUploadedSingleFile($feature, $document, 'logo');
                }
            }

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $feature = Feature::findOrFail($id);

        // Silme işlemi
        $feature->delete();

        // Başarı mesajı ile yönlendirme
        return redirect()->route('admin.features.index')->with('success', 'Öne çıkan paylaşım başarıyla silindi.');
    }
}
