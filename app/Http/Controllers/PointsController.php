<?php

namespace App\Http\Controllers;
use App\Models\Points;
use App\Models\User;
use App\Models\WholeList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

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
        $response=Points::create($validatedData);
        return response($response, 201);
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
        Gate::authorize('update', $entry);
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
        $list=DB::table('points')->join('wholeList', 'wholeList.id', '=', 'points.wholeListId')->where('points.id',$data['id'])->first();
        if(Gate::denies('delete-post', $list->uid)){
            return response("pooo", 403);
        }
        Points::destroy($data['id']);
        return response($data, 200);

    }
}
