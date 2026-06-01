@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div></div>

            <h1 class="fw-bold mb-0">Exhibitions</h1>

            @auth
            <a href="{{ route('museums.create') }}" class="btn btn-primary">
                Add Exhibition
            </a>
            @endauth
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('exhibitions.index') }}" method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-6">
                    <select name="museum_id" class="form-control">
                        <option value="">All Museums</option>

                        @foreach($museums as $museum)
                            <option value="{{ $museum->id }}"
                                {{ request('museum_id') == $museum->id ? 'selected' : '' }}>
                                {{ $museum->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <button type="submit" class="btn btn-info">
                        Filter
                    </button>

                    <a href="{{ route('exhibitions.index') }}" class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        <table class="table table-bordered">
            <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Date</th>
                <th>Museum</th>
                <th width="220">Actions</th>
            </tr>
            </thead>

            <tbody>
            @foreach($exhibitions as $exhibition)
                <tr>
                    <td>{{ $exhibition->title }}</td>
                    <td>{{ $exhibition->description }}</td>
                    <td>{{ $exhibition->date }}</td>
                    <td>{{ $exhibition->museum->name }}</td>
                    <td>
                        @auth
                        <a href="{{ route('exhibitions.edit', $exhibition->id) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('exhibitions.destroy', $exhibition->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to delete this exhibition?')">
                                Delete
                            </button>
                        </form>
                        @else
                            <span class="text-muted">Login required</span>
                        @endauth
                    </td>
                </tr>
            @endforeach

            @if($exhibitions->isEmpty())
                <tr>
                    <td colspan="5" class="text-center">
                        No exhibitions found.
                    </td>
                </tr>
            @endif
            </tbody>
        </table>
    </div>
@endsection
