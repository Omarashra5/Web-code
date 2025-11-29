@extends('index')
@section('content')
    <h3>Welcome Show Page ✔️</h3>
    <table class="table table-dark table-striped table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>description</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{$category->id}}</td>
                <td>{{$category->name}}</td>
                <td>{{$category->description}}</td>

            </tr>
        </tbody>
    </table>
@endsection