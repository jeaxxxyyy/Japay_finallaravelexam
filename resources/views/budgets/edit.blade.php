@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Budget</h1>

    <form action="{{ route('budgets.update', $budget->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Budget Name</label>
            <input type="text" name="name" class="form-control" value="{{ $budget->name }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Budget Limit (₱)</label>
            <input type="number" step="0.01" name="limit" value="{{ $budget->limit }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Select Category</label>
            <select name="category_id" class="form-select" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" 
                        {{ $budget->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary">Update Budget</button>
        <a href="{{ route('budgets.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
