<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class CommentController extends Controller
{
    public function index(Request $request)
    {
        /*
            $comments = Comment::where(['commentable_id' => $request->input('id'), 'commentable_type' => $request->input('type')])->get();
            return $comments;
        */
        $comments = Comment::allFor($request->input('type'), $request->input('id'));
        return Response::json($comments, 200, [], JSON_NUMERIC_CHECK); // 'JSON_NUMERIC_CHECK' on veut que les nombres soit formaté en nombres
    }

    public function store(Request $request)
    {
        /*
            $user = Auth::user();
            $user->comments()->create($request->only('content'));
            return redirect()->back();
        */

        $comment = Comment::create([
            'content' => $request->input('content'),
            'commentable_id' => $request->input('id'),
            'commentable_type' => $request->input('type'),
            'ip' => $request->input('ip'),
            'reply' => $request->input('reply', 0)
        ]);
        return Response::json($comment, 200, [], JSON_NUMERIC_CHECK);
    }

    // --- Commentaires Api --- //
}
