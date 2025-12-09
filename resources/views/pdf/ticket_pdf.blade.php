<h2>Event Ticket</h2>

<h1><strong>Event:</strong> {{ $booking->event->event_title }}</h1>
<h2><strong>Ticket Number:</strong> {{ $booking->ticket_number }}</h2>
<p><strong>Name:</strong> {{ $booking->user_name }}</p>
<p><strong>Email:</strong> {{ $booking->user_email }}</p>
<p><strong>Event Date:</strong> {{ $booking->event->event_date }}</p>
<p><strong>Event Location:</strong> {{ $booking->event->event_location }}</p>
<p>Thank you for booking!</p>
