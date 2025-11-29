@extends('index')
@section('content')
    <h3>Welcome Show Page ✔️</h3>
    <table class="table table-white table-striped table-hover mt-3">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>description</th>
                <th>image</th>
                <th>Category</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{$meal->id}}</td>
                <td>{{$meal->name}}</td>
                <td>{{$meal->description}}</td>
                <td>
                    <img src="{{ asset('storage/'.$meal->image) }}" width="80" alt="">
                </td>
                <td>{{$meal->category->name}}</td>

            </tr>
        </tbody>
    </table>
@endsection