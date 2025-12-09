@extends('admin.layout.header')
@section('section')
<div class="container-fluid mt-4">
    @if ($errors->any())
    <div style="color:red;">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
            
            <div class="card p-4">
                <h4 class="card-title mb-4">Event Details</h4>
                <form action="{{ route('event.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('admin.Event.form', ['mode' => 'create'])
                </form>
            </div>
            
</div>
@endsection