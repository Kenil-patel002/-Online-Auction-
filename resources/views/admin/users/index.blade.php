@extends('admin.layout.app')

@section('content')

<div class="container-fluid py-3">

    {{-- Page Heading --}}
   <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">

    <h3 class="fw-bold mb-2 mb-md-0">👤 All Users</h3>

    <div class="d-flex align-items-center gap-2">

        {{-- Total Count --}}
        <span class="badge bg-primary fs-6">
            Total Users: {{ $users->count() }}
        </span>

        {{-- Create Button --}}
        <a href="{{ route('admin.users.create') }}"
           class="btn btn-dark rounded-3 shadow-sm">
            + Create User
        </a>

    </div>
</div>

    {{-- Users Card --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body">

            {{-- Responsive Table --}}
            <div class="table-responsive">

                <table class="table align-middle table-hover mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>#ID</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Joined</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($users as $user)
                        <tr>

                            <td>
                                <span class="fw-semibold">#{{ $user->id }}</span>
                            </td>

                            {{-- Name + Avatar --}}
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-secondary text-white d-flex justify-content-center align-items-center"
                                         style="width:40px;height:40px;">
                                        {{ strtoupper(substr($user->name,0,1)) }}
                                    </div>

                                    <div>
                                        <span class="fw-semibold">{{ $user->name }}</span>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $user->email }}</td>

                            <td>
                                {{ $user->created_at->format('d M Y') }}
                            </td>

                            <td>
                                <span class="badge bg-success">
                                    Active
                                </span>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                No users found.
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
