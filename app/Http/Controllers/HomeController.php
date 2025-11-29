<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $meals = Meal::paginate();
        return view('welcome' , compact('meals'));
    }
    public function search(Request $request){
        $searchTxt=$request->searchTxt;
        $result=Meal::where('name','like','%'.$searchTxt.'%')->get();
        return view('clint.serach',compact('result'));
    }
}
