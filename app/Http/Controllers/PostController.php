<?php

namespace App\Http\Controllers;
use App\Models\Post;
use Auth;
use File;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user=Auth::user();
        $posts = Post::where('user_id',auth()->id())->orwhere('visibility','=',0)->get();
        return view('user.dashboard',[
            'post'=> $posts,
            'user' => $user
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $user = Auth::user();
        //  dd($user);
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
        return redirect()->route('post.index');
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

        $post =Post::where('id',$id)->where('user_id',auth()->user()->id)->first();
        if($post){
            return view('user.posts.edit',['post' => $post]);
        }
        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate(
            [
                'description' => 'required',
                'attachment' => 'required',
            ]
        );
        try{
            \DB::beginTransaction();
            if ($request->hasFile('attachment')){
                $original_name = $request->attachment->getClientOriginalName();
                $file_name = time().'.'.$original_name;
                $request->file('attachment')->move(public_path('/uploads'),$file_name);
            }
            $post_update=[
                'description' => $request->description,
                'attachment' => $file_name,
                'visibility' => (bool) $request->visibility

            ];
            Post::where('id',$id)->update($post_update);
            session()->flash('success', "Post updated successfully");
            \DB::commit();
        }catch(\Exception $e){
            \DB::rollBack();
            \Log::info($e->getMessage());
            session()->flash('error', "Something went wrong!");
            return redirect()->back();
        }
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::where('id',$id)->where('user_id',auth()->user()->id)->first();
        if($post){
            $file_path = public_path('uploads').$post->attachment;
            if (File::exists($file_path)){
                File::delete($file_path);
            }
            Post::delete();
        }
        return redirect('/post');
    }
}
