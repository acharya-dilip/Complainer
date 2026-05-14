<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSearchPostRequest;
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


    }

    function displayFormData($data){

//        echo"<br>{$data['title']}<br>";
//        echo"<br>{$data['text']}<br>";
//        echo"<br>{$data['uname']}<br>";

    }

}


