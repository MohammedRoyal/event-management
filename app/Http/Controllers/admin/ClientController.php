<?php

namespace App\Http\Controllers\admin;

use App\Models\EventBooking;
use Illuminate\Http\Request;
use App\Services\MailService;
use App\Imports\EventBookingImport;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;

class ClientController extends Controller
{
    public function __construct(public MailService $mailService)
    {

    }   
    public function index(Request $request)
    {
        $eventbooking = EventBooking::query();

    // Filter by event name
    if ($request->event_name) {
         $eventbooking->whereHas('event', function ($q) use ($request) {
                $q->where('event_title', 'LIKE', '%' . $request->event_name . '%');
            });
       
    }

    // Filter by event date
    if ($request->event_date) {
        $eventbooking->whereHas('event', function ($q) use ($request) {
                $q->whereDate('event_date', $request->event_date);
            });
    }

    // Filter by event seat
    if ($request->event_status && $request->event_status != 'all') {
        $eventbooking->where('status',$request->event_status);
    }

    $eventbookings = $eventbooking->with('event')
                ->paginate(4)
                ->appends($request->query()); 

    return view('admin.client.index', compact('eventbookings'));
    }
    public function create()
    {
        return view('admin.client.create');
    }   

    public function store(Request $request)
    {
         $request->validate([
        'client_upload'=>'required|mimes:csv,txt',
       ]);
       $import=new EventBookingImport;
       Excel::import($import, $request->file('client_upload'));
       $failures = $import->failures();
       if ($failures->isNotEmpty()) 
        {
        $errors = [];
        foreach ($failures as $failure) {
            $errors[] = $failure;
        }
        return back()->withErrors($errors);
       }

        return redirect()->route('client.index')->with('success', 'Client created successfully.');
    }
    
    public function updateStatus($id)
    {
        $eventBooking = EventBooking::findOrFail($id);
        $eventBooking->status = $eventBooking->status == 1 ? 0 : 1;
        $eventBooking->save();
        if($eventBooking->status == 1) {
            $this->mailService->sendTicketEmail($eventBooking);
        }

        return redirect()->route('client.index')->with('success', 'Client status updated successfully.');
    }

}
