@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Add Exhibition</h1>

        <form action="{{ route('exhibitions.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="title" class="form-label">Exhibition Title</label>
                <input type="text"
                       name="title"
                       id="title"
                       class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title') }}"
                       required>

                @error('title')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description"
                          id="description"
                          class="form-control @error('description') is-invalid @enderror"
                          rows="4"
                          required>{{ old('description') }}</textarea>

                @error('description')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="date" class="form-label">Date</label>
                <input type="date"
                       name="date"
                       id="date"
                       class="form-control @error('date') is-invalid @enderror"
                       value="{{ old('date') }}"
                       required>

                @error('date')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="museum_id" class="form-label">Museum</label>
                <select name="museum_id"
                        id="museum_id"
                        class="form-control @error('museum_id') is-invalid @enderror"
                        required>
                    <option value="">Select Museum</option>

                    @foreach($museums as $museum)
                        <option value="{{ $museum->id }}"
                            {{ old('museum_id') == $museum->id ? 'selected' : '' }}>
                            {{ $museum->name }}
                        </option>
                    @endforeach
                </select>

                @error('museum_id')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">
                Save
            </button>

            <a href="{{ route('exhibitions.index') }}" class="btn btn-secondary">
                Back
            </a>
        </form>
    </div>
@endsection
