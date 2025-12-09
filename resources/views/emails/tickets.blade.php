@component('mail::message')
# Your Ticket is Confirmed 

Hello {{ $booking->user_name }},

Your seat for **{{ $booking->event->event_title }}** is confirmed.

**Ticket Number:** {{ $booking->ticket_number }}

Please find your ticket PDF attached.

Thanks,  
{{ config('app.name') }}
@endcomponent
