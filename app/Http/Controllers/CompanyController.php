<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use Illminate\Http\Support\Facades\Auth;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $companies = Company::with('user')->get();

        return view('dashboard.admin.companies',compact('companies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(auth()->user()->company){
            return redirect()->route('company.show', auth()->user()->company);
        }else if(auth()->user()->role == 'user'){
            abort(403, 'Unauthorized action');
        }

        return view('dashboard.company.newCreate');
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'company_name'=>'required|string|max:30',
            'company_logo'=>'nullable|mimes:png,jpg,jpeg',
            'company_web'=>'nullable|string|max:255',
            'company_location'=>'nullable|string|max:255',
            'company_desc'=>'nullable|string'
        ]);

        $path = null;
    
        if($request->hasFile('company_logo')){
            $fileName =time() . "_" . $request->file('company_logo')->getClientOriginalName();

            $path = $request->file('company_logo')->storeAs('images',$fileName,'public');

        }

        
        Company::create([
            'user_id' => auth()->id(),
            'company_name'=>$request->company_name,
            'logo'=> $path,
            'website' => $request->company_web ?? null,
            'location' => $request->company_location ?? null,
            'description'=>$request->company_desc ?? null,

        ]);
        return redirect()->route('home');

    }

    /**
     * Display the specified resource.
     */
    public function show(Company $company)
    {   
        $company = Company::with('user')->with('jobs')->find($company->id);
        return view('dashboard.company.company',compact('company'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Company $company)
    {
        $company = Company::find($company->id);
        return view('dashboard.company.editCompany',compact('company'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Company $company)
    {
        $request->validate([
            'company_name'=>'required|string|max:255|',
            'company_web'=>'required|string',
            'company_location'=>'required|string',
            'company_desc'=>'required|string',
            'company_logo'=>'nullable|image|max:5120',

        ]);

        // if image not insert or then this var use
        $path = $company->logo;

        // $exists = file_exists(public_path('storage/' . $company->logo));
        if($request->hasFile('company_logo')){
            // original with uniqueName
            $fileName = time() . "_" . $request->file('company_logo')->getClientOriginalName(); 
            
            
            // if already have logo and logo
            if($company->logo && file_exists(public_path('storage/' . $company->logo))){
                $oldPath = public_path('storage/' . $company->logo);
                unlink($oldPath);
            }
            $path = $request->file('company_logo')->storeAs('images',$fileName,'public');
        }
        
        $company->update([
            
            'company_name'=>$request->company_name,
            'website'=>$request->company_web,
            'location'=>$request->company_location,
            'description'=>$request->company_desc,
            'logo'=>$path,
        ]);
        $company->save();

        return redirect()->route('company.show',$company->id);

        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Company $company)
    {
        //
    }
}
