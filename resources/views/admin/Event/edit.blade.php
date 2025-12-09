@extends('admin.layout.header')
@section('section')
<div class="container-fluid mt-4">
    <div class="card p-4">
        <h4 class="card-title mb-4">Event Details</h4>
         <form action="{{ route('event.update', $event->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
                @include('admin.Event.form', ['mode' => 'edit'])
         </form>
        </div>
            
</div>
@endsection