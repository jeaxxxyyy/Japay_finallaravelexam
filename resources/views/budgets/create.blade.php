@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Add New Budget</h1>

    <form action="{{ route('budgets.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Budget Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Budget Limit (₱)</label>
            <input type="number" name="limit" step="0.01" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Select Category</label>
            <select name="category_id" class="form-select" required>
                <option value="">-- Select Category --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-success">Create Budget</button>
        <a href="{{ route('budgets.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
