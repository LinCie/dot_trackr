<div class="form-stack">
    <div class="form-group">
        <label for="name" class="form-label">Name</label>
        <input id="name"
               type="text"
               name="name"
               value="{{ old('name', $product->name ?? '') }}"
               required
               class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}">
        @error('name')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="category_id" class="form-label">Category</label>
        <select id="category_id"
                name="category_id"
                required
                class="form-control {{ $errors->has('category_id') ? 'is-invalid' : '' }}">
            <option value="">Select a category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id ?? '') === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-grid-2">
        <div class="form-group">
            <label for="price" class="form-label">Price</label>
            <input id="price"
                   type="number"
                   name="price"
                   step="0.01"
                   min="0"
                   value="{{ old('price', $product->price ?? '') }}"
                   required
                   class="form-control {{ $errors->has('price') ? 'is-invalid' : '' }}">
            @error('price')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="stock" class="form-label">Stock</label>
            <input id="stock"
                   type="number"
                   name="stock"
                   min="0"
                   value="{{ old('stock', $product->stock ?? 0) }}"
                   required
                   class="form-control {{ $errors->has('stock') ? 'is-invalid' : '' }}">
            @error('stock')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="form-group">
        <label for="description" class="form-label">Description</label>
        <textarea id="description"
                  name="description"
                  rows="4"
                  class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}">{{ old('description', $product->description ?? '') }}</textarea>
        @error('description')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>
</div>
