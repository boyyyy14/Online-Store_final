@csrf

<div class="mb-3">
    <label class="form-label" for="name">Name</label>
    <input id="name" name="name" value="{{ old('name', $product->name) }}"
           class="form-control @error('name') is-invalid @enderror" required>
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label" for="category_id">Category</label>
    <select id="category_id" name="category_id"
            class="form-select @error('category_id') is-invalid @enderror" required>
        <option value="">Choose...</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                @selected((int) old('category_id', $product->category_id) === $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label" for="price">Price ($)</label>
        <input id="price" name="price" type="number" step="0.01" min="0"
               value="{{ old('price', $product->price) }}"
               class="form-control @error('price') is-invalid @enderror" required>
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="stock">Stock</label>
        <input id="stock" name="stock" type="number" min="0"
               value="{{ old('stock', $product->stock) }}"
               class="form-control @error('stock') is-invalid @enderror" required>
        @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label" for="description">Description</label>
    <textarea id="description" name="description" rows="4"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label" for="image">Image (JPG, PNG or WebP, max 2 MB)</label>
    @if ($product->image_path)
        <div class="mb-2">
            <img src="{{ asset('storage/' . $product->image_path) }}" alt=""
                 class="img-thumbnail" style="max-height:120px">
        </div>
    @endif
    <input id="image" name="image" type="file"
           accept="image/jpeg,image/png,image/webp"
           class="form-control @error('image') is-invalid @enderror">
    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>