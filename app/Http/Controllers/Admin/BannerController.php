<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Banners\StoreRequest;
use App\Http\Requests\Admin\Banners\UpdateRequest;
use App\Models\Banner;
use Exception;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $banners = Banner::all();
        return view('admin.banners.index', compact('banners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.banners.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        try {
            $validatedData = $request->validated();

            $banner = Banner::create([
                'title' => $validatedData['title'],
                'sub_title' => $validatedData['sub_title']
            ]);

            if (!$banner) {
                throw new Exception("Banner oluşturulamadı!");
            }

            if ($request->has('logo') && count($request->logo) == 1) {
                foreach ($request->logo as $document) {
                    Helper::handleUploadedSingleFile($banner, $document, 'logo');
                }
            }

            return redirect()->route('admin.banners.index')->with('success', 'Banner başarıyla eklendi.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $banner = Banner::findOrFail($id);
        return view('admin.banners.edit', compact('banner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, $id)
    {
        try {
            $banner = Banner::findOrFail($id);

            if (!$banner) {
                throw new Exception("Güncellenecek banner bulunamadı!");
            }

            $validatedData = $request->validated();

            $banner->update([
                'title' => $validatedData['title'],
                'sub_title' => $validatedData['sub_title']
            ]);

            if ($request->has('logo') && count($request->logo) == 1) {
                foreach ($request->logo as $document) {
                    Helper::handleUploadedSingleFile($banner, $document, 'logo');
                }
            }

            return redirect()->route('admin.banners.index')->with('success', 'Banner başarıyla güncellendi.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $banner = Banner::findOrFail($id);
            $banner->delete();

            return redirect()->route('admin.banners.index')->with('success', 'Banner başarıyla silindi.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
