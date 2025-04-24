<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Models\TodaysSpecial;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TodaysSpecials\StoreRequest;
use App\Http\Requests\Admin\TodaysSpecials\UpdateRequest;
use Illuminate\Http\Request;

class TodaysSpecialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $todaysSpecials = TodaysSpecial::all();
        return view('admin.todaysSpecials.index', compact('todaysSpecials'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.todaysSpecials.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $validatedData = $request->validated();
        try {
            $todaysSpecial = TodaysSpecial::create([
                'food_name' => $validatedData['food_name'],
                'price' => $validatedData['price'],
            ]);

            if (!$todaysSpecial) {
                throw new \Exception("Etkinlik oluşturulamadı!");
            }

            if ($request->has('logo') && count($request->logo) == 1) {
                foreach ($request->logo as $document) {
                    Helper::handleUploadedSingleFile($todaysSpecial, $document, 'logo');
                }
            }

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Görüntüleme işlemi burada yapılabilir
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $todaysSpecial = TodaysSpecial::findOrFail($id);
        return view('admin.todaysSpecials.edit', compact('todaysSpecial'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, $id)
    {
        try {
            $todaysSpecial = TodaysSpecial::findOrFail($id);

            if (!$todaysSpecial) {
                throw new \Exception("Güncellenecek önerilen yemek bulunamadı!");
            }

            $validatedData = $request->validated();

            $todaysSpecial->update([
                'food_name' => $validatedData['food_name'],
                'price' => $validatedData['price'],
            ]);

            if ($request->has('logo') && count($request->logo) == 1) {
                foreach ($request->logo as $document) {
                    Helper::handleUploadedSingleFile($todaysSpecial, $document, 'logo');
                }
            }

            return response()->json(['success' => true]);

        }catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $todaysSpecial = TodaysSpecial::findOrFail($id);

        // Silme işlemi
        $todaysSpecial->delete();

        // Başarı mesajı ile yönlendirme
        return redirect()->route('admin.todaysSpecials.index')->with('success', 'Önerilen yemek paylaşımı başarıyla silindi.');
    }
}
