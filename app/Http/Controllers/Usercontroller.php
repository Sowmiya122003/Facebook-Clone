<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use League\Flysystem\Visibility;
use Mail;
use Ramsey\Uuid\Type\Integer;
class Usercontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $user = Auth::user();  #to get the values of the user who logged in
        // // dd($user->posts()->where('visibility', 0)->get()->toArray());

        // return view('user.dashboard', [  # returning to dashboard page
        //     'user' => $user , #the values are stored in user variable
        //     ]);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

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
        $user = User::where('id',$id)->first();

        return view('user.updateprofile',[ 'user' => $user]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate(
            [
                'name' => 'required|min:6',
                'email' => 'required|email|unique:users,email,'.$id,
                'password' => 'nullable|string|min:6|max:12',
                // 'age' => 'required|integer',
                'address' => 'required',
                'date_of_birth' => 'required'
            ]
        );

        $user_update = [
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            // 'age' => $request->input('age'),
            'address'=>$request->input('address'),
            'date_of_birth'=>$request->input('date_of_birth')
            ];
            $user_update['age'] = Carbon::parse($request->date_of_birth)->age;
            if($request->has('passsword')){
               $user_update['password'] = Hash::make($request->input('password'));
            }


        User::where('id',$id)->update($user_update);

        return redirect()->route('post.index');
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
