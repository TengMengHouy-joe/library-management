@extends('layouts.app')

@section('title', 'Add New Book')

@section('content')

    <div class="mb-4">
        <h2 class="fw-bold">Add New Book</h2>
        <p class="text-muted">Add a new book to your library collection.</p>
    </div>

    <div class="card shadow-sm">

        <div class="card-body p-4">

            <form action="{{ route('books.store') }}" method="POST">

                @csrf

                @include('books._form')

                <div class="d-flex justify-content-end gap-2 mt-4">

                    <a href="{{ route('books.index') }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-success">
                        Save Book
                    </button>

                </div>

            </form>

        </div>

    </div>

@endsection
