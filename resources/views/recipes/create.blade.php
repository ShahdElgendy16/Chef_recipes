@extends('layout.app')

@section('content')
<div class="home">
    <div class="recipe-card">
        <h2>Add New Recipe</h2>

        <form action="{{ route('admin.recipes.store') }}" method="POST" enctype="multipart/form-data" class="recipe-form">
            @csrf
            <div class="form-group">
                <label for="name">Recipe Name:</label>
                <input type="text" name="name" id="name">
            </div>

            <div class="form-group">
                <label for="ingredients">Ingredients:</label>
                <textarea name="ingredients" id="ingredients" rows="4"></textarea>
            </div>

            <div class="form-group">
                <label for="steps">Steps:</label>
                <textarea name="steps" id="steps" rows="4"></textarea>
            </div>

            <div class="form-group">
                <label for="image">Image:</label>
                <input type="file" name="image" id="image" accept="image/*">
            </div>

            <div class="form-actions">
                <button type="submit" class="update"><i class="fa-solid fa-plus"></i> Create</button>
                <a href="{{ route('admin.recipes.index') }}" class="view"><i class="fa-solid fa-arrow-left"></i> Back</a>
            </div>
        </form>
    </div>
</div>
@endsection