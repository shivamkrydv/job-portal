@extends('dashboard.dblayout')

@section('dbtitle')
    {{ $company->company_name }}
@endsection

@section('dbcontent')
<div class="container-fluid">

    <h4 class="mb-4 text-white">Edit Company Profile</h4>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('company.update', $company->id) }}"
                  method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- Company Name --}}
                <div class="mb-3">
                    <label class="form-label">Company Name</label>
                    <input type="text"
                           name="company_name"
                           class="form-control"
                           value="{{ old('company_name', $company->company_name) }}"
                           required>
                </div>

                {{-- Website --}}
                <div class="mb-3">
                    <label class="form-label">Website</label>
                    <input type="text"
                           name="company_web"
                           class="form-control"
                           value="{{ old('company_web', $company->website) }}">
                </div>

                {{-- Location --}}
                <div class="mb-3">
                    <label class="form-label">Location</label>
                    <input type="text"
                           name="company_location"
                           class="form-control"
                           value="{{ old('company_location', $company->location) }}">
                </div>

                {{-- Description --}}
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="company_desc"
                              class="form-control"
                              rows="4">{{ old('company_desc', $company->description) }}</textarea>
                </div>

                {{-- Logo --}}
                <div class="mb-3">
                    <label class="form-label">Company Logo</label>

                    @if($company->logo)
                        <div class="mb-2">
                            <img id="company_logo_prev" src="{{ asset('storage/'.$company->logo) }}"
                                 width="100"
                                 class="rounded">
                        </div>
                    @endif
                    <input type="file" accept="image/*" onChange="document.querySelector('#company_logo_prev').src=window.URL.createObjectURL(this.files[0])" name="company_logo" class="form-control">
                                                                    
                    @error('file')
                        <div class="text-danger">
                            {{$message}}
                        </div>
                    @enderror
                </div>

                {{-- Submit --}}
                <div class="text-end">
                    <button type="submit" class="btn btn-primary">
                        Update Company
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
