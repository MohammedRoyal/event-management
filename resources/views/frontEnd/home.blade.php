@extends('frontEnd.header')
@section('section')
<main class="main">
    @foreach($eventlist as $event)
    <!-- Hero Section -->
    <section id="hero" class="hero section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center">
          <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
            <h1 class="hero-title">{{ $event->event_title }}</h1>
            <p class="hero-description">{{ $event->event_description }}</p>

            <div class="event-details mb-4">
              <div class="detail-item" data-aos="fade-up" data-aos-delay="300">
                <i class="bi bi-calendar-event"></i>
                <span>{{ $event->event_date }}</span>
              </div>
              <div class="detail-item" data-aos="fade-up" data-aos-delay="350">
                <i class="bi bi-geo-alt"></i>
                <span>{{ $event->event_location }}</span>
              </div>
              <div class="detail-item" data-aos="fade-up" data-aos-delay="400">
                <i class="bi bi-people"></i>
                <span>{{ $event->event_seat - $event->eventBookings->count() }}</span>
              </div>
            </div>

            <div class="hero-actions" data-aos="fade-up" data-aos-delay="450">
              <a href="buy-tickets.html" class="btn btn-primary btn-lg me-3"
               data-bs-toggle="modal" 
               data-bs-target="#ticketModal"
               data-event-id="{{ $event->id }}"
               data-event-title="{{ $event->event_title }}">Register Now</a>
              {{-- <a href="schedule.html" class="btn btn-outline-primary btn-lg">View Schedule</a> --}}
            </div>

            {{-- <div class="countdown-wrapper mt-4" data-aos="fade-up" data-aos-delay="500">
              <h5 class="countdown-title">Event Starts In:</h5>
              <div class="countdown d-flex justify-content-start" data-count="2026/03/15">
                <div>
                  <h3 class="count-days"></h3>
                  <h4>Days</h4>
                </div>
                <div>
                  <h3 class="count-hours"></h3>
                  <h4>Hours</h4>
                </div>
                <div>
                  <h3 class="count-minutes"></h3>
                  <h4>Minutes</h4>
                </div>
                <div>
                  <h3 class="count-seconds"></h3>
                  <h4>Seconds</h4>
                </div>
              </div>
            </div> --}}
          </div>

          <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
            <div class="hero-image-wrapper">
              <img src="{{ asset('storage/' . $event->event_image) }}" alt="{{ $event->title }}" class="img-fluid hero-image">
              <div class="floating-badges">
                <div class="badge-item" data-aos="zoom-in" data-aos-delay="600">
                  <i class="bi bi-award"></i>
                  <span>Premium Speakers</span>
                </div>
                <div class="badge-item" data-aos="zoom-in" data-aos-delay="650">
                  <i class="bi bi-wifi"></i>
                  <span>Live Streaming</span>
                </div>
                <div class="badge-item" data-aos="zoom-in" data-aos-delay="700">
                  <i class="bi bi-gift"></i>
                  <span>Networking Events</span>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>



      <!-- Modal -->






















      

    </section>
    <div class="modal fade" id="ticketModal" tabindex="-1" aria-labelledby="ticketModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="ticketForm" method="POST" action="{{ route('book.ticket') }}">
      @csrf
      <input type="hidden" name="event_id" id="modal_event_id" value="{{ $event->id }}">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="ticketModalLabel">Register for Event</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="user_name" class="form-label">Name</label>
            <input type="text" name="user_name" id="user_name" class="form-control" required>
            @error('user_name')
                <div style="color: red">{{ $message }}</div>
            @enderror
          </div>
          <div class="mb-3">
            <label for="user_email" class="form-label">Email</label>
            <input type="email" name="user_email" id="user_email" class="form-control" required>
            @error('user_email')
                <div style="color: red">{{ $message }}</div>
            @enderror
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Register</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </form>
  </div>
</div>
    @endforeach
  </main>
@endsection