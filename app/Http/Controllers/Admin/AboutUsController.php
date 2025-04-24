<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AboutUs\UpdateRequest;
use App\Models\AboutUs;
use Illuminate\Http\Request;

class AboutUsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $aboutUs = AboutUs::query()->firstOrFail();
        return view('admin.aboutUs.edit', [
            'aboutUs' => $aboutUs
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(UpdateRequest $request, $aboutUs)
{
    try {
        $validatedData = $request->validated();
        $aboutUs = AboutUs::find($aboutUs);

        if (!$aboutUs) {
            throw new \Exception("AboutUs kaydı bulunamadı.");
        }

        $aboutUs->update([
            'title' => $validatedData['title'],
            'sub_title' => $validatedData['sub_title'],
            'description' => $validatedData['description'],
        ]);

        if (!empty($validatedData['logo']) && count($validatedData['logo']) == 1) {
            foreach ($validatedData['logo'] as $document) {
                Helper::handleUploadedSingleFile($aboutUs, $document, 'logo');
            }
        }
    } catch (\Exception $e) {
        return back()->withErrors(['error' => $e->getMessage()]);
    }

    return back()->with('success', 'Hakkımızda bilgileri güncellendi.');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
