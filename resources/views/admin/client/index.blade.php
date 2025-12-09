@extends('admin.layout.header')
@section('section')
    <div class="container-fluid mt-4">
            <div class="row mb-4 align-items-center">
                <div class="col-md-6">
                    <h3>Client Management</h3>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="{{ route('client.create') }}" class="btn btn-create text-white shadow-sm">
                        <i class="bi bi-plus-lg me-2"></i> Create New Client
                    </a>
                </div>
            </div>
            <form action="{{ route('client.index') }}" method="GET">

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
                <div class="col-md-4">
                    <label for="event_status" class="form-label">Event Status</label>
                    <select name="event_status" id="event_status" class="form-select">
                        <option value="all">Status</option>
                        @foreach (\App\Enums\Status::cases() as $status)
                        <option value="{{ $status->value }}">
                            {{ strtolower($status->name) }}
                        </option>
                    @endforeach
                       
                    </select>
                </div>


                

                <!-- Search Button -->
                <div class="col-md-4 text-end mt-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-search me-1"></i> Search
                    </button>

                </div>
                </form>
<div class="col-md-4">
<button class="btn btn-success mb-3" onclick="exportExcel()">
    Export to Excel
</button>
</div>

</div>






            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Clients</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="clientTable">
                            <thead>
                                <tr>
                                    <th>S.no</th>
                                    <th>Event</th>
                                    <th>Ticket Number</th>
                                    <th>Client Name</th>
                                    <th>Client Email</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($eventbookings as $event )
                                    
                                
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $event->event->event_title ?? '' }}</td>
                                    <td>{{ $event->ticket_number }}</td>
                                    <td>{{ $event->user_name }}</td>
                                    <td>{{ $event->user_email }}</td>
                                    <td>
                                        @foreach (App\Enums\Status::cases() as $status)
                                        @if ($event->status == $status->value)
                                        <span class="badge bg-{{ $status->name == 'Confirmed' ? 'success' : ($status->name == 'Cancelled' ? 'danger' : 'secondary') }}">
                                            {{ $status->name }}
                                        </span>
                                        @endif
                                        @endforeach
                                    </td>
                                    <td>{{ $event->created_at }}</td>
                                    <td><a href="{{ route('update.status',$event->id) }}">{{$event->status==1 ? 'Cancelled' : 'Confirmed' }}</a></td>
                                   
                                </tr>
                               @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
<div class="mt-3 px-3">
    {{ $eventbookings->links('pagination::bootstrap-5') }}
</div>

</div>
<script>
    function exportExcel() {
    let table = document.getElementById("clientTable");
    let workbook = XLSX.utils.table_to_book(table, {sheet:"Client Report"});
    XLSX.writeFile(workbook, 'client_report.xlsx');
}
</script>
@endsection


    