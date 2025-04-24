<?php

namespace App\Http\Controllers\Admin;

use App\Models\SocialMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SocialMedias\StoreRequest;
use App\Http\Requests\Admin\SocialMedias\UpdateRequest;

class SocialMediaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $socialMedias = SocialMedia::all();  // SocialMedia modelinden veriyi çekiyoruz

        // Veriyi view'e gönderiyoruz
        return view('admin.socialMedias.index', compact('socialMedias'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.socialMedias.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {

        $validatedData = $request->validated();

        $socialMedia = SocialMedia::create([
            'name' => $validatedData['name'],
            'url' => $validatedData['url'],
            'icon' => $validatedData['icon'],
        ]);

        if ($socialMedia) {
            return response()->json(['success' => true, 'data' => $socialMedia]);
        } else {
            return response()->json(['error' => 'Veritabanına kayıt yapılamadı!'], 500);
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
        $socialMedia = SocialMedia::findOrFail($id);
        return view('admin.socialMedias.edit', compact('socialMedia'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, $id)
    {

        try {
            $socialMedia = SocialMedia::findOrFail($id);
            if (!$socialMedia) {
                throw new \Exception("Güncellenecek sosyal medya bulunamadı!");
            }

            $validatedData = $request->validated();

            $socialMedia->update([
              'name' => $validatedData['name'],
                'url' => $validatedData['url'],
                'icon' => $validatedData['icon'],
            ]);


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
        $socialMedia = SocialMedia::findOrFail($id);

        // Silme işlemi
        $socialMedia->delete();

        // Başarı mesajı ile yönlendirme
        return redirect()->route('admin.socialMedias.index')->with('success', 'Önerilen yemek paylaşımı başarıyla silindi.');
    }
}
