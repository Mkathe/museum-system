@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Add Museum</h1>

        <form action="{{ route('museums.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Museum Name</label>
                <input type="text"
                       name="name"
                       id="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}"
                       required>

                @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">
                Save
            </button>

            <a href="{{ route('museums.index') }}" class="btn btn-secondary">
                Back
            </a>
        </form>
    </div>
@endsection
