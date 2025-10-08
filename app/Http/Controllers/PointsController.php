<?php

namespace App\Http\Controllers;
use App\Models\Points;
use Illuminate\Http\Request;

class PointsController extends Controller
{


    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        //
        $validatedData = $request->validate([
            'description' => 'required|string',
            'wholeListId' => 'required|integer',
            'importance' => 'nullable|integer',
            'tag' => 'required',
        ]);
        Points::create($validatedData);
        return response('created', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Points $points)
    {
        //

    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        //
        $data = $request->validate([
            'id' => 'required'|'integer',
            'description' => 'required',
            'wholeListId' => 'required',
            'importance' => 'nullable',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        //
        $data=$request->validate([
            'id'=>'required|integer',
        ]);
        $data=Points::destroy($data['id']);
        return response($data, 200);

    }
}
