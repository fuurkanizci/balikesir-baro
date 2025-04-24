<?php
namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contacts = Contact::query()->get();
        return view('admin.contacts.index', [
            'contacts' => $contacts
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.contacts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the incoming data
        $validatedData = $request->validate([
            'name_surname' => 'required|max:25',
            'mail' => 'required|max:255|email',
            'subject' => 'required|max:255',
            'message' => 'required|max:255',
        ]);

        // Create and save the new Contact
        $contact = new Contact();
        $contact->name_surname = $request->name_surname;
        $contact->mail = $request->mail;
        $contact->subject = $request->subject;
        $contact->message = $request->message;
        $contact->save();

        // AJAX yanıtı için JSON döndür
        return response()->json([
            'status' => 'success',
            'message' => 'Mesajınız başarıyla eklendi!'
        ]);
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Find and delete the Contact
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('admin.contacts.index')->with('success', 'Mesaj başarıyla silindi.');
    }
}
