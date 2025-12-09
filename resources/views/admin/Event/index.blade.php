@extends('admin.layout.header')
@section('section')
    <div class="container-fluid mt-4">
            <div class="row mb-4 align-items-center">
                <div class="col-md-6">
                    <h3>Events Management</h3>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="{{ route('event.create') }}" class="btn btn-create text-white shadow-sm">
                        <i class="bi bi-plus-lg me-2"></i> Create New Event
                    </a>
                </div>
            </div>
            <form action="{{ route('event.index') }}" method="GET">

              <div class="row g-3">

                <!-- Event Name -->
                <div class="col-md-4">
                    <label for="event_name" class="form-label">Event Name</label>
                    <input type="text" name="event_name" id="event_name"class="form-control" placeholder="Search by event name">
                </div>

                <!-- Event Date -->
                <div class="col-md-4">
                    <label for="event_date" class="form-label">Event Date</label>
                    <input type="date" name="event_date" id="event_date"value="" class="form-control">
                </div>

                <!-- Event Seat -->
                <div class="col-md-4">
                    <label for="event_seat" class="form-label">Seats</label>
                    <input type="number" name="event_seat" id="event_seat" value="" class="form-control" placeholder="Minimum seats">
                </div>

                <!-- Search Button -->
                <div class="col-md-3 text-end mt-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-search me-1"></i> Search
                    </button>

                </div>
                </form>

</div>






            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Upcoming Events</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>S.no</th>
                                    <th>Event Image</th>
                                    <th>Event Name</th>
                                    <th>Date & Time</th>
                                    <th>Location</th>
                                    <th>Seat</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($events as $event )
                                    
                                
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><img src="{{ asset('storage/' . $event->event_image) }}" width="50" height="50" alt=""></td>
                                    <td>{{ $event->event_title }}</td>
                                    <td>{{ $event->event_date }}</td>
                                    <td>{{ $event->event_location }}</td>
                                    <td>{{ $event->event_seat }}</td>
                                    <td style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
    {{ $event->event_description }}
</td>

                                    <td>
                                        <a href="{{ route('event.edit', $event->id) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                         <form action="{{ route('event.destroy', $event->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"  onclick="return confirm('Are you sure you want to delete this item?');"><i class="bi bi-trash"></i></button>
                                        </form>
                                        {{-- <a href="{{ route('event.destroy', $event->id) }}" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a> --}}
                                    </td>
                                </tr>
                               @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
<div class="mt-3 px-3">
    {{ $events->links('pagination::bootstrap-5') }}
</div>

</div>
@endsection

    