@extends('dashboard.dblayout')
@section('dbtitle')
My Jobs
@endsection


@section('dbcontent')
<div class="col-12">
    <div class="card shadow-lg border-0 mb-4">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">💼 My Posted Jobs</h4>
            <a href="{{ route('jobs.create') }}" class="btn btn-success">
                <i class="fas fa-plus me-1"></i> Post a New Job
            </a>
        </div>

        <div class="card-body p-3">

            <div class="table-responsive">
                <table class="table table-hover table-striped mt-0 mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Job Title & Info</th>
                            <th>Applicants</th>
                            <th>Date Posted</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($jobs as $job)
                        <tr>
                            <td class="align-middle">
                                <strong>{{ $job->job_title }}</strong>
                                <br>
                                <small class="text-muted">
                                    <i class="fas fa-map-marker-alt me-1"></i> {{ $job->city }}
                                    • <i class="fas fa-clock me-1"></i> {{ $job->type }}
                                </small>
                            </td>

                            <td class="align-middle text-center">
                                <a href="{{route('applicants',$job->id)}}"
                                    class="badge bg-secondary p-2 fs-6 nav-link">{{$job->jobapplication_count}}</a>
                            </td>

                            <td class="align-middle">
                                {{ $job->created_at->format('d M Y') }}
                            </td>

                            <td class="align-middle text-nowrap">
                                <a class="btn btn-sm btn-outline-info me-1" href="{{ route('jobs.show', $job->id) }}"
                                    title="View Job">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a class="btn btn-sm btn-warning me-1" href="{{ route('jobs.edit', $job->id) }}"
                                    title="Update Job">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{route('jobs.destroy',$job->id)}}" method="POST" class="d-inline">
                                    @csrf
                                    @method('delete')
                                    <button class="btn btn-sm btn-danger" title="Delete Job"
                                        onclick="return confirm('Are you sure you want to delete this job post?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            <!-- {{-- $jobs->links() --}} -->

        </div>
    </div>
</div>
@endsection