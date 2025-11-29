@extends('index')
@section('content')
    <div class="card">
        <div class="card-header bg-dark p-3 text-center text-light">
            <h2>Form Meal 😄</h2>
        </div>
        <div class="card-body bg-light">
            <form action="{{ route('meal.store') }}" method="post" enctype="multipart/form-data">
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
                    <label for="">image</label>
                    <input type="file" class="form-control" name="image">
                </div>
                <div class="mb-3">
                    <select name="category_id" class="form-control">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <button class="btn btn-primary w-100">Add Meal</button>
                </div>
            </form>
        </div>
    </div>
@endsection
