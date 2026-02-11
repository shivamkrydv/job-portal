@extends('dashboard.dblayout')

@section('dbtitle')
    Users List
@endsection

@section('dbcontent')
<div class="container-fluid py-3">

    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Users List</h5>
            <span class="badge bg-light text-dark">
                Total: {{ $users->count() }}
            </span>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Profile</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Designation</th>
                            <th>Mobile</th>
                            <th>Role</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    @if($user->profile_img)
                                        <img src="{{ asset('storage/'. $user->profile_img) }}"
                                             class="rounded-circle"
                                             width="45" height="45"
                                             style="object-fit: cover;">
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>

                                <td>
                                    <strong>{{ $user->name }}</strong>
                                </td>

                                <td class="text-muted">
                                    {{ $user->email }}
                                </td>

                                <td>
                                    {{ $user->designation ?? '-' }}
                                </td>

                                <td>
                                    {{ $user->mobile ?? '-' }}
                                </td>

                                <td>
                                    @if($user->role === 'admin')
                                        <span class="badge bg-danger">Admin</span>
                                    @elseif($user->role === 'employer')
                                        <span class="badge bg-warning text-dark">Employer</span>
                                    @else
                                        <span class="badge bg-success">User</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    No users found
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
