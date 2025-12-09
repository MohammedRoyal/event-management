<?php

namespace App\Imports;

use App\Models\Event;
use App\Models\EventBooking;
use App\Services\MailService;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class EventBookingImport implements ToModel, WithHeadingRow,SkipsOnFailure,WithValidation
{
    use SkipsFailures;
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $event = Event::find($row['event_id']);

        if (!$event) {
            return null;
        }

        
        $bookedSeats = EventBooking::where('event_id', $event->id)->count();
        $remaining = $event->event_seat - $bookedSeats;

        if ($remaining <= 0) {
            
            $this->failures()->push((object)[
                'row' => $row,
                'attribute' => 'event_id',
                'errors' => ["Event ID {$event->id} is full. No seats left"],
                'values' => $row,
            ]);
            return null;
        }
         $booking = new EventBooking([
            'ticket_number' => $row['ticket_number'],
            'event_id'     => $row['event_id'],
            'user_name'    => $row['user_name'],
            'user_email'   => $row['user_email'],
            'status'       => $row['status'],
        ]);
        $booking->save();
        if($booking->status == 1) {
            $ticketEmailService = app(MailService::class);
            $ticketEmailService->sendTicketEmail($booking);
        }

        return $booking;
    }
    public function rules(): array
    {
        return [
            'ticket_number' => 'required|unique:event_bookings,ticket_number',
            'event_id' => 'required|exists:events,id',
            'user_name' => 'required|string|max:255',
            'user_email' => 'required|email|max:255',
            'status' => 'required|in:0,1,2',
        ];
    }
}
