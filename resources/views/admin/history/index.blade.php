@extends('admin.layout.header')
@section('section')
<div class="container">
    {{-- <h3>History for Event: {{ $event->event_title }}</h3> --}}

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Event name</th>
                <th>Action</th>
                <th>Changed Fields</th>
                <th>Old Values</th>
                <th>New Values</th>
                <th>Performed By</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($history as $activity)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $activity->subject->event_title ?? 'N/A' }}</td>
                <td>{{ ucfirst($activity->description) }}</td>
                <td>
                    @if(isset($activity->properties['attributes']))
                        {{ implode(', ', array_keys($activity->properties['attributes'])) }}
                    @endif
                </td>
                <td>
                    @if(isset($activity->properties['old']))
                        {{ implode(', ', $activity->properties['old']) }}
                    @endif
                </td>
                <td>
                    @if(isset($activity->properties['attributes']))
                        {{ implode(', ', $activity->properties['attributes']) }}
                    @endif
                </td>
                <td>{{ $activity->causer ? $activity->causer->name : 'System' }}</td>
                <td>{{ $activity->created_at }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
