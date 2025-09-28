@extends('layout.app')

@section('content')
    <h3 style="color: white; margin: 20px;"> Hi, {{ Auth::guard('admin')->user()->name}}</h3>
    <form class="row mb-4 s" method="GET" action="{{ route('admin.recipes.index') }}">
        <div class="col-md-6">
            <input type="search" name="search" class="form-control" value="{{ request('search') }}" placeholder="Search...">
        </div>
        <div class="col-md-2">
            <button type="submit">Search</button>
        </div>
    </form>
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.recipes.create') }}" class="btn btn-success">
            <i class="fa-solid fa-plus"></i> Add New Recipe
        </a>
    </div>
        <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.recipes.index') }}" class="btn btn-secondary q">
            Reset
        </a>
    </div>
    <div class="home">
        <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Image</th>
                <th>View</th>
                <th>Update</th>
                <th>Delete</th>
                <th>Pubilsher</th>

            </tr>
        </thead>
        <tbody>
        @foreach ($recipes as $recipe)
            <tr>
                <td>{{ $recipe->name }}</td>
                <td>
                    @if($recipe->image)
                        <img src="{{ asset($recipe->image) }}" width="80" height="80" class="rounded">
                    @else
                        <span class="text-muted">No image</span>
                    @endif
                </td>
                <td><a class="view" href="{{ route('admin.recipes.show', $recipe->id) }}"><i class="fa-solid fa-eye"></i>View</a></td>
                <td><a class="update" href="{{ route('admin.recipes.edit', $recipe->id) }}"><i class="fa-solid fa-pen-to-square"></i>Edit</a></td>
                <td><form action="{{ route('admin.recipes.destroy', $recipe->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete"
                            onclick="return confirm('Are you sure to delete this recipe?')"><i class="fa-solid fa-trash"></i>Delete</button>
                    </form>
                </td>
                    <td> {{$recipe->admin->name}}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>

@endsection
