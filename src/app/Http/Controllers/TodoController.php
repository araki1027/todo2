<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;

class TodoController extends Controller
{
    public function index(){
        $contents=Todo::all();
        return view('index', compact('contents'));
    }

    public function store(Request $request){
        $store=$request->only(['content']);
        Todo::create($store);
        return redirect('/');
    }
}
