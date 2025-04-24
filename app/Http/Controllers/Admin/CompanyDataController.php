<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CompanyDatas\StoreRequest;
use App\Http\Requests\Admin\CompanyDatas\UpdateRequest;
use App\Models\CompanyData;

class CompanyDataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $companyDatas = CompanyData::all(); // Tüm verileri al
            return view('admin.companyDatas.index', compact('companyDatas')); // 'companyDatas' doğru kullanım!
        } catch (\Exception $e) {
            return redirect()->route('admin.companyDatas.index')->with('error', 'Veriler alınırken bir hata oluştu: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.companyDatas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $validatedData = $request->validated();

        try {
            // Yeni veriyi oluştur
            $companyData = CompanyData::create([
                'content' => $validatedData['content'],
                'number' => $validatedData['number'],
            ]);

            // Logo dosyasını yükle
            if ($request->has('logo') && count($request->logo) == 1) {
                foreach ($request->logo as $document) {
                    Helper::handleUploadedSingleFile($companyData, $document, 'logo');
                }
            }

            // Başarı mesajı ile yönlendir
            return redirect()->route('admin.companyDatas.index')->with('success', 'Sayaç içeriği başarıyla eklendi.');
        } catch (\Exception $e) {
            return redirect()->route('admin.companyDatas.index')->with('error', 'Sayaç içeriği eklenirken bir hata oluştu: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $companyData = CompanyData::findOrFail($id);
            return view('admin.companyDatas.edit', compact('companyData'));
        } catch (\Exception $e) {
            return redirect()->route('admin.companyDatas.index')->with('error', 'Veri bulunamadı: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, $id)
    {
        $validatedData = $request->validated();

        try {
            // Veriyi bul
            $companyData = CompanyData::findOrFail($id);

            // Veriyi güncelle
            $companyData->update([
                'content' => $validatedData['content'],
                'number' => $validatedData['number'],
            ]);

            // Logo dosyasını yükle
            if ($request->has('logo') && count($request->logo) == 1) {
                foreach ($request->logo as $document) {
                    Helper::handleUploadedSingleFile($companyData, $document, 'logo');
                }
            }

            // Başarı mesajı ile yönlendir
            return redirect()->route('admin.companyDatas.index')->with('success', 'Sayaç içeriği başarıyla güncellendi.');
        } catch (\Exception $e) {
            return redirect()->route('admin.companyDatas.index')->with('error', 'Sayaç içeriği güncellenirken bir hata oluştu: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $companyData = CompanyData::findOrFail($id);

            // Veriyi sil
            $companyData->delete();

            // Başarı mesajı ile yönlendir
            return redirect()->route('admin.companyDatas.index')->with('success', 'Sayaç içeriği başarıyla silindi.');
        } catch (\Exception $e) {
            return redirect()->route('admin.companyDatas.index')->with('error', 'Sayaç içeriği silinirken bir hata oluştu: ' . $e->getMessage());
        }
    }
}
