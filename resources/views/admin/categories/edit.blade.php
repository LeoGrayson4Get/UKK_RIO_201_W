@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">Edit Kategori</h3>

    <form action="{{ route('categories.update', $category->category_id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="category_name" class="form-label">Nama Kategori</label>
            <input type="text" name="category_name" value="{{ old('category_name', $category->category_name) }}" class="form-control" required>
            @error('category_name') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection