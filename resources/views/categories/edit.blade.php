@extends('index')
@section('content')
    <div class="card">
        <div class="card-header bg-warning p-3 text-center text-light">
            <h2>Form Creating</h2>
        </div>
        <div class="card-body">
            <form action="{{ route('category.update' , $category->id) }}" method="post">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="">Name</label>
                    <input type="text" class="form-control" value="{{$category->name}}" name="name">
                </div>
                <div class="mb-3">
                    <label for="">description</label>
                    <textarea type="text" class="form-control" name="description">{{$category->description}}</textarea>
                </div>
                <div class="mb-3">
                    <button class="btn btn-outline-warning w-100">Edit</button>
                </div>
            </form>
        </div>
    </div>
@endsection