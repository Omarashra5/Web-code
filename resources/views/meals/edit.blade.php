@extends('index')
@section('content')
    <div class="card">
        <div class="card-header bg-warning p-3 text-center text-light">
            <h2>Form Creating</h2>
        </div>
        <div class="card-body">
            <form action="{{ route('meal.update' , $meal->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="">Name</label>
                    <input type="text" class="form-control" value="{{$meal->name}}" name="name">
                </div>
                <div class="mb-3">
                    <label for="">description</label>
                    <textarea type="text" class="form-control" name="description">{{$meal->description}}</textarea>
                </div>
                <div class="mb-3">
                    <label for="">image</label>
                    <img src="{{ asset('storage/'.$meal->image) }}" width="80" height="80" alt="">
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
                    <button class="btn btn-outline-warning w-100">Edit</button>
                </div>
            </form>
        </div>
    </div>
@endsection