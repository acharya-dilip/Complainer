<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSearchPostRequest;
use App\Http\Requests\StoreSolvePostRequest;
use Illuminate\Support\Collection;
use App\Http\Requests\StoreComplainPostRequest;
use App\Models\Post;

class ComplainPostController extends Controller
{


    public function store(StoreComplainPostRequest $request)
    {
        //Stores this in the db
        $validated = $request->validated();
        $this->displayFormData($validated);

        Post::create($validated);

        return redirect()->route('posts.index');

    }

    public function search(StoreSearchPostRequest $request)
    {

        $validated = $request->validated();

        $posts = Post::where('u_id', $validated['u_id'])->get();

        return view('retrieve', [
            'posts' => $posts,
            'searched_u_id' => $validated['u_id'],
        ]);
    }

    public function solve(StoreSolvePostRequest $request,Post $post)
    {

       $validated = $request->validated();

       $post->update(['solution' => $validated['solution']]);

         return redirect()->route('retrieve.index');


    }
    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->back();
    }

    function displayFormData($data){

//        echo"<br>{$data['title']}<br>";
//        echo"<br>{$data['text']}<br>";
//        echo"<br>{$data['uname']}<br>";

    }

}


