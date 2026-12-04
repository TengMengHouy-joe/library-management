@extends('layouts.app')

@section('title', 'Books')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Books</h2>
            <p class="text-muted mb-0">Manage your library collection.</p>
        </div>

        <a href="{{ route('books.create') }}" class="btn btn-success">
            + Add Book
        </a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <div class="d-flex align-items-center mb-3">
                <h5 class="mb-0">All Books</h5>
                <span class="badge bg-success ms-2">
                {{ $totalBooks }}
            </span>
            </div>

            <form method="GET" action="{{ route('books.index') }}">
                <div class="row g-2">

                    <div class="col-md-6">
                        <input
                            type="text"
                            name="q"
                            class="form-control"
                            placeholder="Search title or author..."
                            value="{{ request('q') }}"
                        >
                    </div>

                    <div class="col-md-4">
                        <select name="category" class="form-select">
                            <option value="">All Categories</option>

                            @foreach($categories as $category)
                                <option
                                    value="{{ $category }}"
                                    @selected(request('category') == $category)
                                >
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button class="btn btn-success w-100">
                            Filter
                        </button>

                        <a href="{{ route('books.index') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                    <tr>
                        <th>ISBN</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Year</th>
                        <th>Copies</th>
                        <th>Shelf</th>
                        <th class="text-end">Actions</th>
                    </tr>
                    </thead>

                    <tbody>

                    @forelse($books as $b)

                        <tr>
                            <td>{{ $b->isbn }}</td>

                            <td class="fw-semibold">
                                {{ $b->title }}
                            </td>

                            <td>{{ $b->author }}</td>

                            <td>
                                <span class="badge bg-light text-dark">
                                    {{ $b->category }}
                                </span>
                            </td>

                            <td>{{ $b->publication_year }}</td>

                            <td>
                                @if($b->quantity > 0)
                                    <span class="badge bg-success">
                                        {{ $b->quantity }} copies
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        No copies
                                    </span>
                                @endif
                            </td>

                            <td>{{ $b->shelf ?? '-' }}</td>

                            <td class="text-end">

                                <a
                                    href="{{ route('books.edit', $b) }}"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    Edit
                                </a>

                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-danger delete-book"
                                    data-url="{{ route('books.destroy', $b) }}"
                                    data-title="{{ $b->title }}"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal"
                                >
                                    Delete
                                </button>

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                No books found.
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">

                <small class="text-muted">
                    Showing {{ $books->firstItem() ?? 0 }}
                    to {{ $books->lastItem() ?? 0 }}
                    of {{ $books->total() }} results
                </small>

                {{ $books->links() }}

            </div>

        </div>
    </div>


    <!-- Delete Confirmation Modal -->

    <div class="modal fade" id="deleteModal" tabindex="-1">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Delete Book</h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                    ></button>
                </div>

                <div class="modal-body">

                    Are you sure you want to delete
                    <strong id="deleteBookTitle"></strong>?

                    <p class="text-danger small mt-2 mb-0">
                        Its borrowings are deleted too.
                    </p>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >
                        Cancel
                    </button>

                    <form id="deleteBookForm" method="POST">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger">
                            Delete
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

@endsection


@push('scripts')

    <script>
        document.querySelectorAll('.delete-books').forEach(button => {

            button.addEventListener('click', function () {

                const url = this.dataset.url;
                const title = this.dataset.title;

                document.getElementById('deleteBookForm').action = url;

                document.getElementById('deleteBookTitle').textContent = title;

            });

        });
    </script>

@endpush
