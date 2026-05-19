<?php

namespace App\Http\Controllers;

use App\Mail\PasswordResetMail;
use App\Mail\WelcomeMail;
use App\Models\User;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mail;
use Str;
use Hash;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function login()
    {
        if(Auth::check()){    #check whether any user is logged in . if anyone logged in it returns true
            return redirect()->route('user.index');   #after logged in it redirects to user.index route
        }
        return view('auth.login');  #if not logged it dispalys login form
    }

    public function loginAttempt(Request $request)
    {
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            // dd($request->toArray());
             #after login form submitted it will check wther the email and password are matches the values in db
            return redirect()->route('post.index'); #if true it redirect to index in usercontroller
        }

        session()->flash("error", 'Invalid Email/Password');  #if false it display the error message
        return redirect('/'); #goes to the before page
    }
    public function logout()
    {
        Auth::logout();   #to logout the user
        return redirect()->route('auth.login');  # after logging out redirects to login page
    }

    public function register(){
        if(Auth::check()){      #checks whether user is logged in or not
            return redirect()->route('user.index');  # if logged in  goes to the index in usercontroller
        }
        return view('auth.signup'); #if logged out it display the singup form
    }


    public function registerAttempt(Request $request)
    {
        //   dd($request);
        $validated = $request->validate([    #when the new user fills the signup form the request comes here and goes into validation to store in database
            'name' => 'required|min:6',   #not null, minimum length is 6
            'email' => 'required|email|unique:users,email', #not null , unique-> this email should not be already present in db , email-> the text should contain @,.com a perfect email id
            'password' => 'required|min:6|max:12',  #not null , minimum length is 6 , maximum length is 12
            // 'age' => 'required|integer',  #integer->1,2,3,4  numeric->9.8,0.9
            'address' => 'required',
            'date_of_birth' => 'required'
        ],[
            'email.required'=>"Email field needed",       #if not emaild is entered and submited this error msg will be displayed
            'email.unique'=> "Email already registered!", #if  emaild is already present in db and submited this error msg will be displayed
            'email.email' => 'Valid Email Needed'
        ]);
        $validated['age'] = Carbon::parse($request->date_of_birth)->age;
        User::create($validated);   #after validating it creates a new row and store in user table
        // dd($validated);
        \Log::info("message");
        Mail::to($request->email)->send(new WelcomeMail($request->name));

        return redirect()->route('auth.login');  #after signup it redirects to login page
    }
    public function passwordResetForm(){
        return view('auth.emailform');
    }
    public function emailVerification(Request $request){
        $user = User::where('email',$request->email)->firstOrFail();
        // dd($user);
        if($user){
            $token = Str::random(10);
            // dd($token);
            $data1 = DB::table('password_reset_token')->where('email',$user->email)->delete();
            $data = DB::table('password_reset_token')->insert([
                'email' => $user->email,
                'token' => $token,
                'created_at'=> Carbon::now()
            ]);
            $resetlink = route('password.reset',['token'=>$token,'email'=>$user->email]);
            // dd($resetlink);
            Mail::to($request->email)->send(new PasswordResetMail($user->name,$resetlink));
            // return 'Email Sent Successfully ! go to gmail and reset you facebook password';
        }
    }
    public function showResetForm(Request $request, $token){
        $email=$request->query('email');
        $data = DB::table('password_reset_token')->where('token',$token)->where('email',$email)->first();
        // dd($data);
        return view('auth.resetform',['data'=>$data]);
    }
    public function passwordUpdate(Request $request){
        // dd($request->toArray());
        $data = DB::table('password_reset_token')->where('token',$request->token)->where('email',$request->email)->first();
        if($data){
            if($request->password == $request->confirmpassword){
                $user =User::where('email',$request->email)->update(['password'=>Hash::make($request->password)]);

                return redirect('/auth/login');
            }
            return redirect()->back();
        }
    }
}
