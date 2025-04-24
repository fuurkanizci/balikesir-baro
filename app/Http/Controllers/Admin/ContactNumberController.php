<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ContactNumbers\UpdateRequest;
use App\Models\ContactNumber;
use Illuminate\Http\Request;

class ContactNumberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contactNumber = ContactNumber::query()->firstOrFail();
        return view('admin.contactNumbers.edit', [
            'contactNumber' => $contactNumber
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
    public function update(UpdateRequest $request, $contactNumber)
    {
        try {
            $validatedData = $request->validated();
            $contactNumber = ContactNumber::query()->where('id',$contactNumber);

            if (!$contactNumber) {
                throw new \Exception("İletişim numarası kaydı bulunamadı.");
            }

            $contactNumber->update([
                'title' => $validatedData['title'],
                'sub_title' => $validatedData['sub_title'],
                'number' => $validatedData['number'],
            ]);

        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }

        return back()->with('success', 'İletişim numarası bilgileri güncellendi.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
