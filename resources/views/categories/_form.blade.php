<div class="form-stack">
    <div class="form-group">
        <label for="name" class="form-label">Name</label>
        <input id="name"
               type="text"
               name="name"
               value="{{ old('name', $category->name ?? '') }}"
               required
               class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}">
        @error('name')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="slug" class="form-label">Slug</label>
        <input id="slug"
               type="text"
               name="slug"
               value="{{ old('slug', $category->slug ?? '') }}"
               required
               class="form-control {{ $errors->has('slug') ? 'is-invalid' : '' }}">
        @error('slug')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>
</div>
