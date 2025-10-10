<?php

namespace App\Http\Controllers;
use App\Models\Points;
use Illuminate\Http\Request;

/**
 * Handles operations related to points.
 *
 * Methods:
 * - show()    → Display points.
 * - create()  → Add a new point.
 * - update()  → Modify an existing point.
 * - destroy() → Delete a point.
 */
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
    public function show(Request $request)
    {
        //
        $data=$request->validate([
            'wholeListId' => 'required|integer',
        ]);
        $response=Points::where( 'wholeListId', $data['wholeListId'] )->get();
        return response($response, 200);
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        //
        $data = $request->validate([
            'id' => 'required|integer',
            'description' => 'required|string',
            'wholeListId' => 'required|integer',
            'importance' => 'nullable|integer',
            'tag' => 'required|integer',
            ]);
        $entry=Points::find($data['id']);
        $entry->description = $data['description'];
        $entry->wholeListId = $data['wholeListId'];
        $entry->importance = $data['importance'];
        $entry->tag = $data['tag'];
        $entry->save();
        return response('updated', 200);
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
        return response("id `$data` deleted", 200);

    }
}
