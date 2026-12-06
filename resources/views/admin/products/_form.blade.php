<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="max-w-2xl rounded-xl bg-white p-6 shadow-sm space-y-4">
    @csrf
    @if($method !== 'POST') @method($method) @endif
    <div>
        <label class="text-sm font-medium">Category</label>
        <select name="category_id" class="mt-1 w-full rounded-lg border-slate-300" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="text-sm font-medium">Name</label>
        <input name="name" value="{{ old('name', $product->name) }}" class="mt-1 w-full rounded-lg border-slate-300" required>
    </div>
    <div>
        <label class="text-sm font-medium">Slug</label>
        <input name="slug" value="{{ old('slug', $product->slug) }}" class="mt-1 w-full rounded-lg border-slate-300" required>
    </div>
    <div>
        <label class="text-sm font-medium">Description</label>
        <textarea name="description" rows="4" class="mt-1 w-full rounded-lg border-slate-300" required>{{ old('description', $product->description) }}</textarea>
    </div>
    <div class="grid grid-cols-3 gap-3">
        <div>
            <label class="text-sm font-medium">Price</label>
            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="mt-1 w-full rounded-lg border-slate-300" required>
        </div>
        <div>
            <label class="text-sm font-medium">Compare price</label>
            <input type="number" step="0.01" name="compare_price" value="{{ old('compare_price', $product->compare_price) }}" class="mt-1 w-full rounded-lg border-slate-300">
        </div>
        <div>
            <label class="text-sm font-medium">Stock</label>
            <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" class="mt-1 w-full rounded-lg border-slate-300" required>
        </div>
    </div>
    <div>
        <label class="text-sm font-medium">Image</label>
        <input type="file" name="image" accept="image/*" class="mt-1 w-full text-sm">
    </div>
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))>
        Active on storefront
    </label>
    <button class="rounded-lg bg-emerald-700 text-white px-4 py-2 text-sm">Save</button>
</form>
