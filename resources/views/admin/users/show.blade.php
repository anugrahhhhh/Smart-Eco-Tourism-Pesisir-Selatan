@extends('layouts.admin')

@section('title', 'User Details')
@section('page-title', 'User Details')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-person-circle me-2"></i>
                    User Profile
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Full Name:</div>
                    <div class="col-md-9">{{ $user->name }}</div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Email Address:</div>
                    <div class="col-md-9">{{ $user->email }}</div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Role:</div>
                    <div class="col-md-9">
                        @php $primaryRole = $user->getRole(); @endphp
                        @if($primaryRole == 'admin')
                            <span class="badge bg-danger">
                                <i class="bi bi-shield-fill me-1"></i>
                                Admin
                            </span>
                        @elseif($primaryRole == 'tourist')
                            <span class="badge bg-info">
                                <i class="bi bi-person-fill me-1"></i>
                                Tourist
                            </span>
                        @else
                            <span class="badge bg-warning">
                                <i class="bi bi-people-fill me-1"></i>
                                Stakeholder
                            </span>
                        @endif
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Phone Number:</div>
                    <div class="col-md-9">{{ $user->phone ?? '-' }}</div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Address:</div>
                    <div class="col-md-9">{{ $user->address ?? '-' }}</div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Registered Date:</div>
                    <div class="col-md-9">{{ $user->created_at->format('l, d F Y - H:i') }}</div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Last Updated:</div>
                    <div class="col-md-9">{{ $user->updated_at->format('l, d F Y - H:i') }}</div>
                </div>
                
                <hr class="my-4">
                
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-2"></i>
                        Edit User
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>
                        Back to List
                    </a>
                    @if($user->id !== auth()->id())
                        <form action="{{ route('admin.users.destroy', $user->id) }}" 
                              method="POST" 
                              class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete this user?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash me-2"></i>
                                Delete User
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-activity me-2"></i>
                    Account Status
                </h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    @if($user->avatar)
                        <img src="{{ $user->getAvatarUrl() }}" 
                             alt="Avatar" 
                             class="rounded-circle border border-3 border-primary shadow-sm" 
                             style="width: 100px; height: 100px; object-fit: cover;">
                    @else
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center"
                             style="width: 100px; height: 100px; font-size: 3rem; font-weight: bold;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                </div>
                
                <div class="mb-3">
                    <label class="small text-muted">Account Status</label>
                    <div>
                        <span class="badge bg-success">
                            <i class="bi bi-check-circle me-1"></i>
                            Active
                        </span>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="small text-muted">User ID</label>
                    <div><code>{{ $user->id }}</code></div>
                </div>
                
                <div class="mb-3">
                    <label class="small text-muted">Member Since</label>
                    <div>{{ $user->created_at->diffForHumans() }}</div>
                </div>
                
                @if($user->id === auth()->id())
                    <div class="alert alert-info mt-3 mb-0">
                        <i class="bi bi-star-fill me-2"></i>
                        <strong>This is you!</strong>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection