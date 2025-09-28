@extends('layout.app')

@section('content')
<div class="home">
    <div class="recipe-card">
        <h2>Update your Recipe</h2>

        <form action="{{ route('admin.recipes.update',$recipe->id) }}" method="POST" enctype="multipart/form-data" class="recipe-form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Recipe Name:</label>
                <input type="text" name="name" id="name"  value="{{ old('name', $recipe->name) }}">
            </div>

            <div class="form-group">
                <label for="ingredients">Ingredients:</label>
                <textarea name="ingredients" id="ingredients" rows="4" >{{ old('ingredients', $recipe->ingredients) }}</textarea>
            </div>

            <div class="form-group">
                <label for="steps">Steps:</label>
                <textarea name="steps" id="steps" rows="4" >{{ old('steps', $recipe->steps) }}</textarea>
            </div>

            <div class="form-group">
                <label for="image">Image:</label>
                <input type="file" name="image" id="image" accept="image/*">
                @if($recipe->image)
                <img src="{{ asset($recipe->image) }}" width="100" class="mt-2">
                @endif
            </div>

            <div class="form-actions">
                <button type="submit" class="update"><i class="fa-solid fa-marker"></i> Update</button>
                <a href="{{ route('admin.recipes.index') }}" class="view"><i class="fa-solid fa-arrow-left"></i> Back</a>
            </div>
        </form>
    </div>
</div>
@endsection