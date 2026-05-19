<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Post;
use Illuminate\Http\Request;
use Validator;
use File;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = User::all();
        $post = Post::where('user_id',auth()->user()->id)->orWhere('visibility',0)->orderBy('updated_at','desc')->paginate(3);
        return response()->json(['post'=>$post]);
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
        $validate = Validator::make($request->all(),[
            'description' => 'required',
            'visibility' => 'required|boolean',
            'attachment' => 'required'
        ]);

        if($validate->fails()){
            return $this->errorResponse($validate);
        }

        $file_name=null;
        if($request->hasFile('attachment')){
            $original_name = $request->attachment->getClientOriginalName();
            $file_name = time().'.'.$original_name;
            $request->file('attachment')->move(storage_path('app/public/'),$file_name);
        }
        $post= [
            'description'=>$request->string('description'),
            'visibility' =>$request->boolean('visibility'),
            'user_id' => auth()->user()->id
        ];

        if(!empty($file_name)){
            $post['attachment'] = 'storage'.$file_name;
        }

        Post::create($post);

        return response()->json([
            'success' => true,
            "message"=> "Post created successfully"
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $post = Post::where('id',$id)->where('user_id',auth()->user()->id)->first();
        if($post){
            return response()->json(['post'=>$post]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $post)
    {
        $validated = $request->validate(
            [
                'description' => 'required',
                // 'attachment' => 'required',
            ]
        );
        $file_name = null;
        if ($request->hasFile('attachment')) {
            $original_name = $request->attachment->getClientOriginalName();
            $file_name = time() . '.' . $original_name;
            $request->file('attachment')->move(public_path('/uploads'), $file_name);
        }
        $post_update = [
            'description' => $request->description,
            'visibility' => (bool) $request->visibility
        ];
        if (!empty($file_name)) {
            $post_update['attachment'] = 'uploads/' . $file_name;
        }
        Post::where('id', $post)->update($post_update);
            session()->flash('success', "Post updated successfully");
        return response()->json(
            [
                'success'=>true,
                'message'=>'Post Updated Successfully!'
            ]
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::where('id', $id)->where('user_id', auth()->user()->id)->first();
        if ($post) {
            $file_path = public_path('uploads') . $post->attachment;
            if (File::exists($file_path)) {
                File::delete($file_path);
            }
            $post->delete();
        }
        return response()->json([
            'success'=>true,
            'message'=>'Posted Deleted!'
        ]);
    }
}
