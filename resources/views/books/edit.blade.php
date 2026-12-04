@extends('layouts.app')

@section('title', 'Edit Book')

@section('content')

    <div class="mb-4">
        <h2 class="fw-bold">Edit Book</h2>
        <p class="text-muted">Update book information.</p>
    </div>

    <div class="card shadow-sm">

        <div class="card-body p-4">

            <form
                action="{{ route('books.update', $book) }}"
                method="POST"
            >

                @csrf
                @method('PUT')

                @include('books._form', ['books' => $book])

                <div class="d-flex justify-content-end gap-2 mt-4">

                    <a href="{{ route('books.index') }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-success">
                        Update Book
                    </button>

                </div>

            </form>

        </div>

    </div>

@endsection
