@extends('admin.index')
@section('content')
    @foreach ($meals as $mell)
        <div class="col-3">
            <div class="card p-3 text-light bg-secondary">
                <img src="{{ asset('storage/' . $mell->image) }}" height="200" alt="">
                <h3 class="text-center">{{ $mell->name }}</h3>
                <p>{{ $mell->description }}</p>
            </div>
        </div>
    @endforeach
@endsection
