<?php

namespace App\Http\Controllers\FrontEnd;

use App\Enums\Status;
use App\Models\Event;
use App\Models\EventBooking;
use Illuminate\Http\Request;
use App\Services\MailService;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use Symfony\Component\HttpKernel\HttpCache\Store;

class FrontController extends Controller
{
    public function __construct(public MailService $mailService)
    {

    }
    public function index()
    {
       $eventlist = Event::with(['eventBookings' => function($query) {
        $query->where('status', Status::getValue(Status::Confirmed));}])->get();
        return view('frontEnd.home', compact('eventlist'));
    }
    public function bookTicket(StoreBookingRequest $request)
    {
        // Validate the incoming request data
        $booking=$request->validated();
        $booking['ticket_number']=$this->generateCode();
        $booking['status']=Status::getValue(Status::Confirmed);
       $data=EventBooking::create($booking);
       if(!$data){
        return redirect()->back()->with('error', 'Failed to book ticket. Please try again.');
       }
       $this->mailService->sendTicketEmail($data);
        
        return redirect()->back()->with('success', 'Ticket booked successfully!');
    }
    public function generateCode()
    {
        do{
            $code = rand(1000,9999);
        }while(EventBooking::where('ticket_number',$code)->exists());
        return $code;
    }
}
