@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Budgets</h1>

    <a href="{{ route('budgets.create') }}" class="btn btn-primary mb-3">Add Budget</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Budget Name</th>
                <th>Limit</th>
                <th>Category</th>
                <th width="180px">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($budgets as $budget)
            <tr>
                <td>{{ $budget->id }}</td>
                <td>{{ $budget->name }}</td>
                <td>₱{{ number_format($budget->limit, 2) }}</td>
                <td>{{ $budget->category->name ?? 'N/A' }}</td>

                <td>
                    <a href="{{ route('budgets.edit', $budget->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('budgets.destroy', $budget->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button onclick="return confirm('Are you sure?')" 
                                class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>
</div>
@endsection
