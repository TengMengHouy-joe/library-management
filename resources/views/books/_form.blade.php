<div class="row g-3">

    <div class="col-md-6">

        <label class="form-label">ISBN *</label>

        <input
            type="text"
            name="isbn"
            value="{{ old('isbn', $book->isbn ?? '') }}"
            class="form-control @error('isbn') is-invalid @enderror"
            placeholder="Enter ISBN"
        >

        @error('isbn')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>


    <div class="col-md-6">

        <label class="form-label">Book Title *</label>

        <input
            type="text"
            name="title"
            value="{{ old('title', $book->title ?? '') }}"
            class="form-control @error('title') is-invalid @enderror"
            placeholder="Enter book title"
        >

        @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>


    <div class="col-md-6">

        <label class="form-label">Author *</label>

        <input
            type="text"
            name="author"
            value="{{ old('author', $book->author ?? '') }}"
            class="form-control @error('author') is-invalid @enderror"
            placeholder="Enter author name"
        >

        @error('author')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>


    <div class="col-md-6">

        <label class="form-label">Publisher</label>

        <input
            type="text"
            name="publisher"
            value="{{ old('publisher', $book->publisher ?? '') }}"
            class="form-control @error('publisher') is-invalid @enderror"
            placeholder="Enter publisher"
        >

        @error('publisher')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>


    <div class="col-md-6">

        <label class="form-label">Category *</label>

        <select
            name="category"
            class="form-select @error('category') is-invalid @enderror"
        >

            <option value="">Select category</option>

            @foreach([
                'Technology',
                'Science',
                'Programming',
                'Business',
                'History',
                'Literature'
            ] as $category)

                <option
                    value="{{ $category }}"
                    @selected(old('category', $book->category ?? '') == $category)
                >
                    {{ $category }}
                </option>

            @endforeach

        </select>

        @error('category')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>


    <div class="col-md-6">

        <label class="form-label">Publication Year *</label>

        <input
            type="number"
            name="publication_year"
            value="{{ old('publication_year', $book->publication_year ?? '') }}"
            class="form-control @error('publication_year') is-invalid @enderror"
            min="1900"
            max="{{ now()->year }}"
        >

        @error('publication_year')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>


    <div class="col-md-6">

        <label class="form-label">Quantity *</label>

        <input
            type="number"
            name="quantity"
            value="{{ old('quantity', $book->quantity ?? 0) }}"
            class="form-control @error('quantity') is-invalid @enderror"
            min="0"
        >

        @error('quantity')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>


    <div class="col-md-6">

        <label class="form-label">Shelf</label>

        <input
            type="text"
            name="shelf"
            value="{{ old('shelf', $book->shelf ?? '') }}"
            class="form-control @error('shelf') is-invalid @enderror"
            placeholder="Example: A-01"
        >

        @error('shelf')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

</div>
