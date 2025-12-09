@extends('admin.layout.header')
@section('section')
<div class="container-fluid mt-4">
    <div class="card p-4">
                <h4 class="card-title mb-4">Event Details</h4>
                @if ($errors->any())
                <div style="color:red; margin-bottom:10px;">
                    @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                    @endforeach
                </div>
                @endif
                <form action="{{ route('client.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('admin.client.form')
                </form>
            </div>
            
</div>
@endsection