@extends('dashboard.dblayout')

@section('dbtitle')
    Companies List
@endsection

@section('dbcontent')
<div class="container-fluid py-3">

    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Companies List</h5>
            <span class="badge bg-light text-dark">
                Total: {{ $companies->count() }}
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Logo</th>
                            <th>Company Name</th>
                            <th>Website</th>
                            <th>Location</th>
                            <th>Created</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($companies as $company)
                            <tr>
                                <td>{{ $company->id }}</td>

                                <td>
                                    @if($company->logo)
                                        <img src="{{ asset('storage/'.$company->logo) }}"
                                             width="45" height="45"
                                             class="rounded-circle"
                                             style="object-fit: cover;">
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('company.show', $company->id) }}"
                                    class="fw-semibold text-decoration-none text-dark">
                                        {{ $company->company_name }}
                                    </a>
                                </td>


                                <td>
                                    @if($company->website)
                                    <a href="{{ $company->website }}" target="_blank">
                                        <!-- {{ Str::limit($company->company_web, 25) }} -->
                                        Web
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    {{ $company->location ?? '-' }}
                                </td>

                                <td class="text-muted">
                                    {{ $company->created_at
                                        ? $company->created_at->format('d M Y')
                                        : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    No companies found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
