<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Company;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;
use App\Mail\UserUpdateMail;
use App\Mail\forgetpw;

class userController extends Controller
{
    public function index(){
        //all user show;
        $users = User::get();
        return view('dashboard.admin.users',compact('users'));
    }
    public function registerSave(Request $request){
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|unique:users',
            'password' => 'required|confirmed|min:4',
            'role' => 'required|in:user,employer'
        ]);

        $otp = rand(100000,999999);
        
        if(session('register_data')){
            session()->forget('register_data');
        }
        //save in session
        session([
            'register_data'=> [
                'name'=>$request->name,
                'email'=>$request->email,
                'password'=>bcrypt($request->password),
                'role'=>$request->role,
                // 'otp'=>$otp,
                // 'expire_at'=> now()->addMinutes(5),
                // 'resend_count'=>1,
            ]
        ]);
        session([
            'otp_data'=>[
                'type'=>'register',
                'email'=>$request->email,
                'otp'=>$otp,
                'expire_at'=>now()->addMinutes(5),
                'resend_count'=>0,
            ]
        ]);

        $otp_data = session('otp_data');
        // Mail::to($request->email)->send(new OtpMail($otp)); //send otp
        
        Mail::to($request->email)->send(new OtpMail($otp ,$otp_data['type']));


        return redirect()->route('otp.form')->with('success','OTP Sent Successfully');  //create a blade for otp input

    }

    public function reSend(){
        // check session in data
        if(!session()->has('otp_data')){
            return redirect()->route('register');
        }
        
        // variable in session data
        $otp_data = session('otp_data');

        // check limit
        if($otp_data['resend_count'] >= 3){
            session()->forget('otp_data');

            return back()->withErrors(['otp'=>'Resend limit reached. please try again later']); //with error limit reached
        }
        
        $otp = rand(100000,999999);
        $otp_data['resend_count']++;
        $otp_data['otp'] = $otp;
        $otp_data['expire_at'] = now()->addMinutes(5);
        
        session(['otp_data' => $otp_data]);

        Mail::to($otp_data['email'])->send(new OtpMail($otp ,$otp_data['type']));

        return back()->with('success','OTP re-sent successfully');
    }
        
    public function verifyOtp(Request $request){
        // from otp blade to come then verify otp
        $request->validate([
            'otp'=> 'required|digits:6'
        ]);
        if(!session()->has('register_data') || !session()->has('otp_data')){
            return redirect()->route('register');
        }

        $registerdata = session('register_data'); //session to data insert in this var
        $otp_data = session('otp_data');
        
        if(now()->greaterThan($otp_data['expire_at']) ||
                $request->otp != $otp_data['otp'] ||
                $otp_data['type'] != 'register'
        )
        {
            return back()->withErrors(['error'=>'Invalid OTP or expired OTP']);
        }
        $user = User::create([
            'name'=>$registerdata['name'],
            'email'=>$registerdata['email'],
            'password'=>bcrypt($registerdata['password']),
            'role'=>$registerdata['role'],
        ]);

        session()->forget(['register_data','otp_data']);

        return redirect()->route('login')->with('success','Registration successfull. Please Login.');
    }

    public function loginCheck(Request $request){
        $credential = $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        if(Auth::attempt($credential)){

            return redirect()->route('dashboard')->with('success','Logged In');
        }else{
            return back()->withErrors(['credentials'=>'Check Email & Password correct ?']);
        }

    }
    public function logout(){
        Auth::logout();

        if(!Auth::check()){
            return redirect()->route('login')->with('success','Logout Successfully');
        }
    }


    public function userUpdate(Request $request, $id){
        // dd(session()->all());
        
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $id,
            'designation' => 'required|max:20',
            'mobile' => 'required|digits:10'
        ]);
        
        session()->forget('update_userData'); //clear prev
        
        
        $otp = rand(100000,999999);  //otp Generate
        session([
            'update_userData' => [
                'id'=>$id,
                'name'=>$request->name,
                'email'=>$request->email,
                'designation'=>$request->designation,
                'mobile'=>$request->mobile,
                // 'otp'=>$otp,
            ]
        ]);

        session([
            'otp_data'=>[
                'type'=>'update',
                'email'=>$request->email,
                'otp'=>$otp,
                'expire_at'=>now()->addMinutes(5),
                'resend_count'=>0,
            ]
        ]);

        $otp_data = session('otp_data');
        
        // Mail::to($req->email)->send(new OtpMail($otp)); // send mail  
        Mail::to($request->email)->send(new OtpMail($otp ,$otp_data['type']));

        return redirect()->route('userupdate.otppage')->with('success','Otp sent successfully');
    }
    public function userupdateOtpVerify(Request $request){

        $request->validate([
            'otp'=>'required|digits:6',
        ]);
        
        if(!session()->has('update_userData') || !session()->has('otp_data')){
            return redirect()->route('dashboard');
        }

        $update_data = session('update_userData');
        $otp_data = session('otp_data');
        
        if(now()->greaterThan($otp_data['expire_at']) ||
            $request->otp != $otp_data['otp'] ||
            $otp_data['type'] != 'update'
        ){
            return back()->withErrors(['error'=>'OTP Expired or Invalid']);
        }
        
        $user = User::find($update_data['id']);
        
        $user->update([
            'name'=>$update_data['name'],
            'email'=>$update_data['email'],
            'designation'=>$update_data['designation'],
            'mobile'=>$update_data['mobile'],
        ]);
        // $user->save();
        session()->forget(['update_userData','otp_data']);
        
        return redirect()->route('dashboard')->with('success','Update successfully');
    }

    public function updateProfile(Request $request){
        //validate img
        $request->validate([
            'profile_img' => 'required|image|max:5120',
        ]);

        //find user
        $user = User::find(auth()->user()->id);
        
        //fileName create for unique
        $fileName = time() . "_" . $request->file('profile_img')->getClientOriginalName();
        
        if(($user->profile_img && file_exists(public_path('storage/',$user->profile_img)))){
            $oldPath = public_path('storage/' . $user->profile_img);
            unlink($oldPath);
        }

        $path = $request->file('profile_img')->storeAs('images',$fileName, 'public');
        
        $user->update([
            'profile_img'=>$path,
        ]);
        
        return redirect()->route('dashboard');
    }

    public function changePass(Request $req, $id){
        $req->validate([
            'oldpassword'=>'required',
            'password' => 'required|confirmed|min:6'
        ]);

        $user = User::find($id);

        if(Hash::check($req->oldpassword, $user->password)){
            $user->update([
                'password' => Hash::make($req->password),
            ]);

            return back()->with('success','password changed successfully!');
        }
        else{
            return back()->with(['oldpassword'=>'Old password is incorrect']);
        }
    }

    public function forgetpw(Request $request){
        $request->validate([
            'email'=>'required|email|exists:users,email'
        ],
        [
            'email.exists'=>'This email is not registered with us'
        ]);

        
        $otp = rand(100000,999999);
        session([
            'forget_data'=>[
                'email'=>$request->email,
            ]
        ]);
        session([
            'otp_data'=>[
                'type'=>'forget',
                'email'=>$request->email,
                'otp'=>$otp,
                'expire_at'=>now()->addMinutes(5),
                'resend_count'=>1,
            ]
        ]);
        $otp_data = session('otp_data');
        
        Mail::to($request->email)->send(new OtpMail($otp,$otp_data['type']));
        
        return redirect()->route('forgetpw_otppage')->with('success','Otp sent successfully');
    }

    public function forgetpwotp(Request $request){
        $request->validate([
            'password'=>'required|min:6',
            'otp'=>'required|digits:6',
        ]);

        if(!session()->has('forget_data') || !session()->has('otp_data')){
            return redirect()->route('resetpw');
        }
        $forget_data = session('forget_data');
        $otp_data = session('otp_data');

        if($otp_data['otp'] != $request->otp ||
            now()->greaterThan($otp_data['expire_at']) ||
            $otp_data['type'] !== 'forget'
        ){
            return back()->withErrors([
                'otp'=>'Expired or invalid OTP',
            ]);
        } 
        $pw = Hash::make($request->password);

        $user = User::where('email',$forget_data['email'])->update([
            'password'=>$pw,
        ]);

        session()->forget(['forgetdata','otp_data']);

        return redirect()->route('login')->with('success','password changed successfully');

    }
}
