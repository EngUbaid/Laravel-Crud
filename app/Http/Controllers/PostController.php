<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function createpost(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'body' => 'required',
        ]);
        $post = Post::create([
            'title' => $request->title,
            'body' => $request->body,
            'user_id' => $request->user()->id,
        ]);
        return response()->json([
            'status' => true,
            'message' => 'post created successfuly',
            'post' => [
                'title' => $post->title,
                'body' => $post->body,
                'user_id' => $post->user_id,
                'created_at' => $post->created_at,
                'updated_at' => $post->updated_at,
                "post_id" => $post->id
            ]
        ]);
    }
    public function  updatepost(Request $request, $id)
    {
        $post = Post::find($id);
        if (!$post) {
            return response()->json([
                'status' => false,
                'messege' => 'not found',
            ], 401);
        }
        $post->update([
            'title' => $request->title,
            'body' => $request->body,

        ]);

        return response()->json([
            'status' => true,
            'messege' => 'Post update successfuly',
            'post' => $post
        ]);
    }
    public function deletepost(Request $request, $id)
    {
        $post = Post::find($id);
        if (!$post) {
            return response()->json([
                'status' => false,
                'messege' => 'not found',
            ], 401);
        }
        $post->delete();
        return response()->json([
            'status' => true,
            'messege' => 'Post Deleted successfuly',
        ]);
    }
    public function getsinlepost($id)
    {
        $post = Post::find($id);
        if (!$post) {
            return response()->json([
                'status' => false,
                'messege' => 'No post found',

            ]);
        }
        return response()->json([
            'status' => true,
            'messege' => ' post fetch secchessfuly',
            'post' => $post,
        ]);
    }
    public  function getallpost()
    {
        $post = Post::all();
        if (!$post) {
            return response()->json([
                'status' => false,
                'messege' => 'No post found',

            ]);
        }
        return response()->json([
            'status' => true,
            'messege' => 'All post fetch secchessfuly',
            'post' => $post,
        ]);
    }

    public function getmypost(Request $request)
    {
        $post = $request->user()->posts;
        return response()->json([
            'status' => false,
            'messege' => 'post fetch successfuly',
            'post' => $post
        ]);
    }
}
