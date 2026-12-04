@csrf

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="isbn" class="form-label fw-medium">
            ISBN <span class="text-danger">*</span>
        </label>
        <input
            type="text"
            id="isbn"
            name="isbn"
            value="{{ old('isbn', $book->isbn ?? '') }}"
            class="form-control @error('isbn') is-invalid @enderror"
            placeholder="978-0-13-468599-1"
            required
        >
        @error('isbn')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="category" class="form-label fw-medium">
            Category <span class="text-danger">*</span>
        </label>
        <select
            id="category"
            name="category"
            class="form-select @error('category') is-invalid @enderror"
            required
        >
            <option value="">Select category</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" @selected(old('category', $book->category ?? '') === $category)>
                    {{ $category }}
                </option>
            @endforeach
        </select>
        @error('category')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="title" class="form-label fw-medium">
        Title <span class="text-danger">*</span>
    </label>
    <input
        type="text"
        id="title"
        name="title"
        value="{{ old('title', $book->title ?? '') }}"
        class="form-control @error('title') is-invalid @enderror"
        required
    >
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="author" class="form-label fw-medium">
            Author <span class="text-danger">*</span>
        </label>
        <div class="input-group has-validation">
            <span class="input-group-text bg-light text-muted">
                <i class="bi bi-person"></i>
            </span>
            <input
                type="text"
                id="author"
                name="author"
                value="{{ old('author', $book->author ?? '') }}"
                class="form-control @error('author') is-invalid @enderror"
                required
            >
            @error('author')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-3">
        <label for="publication_year" class="form-label fw-medium">
            Year <span class="text-danger">*</span>
        </label>
        <input
            type="number"
            id="publication_year"
            name="publication_year"
            value="{{ old('publication_year', $book->publication_year ?? '') }}"
            class="form-control @error('publication_year') is-invalid @enderror"
            required
        >
        @error('publication_year')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="available_copies" class="form-label fw-medium">
            Copies <span class="text-danger">*</span>
        </label>
        <input
            type="number"
            id="available_copies"
            name="available_copies"
            value="{{ old('available_copies', $book->available_copies ?? 1) }}"
            class="form-control @error('available_copies') is-invalid @enderror"
            min="0"
            required
        >
        @error('available_copies')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label for="shelf" class="form-label fw-medium">Shelf</label>
        <input
            type="text"
            id="shelf"
            name="shelf"
            value="{{ old('shelf', $book->shelf ?? '') }}"
            class="form-control @error('shelf') is-invalid @enderror"
            placeholder="A-01"
        >
        @error('shelf')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-success px-3">
        <i class="bi bi-floppy me-1"></i>Save
    </button>
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary px-3">Cancel</a>
</div>
