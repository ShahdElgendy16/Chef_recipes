<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecipeRequest;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function index(Request $request)
    {
    $query = Recipe::query();
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
            ->orWhere('ingredients', 'like', "%{$search}%");
        });
    }

    $recipes = $query->get();
    return view('recipes.index', compact('recipes'));
}

    public function create()
    {
        return view('recipes.create');
    }

    public function store(RecipeRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('image')){
            $image = $request->file('image');
            $NewName = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('images/recipe'),$NewName);
            $data['image']='images/recipe/'.$NewName;
        }
        $data['admin_id'] = auth('admin')->id();

        Recipe::create($data);

        return redirect()->route('admin.recipes.index')->with('success', 'Recipe Added successfully');
    }
    public function show(string $id)
    {
        $recipe = Recipe::findOrFail($id);
        return view('recipes.show', compact('recipe'));
    }

    public function edit(string $id)
    {
        $recipe = Recipe::findOrFail($id);
        return view('recipes.edit', compact('recipe'));
    }

    public function update(RecipeRequest $request, $id)
    {
        $recipe = Recipe::findOrFail($id);
        $data = $request->validated();
        if ($request->hasFile('image')){
            if ($recipe->image && file_exists(public_path($recipe->image))) {
                unlink(public_path($recipe->image));
            }
            $image = $request->file('image');
            $NewName=time().'_'.$image->getClientOriginalName();
            $image->move(public_path('images/recipe'),$NewName);
            $data['image']='images/recipe/'.$NewName;
        }

        $recipe->update($data);

        return redirect()->route('admin.recipes.index')->with('success', 'Recipe Updated successfuly');
    }

    public function destroy(string $id)
    {
        $recipe = Recipe::findOrFail($id);
        if ($recipe->image && file_exists(public_path($recipe->image))) {
            unlink(public_path($recipe->image));
        }
        $recipe->delete();
        return redirect()->route('admin.recipes.index')->with('success', 'Recipe deleted successfuly');
    }
}
