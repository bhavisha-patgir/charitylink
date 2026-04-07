@extends('layouts.admin')

@section('page_title', 'User Management')

@section('content')
<div class="mb-5 soul-reveal">
    <div class="d-flex align-items-center gap-3 mb-2">
        <div class="bg-soul-lavender p-2 rounded-3 text-primary">
            <i class="fas fa-users-gear fs-4"></i>
        </div>
        <div>
            <h3 class="fw-800 mb-0 ls-tight">Registry Oversight</h3>
            <p class="text-soul-muted small fw-500 mb-0">Manage the identities and access levels of all platform participants.</p>
        </div>
    </div>
</div>

<!-- Role Filters -->
<div class="soul-card p-2 mb-5 border-0">
    <div class="nav nav-pills nav-fill gap-2">
        <a class="nav-link rounded-pill py-2 {{ request('role') == '' ? 'active bg-soul-coral shadow-sm' : 'text-soul-muted' }}" href="{{ route('admin.users') }}">
            <span class="small fw-800 text-uppercase ls-1">All Roles</span>
        </a>
        <a class="nav-link rounded-pill py-2 {{ request('role') == 'donor' ? 'active bg-soul-coral shadow-sm' : 'text-soul-muted' }}" href="{{ route('admin.users', ['role' => 'donor']) }}">
            <span class="small fw-800 text-uppercase ls-1">Donors</span>
        </a>
        <a class="nav-link rounded-pill py-2 {{ request('role') == 'ngo' ? 'active bg-soul-coral shadow-sm' : 'text-soul-muted' }}" href="{{ route('admin.users', ['role' => 'ngo']) }}">
            <span class="small fw-800 text-uppercase ls-1">NGOs</span>
        </a>
        <a class="nav-link rounded-pill py-2 {{ request('role') == 'volunteer' ? 'active bg-soul-coral shadow-sm' : 'text-soul-muted' }}" href="{{ route('admin.users', ['role' => 'volunteer']) }}">
            <span class="small fw-800 text-uppercase ls-1">Volunteers</span>
        </a>
        <a class="nav-link rounded-pill py-2 {{ request('role') == 'admin' ? 'active bg-soul-coral shadow-sm' : 'text-soul-muted' }}" href="{{ route('admin.users', ['role' => 'admin']) }}">
            <span class="small fw-800 text-uppercase ls-1">Admins</span>
        </a>
    </div>
</div>

<!-- User Table Content -->
<div class="soul-card overflow-hidden border-0">
    <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-soul-beige bg-opacity-30">
        <div class="search-box">
             <form action="{{ route('admin.users') }}" method="GET">
                 <input type="hidden" name="role" value="{{ request('role') }}">
                 <div class="input-group" style="width: 300px;">
                    <span class="input-group-text bg-white border-0 ps-3 pe-0"><i class="fas fa-search text-soul-muted small"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm border-0 bg-white py-2" placeholder="Search for a heart...">
                 </div>
             </form>
        </div>
        <div class="text-soul-muted small fw-600">
            Showing <span class="text-soul-deep fw-800">{{ $users->count() }}</span> Identities
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="bg-soul-beige bg-opacity-10">
                <tr>
                    <th class="ps-4 text-soul-muted small fw-700 text-uppercase ls-1">Identity Details</th>
                    <th class="text-soul-muted small fw-700 text-uppercase ls-1">Divine Role</th>
                    <th class="text-soul-muted small fw-700 text-uppercase ls-1">Joined Sanctuary</th>
                    <th class="text-soul-muted small fw-700 text-uppercase ls-1">Current State</th>
                    <th class="text-end pe-4 text-soul-muted small fw-700 text-uppercase ls-1">Authority</th>
                </tr>
            </thead>
            <tbody class="border-top-0">
                @forelse($users as $user)
                <tr class="hover-bg-soul-peach transition-all">
                    <td class="ps-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="position-relative">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background={{ $user->role == 'ngo' ? 'FFF0ED' : 'F3EDFF' }}&color={{ $user->role == 'ngo' ? 'FF8E7E' : '6C8AE4' }}" class="rounded-circle shadow-sm border p-1 bg-white" width="45">
                                <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-2 border-white rounded-circle"></span>
                            </div>
                            <div>
                                <div class="fw-800 text-soul-deep lh-1 mb-1">{{ $user->name }}</div>
                                <div class="small text-soul-muted fw-500">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge {{ $user->role == 'ngo' ? 'bg-soul-peach text-soul-coral' : 'bg-soul-lavender text-primary' }} rounded-pill px-3 py-2 fw-700 text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td><small class="text-soul-muted fw-600">{{ $user->created_at ? $user->created_at->format('M d, Y') : 'N/A' }}</small></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-{{ $user->status == 'active' ? 'success' : 'danger' }} bg-opacity-10 text-{{ $user->status == 'active' ? 'success' : 'danger' }} rounded-circle p-1" style="width: 8px; height: 8px;"></div>
                            <span class="small fw-700 text-{{ $user->status == 'active' ? 'success' : 'danger' }}">
                                {{ ucfirst($user->status) }}
                            </span>
                        </div>
                    </td>
                    <td class="text-end pe-4">
                        @if($user->id !== Auth::id())
                            <div class="dropdown">
                                <button class="btn btn-soul-icon shadow-none" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-h small"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 rounded-4 mt-2">
                                    <li><a class="dropdown-item rounded-3 p-2 small fw-600" href="#"><i class="fas fa-eye me-2 opacity-50"></i> View Records</a></li>
                                    <li><hr class="dropdown-divider opacity-50"></li>
                                    <li>
                                        <form action="{{ route('admin.users.toggle', $user) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="dropdown-item rounded-3 p-2 small fw-700 {{ $user->status == 'active' ? 'text-danger' : 'text-success' }}">
                                                <i class="fas {{ $user->status == 'active' ? 'fa-ban' : 'fa-check-circle' }} me-2 opacity-50"></i>
                                                {{ $user->status == 'active' ? 'Deactivate Soul' : 'Activate Soul' }}
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @else
                            <span class="badge bg-soul-beige text-soul-muted rounded-pill px-3 py-2 fw-800" style="font-size: 0.65rem;">YOU</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <div class="opacity-30 mb-3"><i class="fas fa-search fs-1"></i></div>
                        <p class="text-soul-muted fw-600">No souls found matching your search.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-top bg-soul-beige bg-opacity-20">
        {{ $users->links() }}
    </div>
</div>

<style>
.fw-800 { font-weight: 800; }
.ls-1 { letter-spacing: 1px; }
.hover-bg-soul-peach:hover { background-color: var(--soul-peach); }
.transition-all { transition: all 0.3s ease; }
.nav-pills .nav-link { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
</style>
@endsection
