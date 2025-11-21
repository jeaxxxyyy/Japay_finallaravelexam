@extends('layouts.app')

@section('content')
<div class="text-center">
    <h1 class="fw-bold">Welcome to Budgetwise</h1>
    <p class="lead">Track your expenses and manage your budget efficiently.</p>
</div>

<div class="row mt-4">

    <div class="col-md-4">
        <div class="card text-bg-primary shadow p-3">
            <h4>Total Budget</h4>
            <h2>${{ number_format($totalBudget, 2) }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-bg-danger shadow p-3">
            <h4>Total Expenses</h4>
            <h2>${{ number_format($totalExpenses, 2) }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-bg-success shadow p-3">
            <h4>Remaining Budget</h4>
            <h2>${{ number_format($remainingBudget, 2) }}</h2>
        </div>
    </div>

</div>
@endsection
