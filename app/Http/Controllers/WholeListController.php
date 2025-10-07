<?php

namespace App\Http\Controllers;

use App\Models\WholeList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WholeListController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'description' => 'nullable',
        ]);
        $user= Auth::user();
        $list= new WholeList();
        $list->name =$validatedData['name'];
        $list->description=$validatedData['description'];
        $list->uid=$user->id;
        $list->save();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(WholeList $wholeList)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WholeList $wholeList)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WholeList $wholeList)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WholeList $wholeList)
    {
        //
    }
}
