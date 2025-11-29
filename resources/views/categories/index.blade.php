@extends('index')



@section('content')

    <h3 class="mt-3 p-3" >
         Category
    </h3>
    <table class="table table-primary table-striped table-hover mt-3" style="border-radius: 10px">
        <thead>
            <tr>
                <th>id</th>
                <th>Name</th>
                <th>description</th>
                <th>Actions</th>
            </tr>
        </thead>
        @if (session('succ'))
            <div class="alert alert-success">
                <p>{{ session('succ') }}</p>
            </div>
        @endif
        @if (session('succ2'))
            <div class="alert alert-success">
                <p>{{ session('succ2') }}</p>
            </div>
        @endif
        @if (session('delete'))
            <div class="alert alert-danger">
                <p>{{ session('delete') }}</p>
            </div>
        @endif
        <tbody>
            @foreach ($category as $cat)
                <tr>
                    <td>{{ $cat->id }}</td>
                    <td>{{ $cat->name }}</td>
                    <td>{{ $cat->description }}</td>
                    <td class="d-flex ">
                        <a href="{{ route('category.show', $cat->id) }}" class="btn btn-warning border-danger ">Show</a>
                        <a href="{{ route('category.edit', $cat->id) }}" class="btn btn-primary ">Edit</a>
                        <form action="{{ route('category.destroy', $cat->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" onclick="confirm('Are You Sure')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
