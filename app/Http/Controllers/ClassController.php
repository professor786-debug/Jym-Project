<?php

namespace App\Http\Controllers;

use App\Models\Classname;
use App\Models\BookedClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClassController extends Controller
{
    public function index()
    {
        $classes = Classname::all();
        return view('dashboard', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'time' => 'required',
            'days' => 'required',
        ]);

        Classname::create($request->all());
        return redirect()->back()->with('success', 'Class added successfully!');
    }

    public function book(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $request->validate(['class_id' => 'required|exists:classname,id']);

        BookedClass::create([
            'class_id'   => $request->class_id,
            'user_name'  => Auth::user()->name,
            'user_email' => Auth::user()->email,
        ]);

        return redirect()->back()->with('success', 'Class booked successfully!');
    }
}
