<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Events\StoreRequest;
use App\Http\Requests\Admin\Events\UpdateRequest;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::all();
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(StoreRequest $request)
    {
        $validatedData = $request->validated();
        try {
            $event = Event::create([
                'title' => $validatedData['title'],
                'date' => $validatedData['date'],
                'start_time' => $validatedData['start_time'],
                'end_time' => $validatedData['end_time'],
            ]);

            if (!$event) {
                throw new \Exception("Etkinlik oluşturulamadı!");
            }

            if ($request->has('logo') && count($request->logo) == 1) {
                foreach ($request->logo as $document) {
                    Helper::handleUploadedSingleFile($event, $document, 'logo');
                }
            }

            return response()->json(['success' => true]);

        }catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function show(string $id)
    {
        // Eğer detay gösterme sayfası olacaksa buraya kod eklenmeli.
    }

    public function edit(string $id)
    {
        $event = Event::findOrFail($id);
        return view('admin.events.edit', compact('event'));
    }

    public function update(UpdateRequest $request, $id)
    {
        try {
            $event = Event::findOrFail($id);

            if (!$event) {
                throw new \Exception("Güncellenecek etkinlik bulunamadı!");
            }

            $validatedData = $request->validated();

            $event->update([
                'title' => $validatedData['title'],
                'date' => $validatedData['date'],
                'start_time' => $validatedData['start_time'],
                'end_time' => $validatedData['end_time'],
            ]);

            if ($request->has('logo') && count($request->logo) == 1) {
                foreach ($request->logo as $document) {
                    Helper::handleUploadedSingleFile($event, $document, 'logo');
                }
            }

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function destroy(string $id)
    {
        try {
            $event = Event::findOrFail($id);

            if (!$event) {
                throw new \Exception("Silinecek etkinlik bulunamadı!");
            }

            $event->delete();

            return redirect()->route('admin.events.index')->with('success', 'Etkinlik başarıyla silindi.');

        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
