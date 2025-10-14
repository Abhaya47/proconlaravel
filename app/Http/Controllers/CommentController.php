<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\User;
use App\Models\WholeList;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): Response
    {
        //
        $validatedRequest= $request->validate([
            'wholeListId' => 'required',
            'comment' => 'required',
        ]);
        $user= Auth::user();

        Comment::create([
            'wholeListId' => $validatedRequest['wholeListId'],
            'comment' => $validatedRequest['comment'],
            'listId' => $validatedRequest['wholeListId'],
            'uid'=> $user->id,
            'likes'=>1,
            'dislikes'=>0
        ]);
        return Response("created", 201);
    }

    /**
     * Display the specified resource.
     */
    public function listShow(Request $request)
    {
        //
        $request->validate([
            'wholeListId' => 'required',
        ]);
        $comments=Comment::where('listId', $request['wholeListId'])->get();

        return response($comments, 200);
    }

    public function userShow(Request $request): Response
    {
        $request->validate([

        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Comment $comment)
    {
        //
        $validatedRequest=$request->validate([
            'wholeListId' => 'required',
            'id' => 'required',
            'comment' => 'required',
        ]);
        $user= Auth::user();
        $comment=Comment::find($validatedRequest['id']);
        //Checking is authorized
        Gate::authorize('update', $comment);
        $comment->comment=$validatedRequest['comment'];
        $comment->save();
        return Response("done", 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request): Response
    {
        //
        $validatedRequest= $request->validate([
            'id' => 'required',
        ]);
        $user= Auth::user();
        $comment=Comment::find($validatedRequest['id']);
        Gate::authorize('delete', $comment);
        $comment->delete($comment);
        return Response("done", 200);
    }
}
