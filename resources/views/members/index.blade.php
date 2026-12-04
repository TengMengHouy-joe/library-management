@extends('layouts.app')

@section('title', 'Members')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">Members</h2>
            <p class="text-muted mb-0">
                Manage registered library members.
            </p>
        </div>

    </div>


    <div class="card shadow-sm mb-4">

        <div class="card-body">

            <div class="d-flex align-items-center mb-3">

                <h5 class="mb-0">All Members</h5>

                <span class="badge bg-success ms-2">
                {{ $totalMembers }}
            </span>

            </div>


            <form method="GET" action="{{ route('members.index') }}">

                <div class="row g-2">

                    <div class="col-md-9">

                        <input
                            type="text"
                            name="q"
                            class="form-control"
                            placeholder="Search member name or code..."
                            value="{{ request('q') }}"
                        >

                    </div>

                    <div class="col-md-3 d-flex gap-2">

                        <button class="btn btn-success w-100">
                            Search
                        </button>

                        <a
                            href="{{ route('members.index') }}"
                            class="btn btn-outline-secondary"
                        >
                            Reset
                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>


    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Joined</th>
                    </tr>

                    </thead>

                    <tbody>

                    @forelse($members as $member)

                        <tr>

                            <td>
                                <span class="fw-semibold">
                                    {{ $member->member_code }}
                                </span>
                            </td>

                            <td>
                                {{ $member->full_name }}
                            </td>

                            <td>
                                {{ $member->email ?? '-' }}
                            </td>

                            <td>
                                {{ $member->phone ?? '-' }}
                            </td>

                            <td>
                                {{ $member->registration_date->format('d M Y') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                No members found.
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>


            <div class="d-flex justify-content-between align-items-center mt-3">

                <small class="text-muted">
                    Showing {{ $members->firstItem() ?? 0 }}
                    to {{ $members->lastItem() ?? 0 }}
                    of {{ $members->total() }} results
                </small>

                {{ $members->links() }}

            </div>

        </div>

    </div>

@endsection
