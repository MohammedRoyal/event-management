<?php
namespace App\Services;

use App\Models\User;
use App\Enums\UserRole;
use App\Mail\TicketMail;
use App\Models\EventBooking;
use App\Mail\AdminTicketMail;
use Illuminate\Support\Facades\Mail;

class MailService
{
    public function sendTicketEmail(EventBooking $booking)
    {
        $admin=User::where('user_type',UserRole::getValue(UserRole::Admin))->first();
        Mail::to($booking->user_email)->send(new TicketMail($booking));
        Mail::to($admin->email)->send(new AdminTicketMail($booking));
    }
}