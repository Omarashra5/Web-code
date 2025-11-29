@extends('index')
@section('content')
    <div class="card">
        <div class="card-header bg-primary p-3 text-center text-light">
            <h2>Form Category 😄</h2>
        </div>
        <div class="card-body">
            <form action="{{ route('category.store') }}" method="post">
                @csrf
                <div class="mb-3">
                    <label for="">Name</label>
                    <input type="text" class="form-control" name="name">
                </div>
                <div class="mb-3">
                    <label for="">description</label>
                    <textarea type="text" class="form-control" name="description"></textarea>
                </div>
                <div class="mb-3">
                    <button class="btn btn-primary w-100">Add</button>
                </div>
            </form>
        </div>
    </div>
@endsection