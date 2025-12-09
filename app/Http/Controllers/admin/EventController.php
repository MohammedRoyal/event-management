<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Models\Event;
use Symfony\Component\HttpKernel\HttpCache\Store;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $events = Event::query();

    // Filter by event name
    if ($request->event_name) {
        $events->where('event_title', 'LIKE', '%' . $request->event_name . '%');
    }

    // Filter by event date
    if ($request->event_date) {
        $events->whereDate('event_date', $request->event_date);
    }

    // Filter by event seat
    if ($request->event_seat) {
        $events->where('event_seat', '=', $request->event_seat);
    }

    // Pagination (10 per page)
    $events = $events
                ->orderBy('event_date', 'desc')
                ->paginate(1)
                ->appends($request->query()); 

    return view('admin.Event.index', compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.Event.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEventRequest $request)
    {
        $eventData = $request->validated();
        // Handle file upload
        if ($request->hasFile('event_image')) {
            $imagePath = $request->file('event_image')->store('events', 'public');
            $eventData['event_image'] = $imagePath;
        }
        $data=Event::create($eventData);
        if(!$data){
            return back()->with('error','Something went wrong!');
        }
        return redirect()->route('event.index')->with('success', 'Event created successfully.');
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
        $event = Event::findOrFail($id);
        return view('admin.Event.edit', compact('event'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreEventRequest $request, string $id)
    {
        $event = Event::findOrFail($id);
        $validatedData=$request->validated();

        // Handle file upload
        if ($request->hasFile('event_image')) {
            $imagePath = $request->file('event_image')->store('events', 'public');
            $validatedData['event_image'] = $imagePath;
        }

        $data=$event->update($validatedData);
        if(!$data){
            return back()->with('error','Something went wrong!');
        }

        return redirect()->route('event.index')->with('success', 'Event updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $event = Event::findOrFail($id);
        $data = $event->delete();
        if (!$data) {
            return back()->with('error', 'Something went wrong!');
        }
        return redirect()->route('event.index')->with('success', 'Event deleted successfully.');
    }
}
