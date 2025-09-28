@extends('layout.app')

@section('content')
<style>
    .home{
        display: flex;
        justify-content: center;
    }
</style>
<div class="home">
    <div class="recipe-card" >
        <h2>{{ $recipe->name }}</h2>
            <div class="card">
                <div class=card_img>
                @if($recipe->image)
                <img src="{{ asset($recipe->image) }}">
                @endif
                </div>

                <div class="hp">
                <h4>Ingredients:</h4>
                <p>{{ $recipe->ingredients }}</p>
                </div>

                <div class="hp">
                <h4>Steps:</h4>
                <p >{{ $recipe->steps }}</p>
                </div>

                <div class="card-actions">
                    <a href="{{ route('admin.recipes.index') }}" class="view" ><i class="fa-solid fa-arrow-left"></i> Back</a>
                    <a href="{{ route('admin.recipes.edit', $recipe->id) }}" class="update" ><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                <form action="{{ route('admin.recipes.destroy', $recipe->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete d" onclick="return confirm('Are you sure to delete this recipe?') " >
                        <i class="fa-solid fa-trash"></i> Delete
                    </button>
                </form>
                </div>
            </div>
    </div>
</div>
@endsection