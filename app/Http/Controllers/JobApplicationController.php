<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\app_actionMail;
use App\Models\user;
use App\Models\Job;
use App\Models\JobApplication;

class JobApplicationController extends Controller
{
    public function show($id){
        $job = Job::find($id);
        return view('jobapplicationform',compact('job'));
    }
    
    public function store(Request $request, string $jobid){
        $request->validate([
            'resume'=>'required|mimes:pdf',
            'cover_letter'=>'nullable|string',
        ]);
        
        $alreadyApplied = JobApplication::where('job_id',$jobid)->where('user_id',auth()->id())->exists();
        
        if($alreadyApplied){
            return redirect()->route('jobs.index')->with('success','Already applied job');
        }
        
        if($request->hasfile('resume')){
            $fileName = time() ."_". $request->file('resume')->getClientOriginalName();

            $path = $request->file('resume')->storeAs('resumes',$fileName,'public');


        }

        
        $application = JobApplication::create([
            'job_id'=>$jobid,
            'user_id'=>Auth::user()->id,
            'resume' => $path,
            'cover_letter'=>$request->cover_letter ?? null,
        ]);

        if($application){
            return redirect()->route('jobs.index')->with('success','Applied Successfully');
        }

    }



    public function appliedjob(){
        $applied = JobApplication::where('user_id',Auth::user()->id)->with('job')->get();
        
        // return $applied;
        return view('dashboard.appliedjob',compact('applied'));
    }

    public function applicants($jobid){
        $applicants = JobApplication::where('job_id',$jobid)->with('user')->with('job')->get();

        // return $applicants;
        return view('dashboard.applicants',compact('applicants'));
    }

    public function actionApplication(Request $request, string $id){
        $request->validate([
            'status'=>'required|in:accepted,rejected'
        ]);

        $applicant = JobApplication::with('user')->findOrFail($id);
        
        $company = $applicant->job->company;  //company info
        $companyEmp = $applicant->job->company->user;  //company employer info


        $applicantEmail =  $applicant->user->email;  // applicant mail
        $applicant_message = $request->status;
        
        $company_detail = [
            'company_name' => $company->company_name,
            'company_web' => $company->website,
            'company_location'=>$company->location,
        ];
        $emp_detail = [
            'emp_name' => $companyEmp->name,
            'emp_email' => $companyEmp->email,
            'emp_mobile' => $companyEmp->mobile,
        ];

        // return $applicant->status;
    
        Mail::to($applicantEmail)->send(new app_actionMail($applicant_message,$company_detail,$emp_detail));

        $applicant->status = $request->status;
        $applicant->save();

        return back();
    }

}
