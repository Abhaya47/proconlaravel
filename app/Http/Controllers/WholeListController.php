<?php

namespace App\Http\Controllers;

use App\Models\WholeList;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class WholeListController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function list()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): Response
    {
        $data = $request->validate([
             "name" => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
//        $data = json_decode($request->getContent(), true);
        $user= Auth::user();
        $list= new WholeList();
        $list->name =$data['name'];
        $list->description=$data['description'];
        $list->uid=$user->id;
        $list->save();
        return response($list, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        //
        $user= Auth::user();
        $response= WholeList::where('uid', $user->id)->get();
        return response($response, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request) : Response
    {
        //
        $data = $request->validate([
            "id" => "required|integer",
            "name" => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $entry = WholeList::find($data['id']);
        Gate::authorize('update', $entry);
        $entry->name =$data['name'];
        $entry->description=$data['description'];
        $entry->save();
        return response("changed", 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request) : Response
    {
        //
        $data = $request->validate([
            "id" => "required|integer",
        ]);

        $entry = WholeList::find($data["id"]);
        Gate::authorize('update', $entry);
        $entry->delete();
        return response("deleted", 200);
    }
}
