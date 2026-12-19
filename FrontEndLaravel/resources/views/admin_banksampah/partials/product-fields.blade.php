@php
    $idPrefix = $prefix ?? '';
@endphp

<div>
    <label for="{{ $idPrefix }}name" class="mb-1.5 block text-sm font-medium text-[#EEF5F1]">Nama produk</label>
    <input id="{{ $idPrefix }}name" name="name" required value="{{ old('name', $product?->name) }}" class="kn-input">
</div>

<div>
    <label for="{{ $idPrefix }}category" class="mb-1.5 block text-sm font-medium text-[#EEF5F1]">Kategori</label>
    <input id="{{ $idPrefix }}category" name="category" value="{{ old('category', $product?->category) }}" placeholder="Contoh: Fashion, Gardening, Home & Living" class="kn-input">
</div>

<div class="md:col-span-2">
    <label for="{{ $idPrefix }}description" class="mb-1.5 block text-sm font-medium text-[#EEF5F1]">Deskripsi</label>
    <textarea id="{{ $idPrefix }}description" name="description" rows="3" class="kn-textarea">{{ old('description', $product?->description) }}</textarea>
</div>

<div>
    <label for="{{ $idPrefix }}price" class="mb-1.5 block text-sm font-medium text-[#EEF5F1]">Harga (Rp)</label>
    <input id="{{ $idPrefix }}price" name="price" type="number" min="0" required value="{{ old('price', $product?->price) }}" class="kn-input">
</div>

<div>
    <label for="{{ $idPrefix }}stock" class="mb-1.5 block text-sm font-medium text-[#EEF5F1]">Stok</label>
    <input id="{{ $idPrefix }}stock" name="stock" type="number" min="0" required value="{{ old('stock', $product?->stock ?? 0) }}" class="kn-input">
</div>

<div>
    <label for="{{ $idPrefix }}image" class="mb-1.5 block text-sm font-medium text-[#EEF5F1]">Gambar produk</label>
    <input
        id="{{ $idPrefix }}image"
        name="image"
        type="file"
        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
        @required(!$product)
        class="kn-input file:mr-3 file:rounded-full file:border-0 file:bg-[#8CFC6F] file:px-4 file:py-1.5 file:text-xs file:font-semibold file:text-[#0C5F00]"
    >
    <p class="mt-1.5 text-xs text-[#A5ADA9]">
        Format JPG, PNG, atau WebP (maksimal 5 MB){{ $product?->image ? '. Kosongkan bila tidak ingin mengganti gambar.' : '.' }}
    </p>
    @if ($product?->image)
        @php
            $productImage = preg_match('/^https?:\/\//i', $product->image)
                ? $product->image
                : asset('storage/' . $product->image);
        @endphp
        <img
            src="{{ $productImage }}"
            alt="{{ $product->name }}"
            width="80"
            height="80"
            loading="lazy"
            class="mt-3 h-20 w-20 rounded-xl border border-[#424947] object-cover"
        >
    @endif
</div>

<div>
    <label for="{{ $idPrefix }}status" class="mb-1.5 block text-sm font-medium text-[#EEF5F1]">Status</label>
    <select id="{{ $idPrefix }}status" name="status" class="kn-select">
        @foreach (['Tersedia', 'Discontinued'] as $status)
            <option value="{{ $status }}" @selected(old('status', $product?->status ?? 'Tersedia') === $status)>{{ $status }}</option>
        @endforeach
    </select>
</div>
