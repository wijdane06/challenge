<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts=Post::all();
        return ($posts);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $post=Post::create([
            'title'=>$request->title,
            'content'=>$request->content,
            
        ]);
        return $post;
        
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post=Post::find($id);
        if($post){
            return $post;
        }
        return 'introuvable';
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $post=Post::find($id);
        // .update([
        //     'title'=>$request->title,
        //     'content'=>$request->content,
        //     'status'=>$request->status,
        // ]);
        $post->title=$request->title;
        $post->content=$request->content;
        $post->status=$request->status;
        $post->save();
        return $post;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post=Post::find($id);
        if($post){
            $post->delete();
            return 'supprimé';
        }
        return 'introuvable';
    }
}