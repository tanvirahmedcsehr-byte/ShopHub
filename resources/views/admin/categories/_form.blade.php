<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="max-w-xl rounded-xl bg-white p-6 shadow-sm space-y-4">
    @csrf
    @if($method !== 'POST') @method($method) @endif
    <div>
        <label class="text-sm font-medium">Name</label>
        <input name="name" value="{{ old('name', $category->name) }}" class="mt-1 w-full rounded-lg border-slate-300" required>
    </div>
    <div>
        <label class="text-sm font-medium">Slug</label>
        <input name="slug" value="{{ old('slug', $category->slug) }}" class="mt-1 w-full rounded-lg border-slate-300" required>
    </div>
    <div>
        <label class="text-sm font-medium">Description</label>
        <textarea name="description" rows="3" class="mt-1 w-full rounded-lg border-slate-300">{{ old('description', $category->description) }}</textarea>
    </div>
    <div>
        <label class="text-sm font-medium">Image</label>
        <input type="file" name="image" accept="image/*" class="mt-1 w-full text-sm">
    </div>
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true))>
        Active on storefront
    </label>
    <button class="rounded-lg bg-emerald-700 text-white px-4 py-2 text-sm">Save</button>
</form>
