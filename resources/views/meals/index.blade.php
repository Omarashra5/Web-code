@extends('index')
@section('content')
    <h3 class="mt-3 p-3 " >
         Meals
    </h3>
    <table class="table table-info table-striped table-hover mt-3" style="border-radius: 10px">
        <thead>
            <tr>
                <th>id</th>
                <th>Name</th>
                <th>description</th>
                <th>image</th>
                <th>Category</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($meal as $mel )
            <tr>
                    
                <td>{{$mel->id}}</td>
                <td>{{$mel->name}}</td>
                <td>{{$mel->description}}</td>
                <td>
                    <img src="{{ asset('storage/'.$mel->image) }}" width="80" height="100" alt="">
                </td>
                <td>
                    {{ $mel->category->name }}
                </td>
                <td class="d-flex">
                    <a href="{{ route('meal.edit', $mel->id) }}" class="btn btn-primary">Edit</a>
                    <a href="{{ route('meal.show', $mel->id) }}" class="btn btn-warning">Show</a>
                    <form action="{{ route('meal.destroy', $mel->id) }}" method="post">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" onclick="confirm('Are You Sure ?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
