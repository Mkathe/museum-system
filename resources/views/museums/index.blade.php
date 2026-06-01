@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div></div>

            <h1 class="fw-bold mb-0">Museums</h1>

            @auth
                <a href="{{ route('museums.create') }}" class="btn btn-primary mb-3">
                    Add Museum
                </a>
            @endauth
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered">
            <thead>
            <tr>
                <th>ID</th>
                <th>Museum Name</th>
                <th width="220">Actions</th>
            </tr>
            </thead>

            <tbody>
            @foreach($museums as $museum)
                <tr>
                    <td>{{ $museum->id }}</td>
                    <td>{{ $museum->name }}</td>
                    <td>
                        @auth
                        <a href="{{ route('museums.edit', $museum->id) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('museums.destroy', $museum->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to delete this museum?')">
                                Delete
                            </button>
                        </form>
                        @else
                            <span class="text-muted">Login required</span>
                        @endauth
                    </td>
                </tr>
            @endforeach

            @if($museums->isEmpty())
                <tr>
                    <td colspan="3" class="text-center">
                        No museums found.
                    </td>
                </tr>
            @endif
            </tbody>
        </table>
    </div>
@endsection
