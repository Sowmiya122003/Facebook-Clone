<?php

namespace App\Http\Controllers;
use App\Models\Post;
use Auth;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::where('user_id',auth()->id())->orwhere('visibility','=',0)->get();
        return view('user.dashboard',[
            'post'=> $posts
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $user = Auth::user();
        return view('user.posts.create',['user' =>$user]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
         [
            'attachment'=> 'required',
            'description'=> 'required',
            // 'user_id'=> 'Integer|required',
         ]
        );
        // $file_name = $request->file("attachment")->getClientOriginalName();
        if ($request->hasFile('attachment')){
            $originalName = $request->attachment->getClientOriginalName();
            $file_name = time() . '_' . $originalName;
            $request->file('attachment')->move(public_path('/uploads'),$file_name);
        }
        $post= [
            'description' =>$request->string('description'),
            'user_id' => auth()->id(),
            "visibility" => $request->boolean('visibility'),
            'attachment' => 'uploads/'.$file_name
        ];
        Post::create($post);
        return redirect()->route('user.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $post =Post::where('id',$id)->first();
        return view('user.posts.update',['post' => $post]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
