<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $posts = Post::paginate(5);
        return response()->json([
            "status" => 1,
            "meassage" => "Post fetched",
            "data" => $posts
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "title" => "required",
            "body" => "required"
        ]);
        if($validator->fails()){
            return response()->json([
                "status" => 0,
                "message" => "Validation erros.",
                "data" => $validator->errors()->all()
            ]);
        }

        $post = Post::create([
            "title"=>$request->title,
            "body"=>$request->body
        ]);
        return response()->json([
            "status" => 1,
            "message" => "Post created successfully.",
            "data" => $post
        ]);
    }

    public function show($id)
    {
        $post = Post::find($id);
        return response()->json([
            "status" => "show",
            "message" => "Post return",
            "data" => $post
        ]);
    }

    public function update(Request $request, $id)
    {
        $valisator = Validator::make($request->all(), [
            "title" => "string|required",
            "body" => "required"
        ]);
        if($valisator->failed()){
            return response()->json(["status" => "Error", "message" => "some errors occured", "data"=>$valisator->errors()->all()]);
        }

        $post = Post::find($id);

        if($post){
            $post->title = $request->title;
            $post->body = $request->body;
            $post->save();
            return response()->json([
                "status" => "update",
                "message" => "post updated",
                "data" => $post
            ]);
        }
        return response()->json(["message" => "update failed", "data" => $post->errors()->all()]);
    }

    public function destroy($id)
    {
        return response()->json(["status" => "destroy"]);
    }
}
