@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold">Admin Dashboard</h2>
        <p class="text-muted">System Overview and Management.</p>
    </div>
</div>

<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card text-center p-3">
            <h3 class="fw-bold text-primary">--</h3>
            <p>Total Users</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center p-3">
            <h3 class="fw-bold text-success">--</h3>
            <p>Donations</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center p-3">
            <h3 class="fw-bold text-warning">--</h3>
            <p>Volunteers</p>
        </div>
    </div>
</div>
@endsection
