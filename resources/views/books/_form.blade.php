@foreach (['title' => 'Title', 'author' => 'Author', 'isbn' => 'ISBN', 'category' => 'Category'] as $field => $label)
    <p class="mb-3">
        <label for="{{ $field }}" class="form-label">{{ $label }}</label>
        <input type="text" name="{{ $field }}" id="{{ $field }}"
               value="{{ old($field, $book->$field ?? '') }}"
               class="form-control @error($field) is-invalid @enderror">
        @error($field)
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </p>
@endforeach

<p class="mb-3">
    <label for="copies_available" class="form-label">Copies Available</label>
    <input type="number" name="copies_available" id="copies_available" min="0"
           value="{{ old('copies_available', $book->copies_available ?? 1) }}"
           class="form-control @error('copies_available') is-invalid @enderror">
    @error('copies_available')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</p>