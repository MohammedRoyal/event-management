@component('mail::message')
# New Ticket Booked

A new ticket has been booked by a customer.

**Event:** {{ $booking->event->event_title }}  
**Ticket Number:** {{ $booking->ticket_number }}  
**Customer Name:** {{ $booking->user_name }}  
**Customer Email:** {{ $booking->user_email }}  

Thanks,<br>
{{ config('app.name') }}
@endcomponent
