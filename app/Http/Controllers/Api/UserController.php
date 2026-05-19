<?php

namespace App\Http\Controllers\Api;
use App\Models\User;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Validator;
use Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = User::with('posts')->latest()->get();
        return response()->json(
            [
                'user' => $user
            ]
        );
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
        //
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
        $user = User::where('id',$id)->first();
        return response()->json(['user'=>$user]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validate=Validator::make($request->all(),[
            'name'=> 'required|min:6',
            'email'=>'required|email|unique:users,email'.$id,
            'date_of_birth' =>'required',
            'address' => 'required'
        ]);
        $user_update = [
            'name' => $request->input('name'),
            'date_of_birth'=>$request->input('date_of_birth'),
            'email' =>$request->input('email'),
            'address'=>$request->input('address')
        ];
        $user_update['age']=Carbon::parse($request->date_of_birth)->age;
        if ($request->has('password')){
            $user_update['password'] = Hash::make($request->password);
        }
        User::where('id',$id)->update($user_update);
        return response()->json();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
