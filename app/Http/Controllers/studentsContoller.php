<?php

namespace App\Http\Controllers;

use App\Models\litsey;
use Illuminate\Http\Request;

class studentsContoller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = litsey::all();
        return view('index',compact('data'),['title'=>'students']);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create',["title"=>'register']);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
//            $validated = $request->validate([
//            'firstname' => 'required|string|min:3',
//            'lastname' => 'required|string|min:4',
//            'fathername' => 'required|string|min:3',
//            'tel'=>'required|string|min:3',
//            'address'=>'required|string',
//            'birthday'=>'required|date',
//            'gender'=>'required|string|',
//            'passport_id'=>'required|string',
//            'picture'=>'image|mimes:jpeg,png,jpg',
//            'group' => 'required|numeric',
//                'course' => 'required|numeric',
//        ]);
        litsey::create($request->all());


        return redirect()->route('litsey.create')->with(['title'=>'register']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = litsey::find($id);
        return view('show',["title"=>'students'],['data'=>$data]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = litsey::find($id);
        return view('edit',["title"=>'edit student\'s data'],['data'=>$data]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $student = litsey::find($id);
        $student->update($request->all());
        $data = litsey::all();
        return redirect()->route('litsey.index')->with(['title'=>'students']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
    $student = litsey::find($id)->first();
    $student->delete();

    return redirect()->route('litsey.index')->with(['title'=>'students']);
    }
}
