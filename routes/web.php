<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\jobController;
use App\Http\Controllers\userController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\JobApplicationController;


Route::get('/', function () {
    return view('home');

})->name('home');

Route::get('about',function(){
    return view('about_portal');
})->name('about.portal');

Route::get('dashboard', function () {
    return view('dashboard.dashboard');
})->name('dashboard')->middleware('auth');

Route::get('contact-us', function () {
    return view('contact');
})->name('contact');




Route::resource('jobs',jobController::class);
Route::get('search',[jobController::class,'searchJob'])->name('search.job');

Route::get('myjob',[jobController::class,'myJob'])->name('my.job')->middleware('auth');
Route::get('/jobs/category/{category}', [JobController::class, 'category'])
    ->name('jobs.category');


Route::middleware('guest')->group(function () {
    Route::get('register',function(){
        return view('register');
    })->name('register');

    Route::get('login',function(){
        return view('login');
    })->name('login');

    Route::post('register/enter-otp',[userController::class,'registerSave'])->name('register.save');

    Route::get('register/enter-otp', function(){
        if(!session()->has('register_data')){ //if session has no register_data then go registerpage 
            return redirect()->route('register');
        }
            return view('otp-verify.otpVerify');
        })->name('otp.form');
            
    
            
    Route::post('register/verifyuser',[userController::class,'verifyOtp'])->name('verify.user');

    Route::get('reset-password',function(){
        return view('forgetpw');
    })->name('resetpw');    
    Route::post('reset-password',[userController::class,'forgetpw'])->name('forgetpw');

    Route::get('reset-password/enter-otp',function(){
        if(!session()->has('forget_data')){
            
            return redirect()->route('login');
        }
        return view('otp-verify.forgetpw_otppage');
    })->name('forgetpw_otppage');
    Route::post('reset-password/otpverify',[userController::class,'forgetpwOtp'])->name('forgetpwotp');

});

Route::get('/enter-otp/resend',[userController::class,'reSend'])->name('resend.otp');


Route::post('login',[userController::class,'loginCheck'])->name('loginCheck');

Route::middleware('auth')->group(function () {
    // users list 
    Route::get('users',[userController::class,'index'])->name('users.index');

    Route::get('logout',[userController::class,'logout'])->name('logout');
    
    Route::post('/userupdate/otp-verify', [userController::class,'userupdateOtpVerify'])->name('userupdate.otpverify');
    Route::post('userupdate/{id}',[userController::class,'userUpdate'])->name('userupdate');
    
    Route::get('userupdate/otpverify',function(){
        if(!session()->has('update_userData')){
            return redirect()->route('dashboard');
        }
        return view('otp-verify.userupdate_otp');
    })->name('userupdate.otppage');

    Route::post('changepass/{id}',[userController::class,'changePass'])->name('changepass');
    
    Route::post('updateprofile/image',[userController::class,'updateProfile'])->name('update.profile');
    
    // jobApplicationcontroller
    Route::get('jobapplication/{id}', [JobApplicationController::class,'show'])->name('jobapplication');
    Route::post('jobapply/{id}', [JobApplicationController::class,'store'])->name('jobapply');

    //CompanyController
    Route::resource('company', CompanyController::class);
    
    Route::get('jobapplied',[JobApplicationController::class,'appliedjob'])->name('jobapplied');
    
    Route::get('myjobs/application/{id}',[JobApplicationController::class,'applicants'])->name('applicants');
    
    Route::post('myjobs/application/status/{id}' , [JobApplicationController::class,'actionApplication'])->name('action.application');
});


// Route::get('/jobentry',function(){
//     return view('jobinsert');
// });

// Route::get('/jobsearch',[jobController::class,'jobsearch'])->name('job.search');

// Route::post('/jobinsert',[jobController::class, 'insertJob'])->name('insert.job');



