<?php

namespace App\Http\Controllers;
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;


class jobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jobs = Job::orderBy('id','desc')->get();
        return view('browsejob',compact('jobs'));
    }

    public function myJob()
    {
        $jobs = Job::orderBy('id','desc')->where('company_id',auth()->user()->company->id)
            ->withCount('jobapplication')
            ->get();
        

        return view('dashboard.myjobs',compact('jobs'));
        // return $jobs;
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(auth()->user()->role == 'user'){
            abort(403,'This page is for employers');
        }
        return view('dashboard.jobadd');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $req)
    {
        
        $req->validate([
            'job_title'=>'required',
            'city'=>'required',
            'desc'=>'required',
            'role'=>'required',
            'category'=>'required',
        ]);

        Job::create([
            'company_id'=>auth()->user()->company->id,
            'job_title'=>$req->job_title,
            'city'=>$req->city,
            'description'=>$req->desc,
            'role'=>$req->role,
            'category'=>$req->category,
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);

        return redirect()->route('jobs.create')->with('success','Job added !');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $jobs = Job::findorfail($id);
        return view('jobs',compact('jobs'));
    }

    public function searchJob(Request $req){
        if(empty($req->search)){
            $jobs = Job::where('city','like',"%$req->city%")->get();
        }else if(empty($req->city)){
            $jobs = Job::where('job_title','like',"%$req->search%")->get();
        }else{
            $jobs = Job::where('job_title','like',"%$req->search%")->where('city','like',"%$req->city%")->get();
        }

        return view('browsejob',compact('jobs'))->with(['search'=>$req->search,'city'=>$req->city]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $job = Job::findOrFail($id);
        $user = auth()->user();

        
        if($user->role === 'admin' || ($user->company && $job->company_id == $user->company->id)){ //employer and is own company then update
            $jobs = Job::where('id',$id)->get(); // findorfail is more better compare to find in if no exist give error findorfail in say not found
            return view('dashboard.updatejobs',compact('jobs'));
        }

        
        abort(403,'You are not allowed to edit this job');


    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $req, string $id)
    {
        $req->validate([
            'job_title'=>'required',
            'city'=>'required',
            'desc'=>'required',
            'typejob'=>'required',  //this in migration role
            'category'=>'required',  //this in migration role
        ]);
        
        Job::where('id',$id)->update([
            'job_title'=>$req->job_title,
            
            'city'=>$req->city,
            'description'=>$req->desc,
            'role'=>$req->typejob,
            'category'=>$req->category,

        ]);

        return redirect()->route('jobs.index');

    }

    public function category($category){
        $jobs = Job::where('category', $category)->latest()->get();

        return view('jobcategory', compact('jobs', 'category'));
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $job = Job::findOrFail($id);

        if(auth()->user()->role != 'employer')

        if(Auth()->user()->company->id === $job->company_id){
            $jobs = Job::find($id)->delete();
            return redirect()->route('my.jobs');         
        }else{
            abort(403,"You are not allowed to delete this job");
        }

    
    }
}
