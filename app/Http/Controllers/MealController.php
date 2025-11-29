<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Meal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MealController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $meal = Meal::all();
        return view('meals.index' , compact('meal'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $categories = Category::all();
        return view('meals.insert',compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $image = $request->file('image')->store('meals' , 'public');
        Meal::create([
            'name'=>$request->name,
            'description'=>$request->description,
            'image'=>$image,
            'category_id'=>$request->category_id
        ]);
        return redirect()->route('meal.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Meal $meal)
    {
        //
        return view('meals.show' , compact('meal'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Meal $meal)
    {
        //
        $categories = Category::all();
        return view('meals.edit' , compact('meal','categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Meal $meal)
    {
        //
        if($request->hasFile('image')){
            Storage::disk('public')->delete($meal->image);
            $image = $request->file('image')->store('meals' , 'public');
        }else{
            $image=$meal->image;
        }
        $meal->update([
            'name'=>$request->name,
            'description'=>$request->description,
            'image'=>$image,
            'category_id'=>$request->category_id
        ]);
        return redirect()->route('meal.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Meal $meal)
    {
        //
        $meal->delete();
        return redirect()->route('meal.index');
    }
}
