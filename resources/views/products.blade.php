@extends('layouts.app')

@section('content')
@php
    $brandOptions = match ($section) {
        'cpu' => ['AMD', 'Intel'],
        'motherboard' => ['ASUS', 'MSI', 'Gigabyte', 'ASRock'],
        'gpu' => ['ASUS', 'MSI', 'Gigabyte', 'PNY', 'Zotac', 'NVIDIA'],
        'ram' => ['Corsair', 'Kingston', 'G.Skill', 'TeamGroup'],
        'storage' => ['Samsung', 'Western Digital', 'Kingston', 'Crucial', 'Seagate'],
        'psu' => ['Corsair', 'Seasonic', 'FSP', 'Cooler Master', 'EVGA'],
        'prebuilt' => ['ASUS', 'Corsair', 'MSI', 'Gigabyte'],
        default => [],
    };
    $selectedBrands = array_filter((array) request()->query('brands', []));
@endphp

<style>
    .store-category-page { background: transparent; }
    .store-category-breadcrumb { color: #8fa3ba; font-size: .9rem; margin-bottom: 14px; }
    .store-category-title { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 18px; }
    .store-category-title h1 { margin: 0; color: #e8f0fa; font-size: clamp(1.8rem, 3vw, 2.5rem); letter-spacing: -.04em; }
    .store-category-layout { display: grid; grid-template-columns: 220px minmax(0, 1fr); gap: 18px; align-items: start; }
    .store-filter { position: sticky; top: 18px; display: grid; gap: 14px; }
    .store-filter-panel { padding: 14px; border: 1px solid rgba(145,188,229,.16); border-radius: 14px; background: linear-gradient(155deg, rgba(20,34,53,.96), rgba(11,20,32,.98)); box-shadow: 0 10px 28px rgba(0,0,0,.16); }
    .store-filter-panel h3 { margin: 0 0 10px; color: #dcecf9; font-size: .92rem; }
    .store-filter-option { display: flex; align-items: center; gap: 8px; margin: 8px 0; color: #b8c8db; font-size: .9rem; }
    .store-filter-option input { width: 16px; height: 16px; accent-color: #63d8ff; }
    .store-price-row { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
    .store-price-row input { min-width: 0; width: 100%; padding: 9px; border: 1px solid rgba(145,188,229,.22); border-radius: 8px; background: #0b1522; color: #e8f0fa; }
    .store-price-row input::placeholder { color: #71879f; }
    .store-filter-actions { display: grid; gap: 8px; }
    .store-filter-actions .button-primary { width: 100%; border: 1px solid rgba(99,216,255,.24); border-radius: 8px; background: linear-gradient(135deg, #63d8ff, #36a8d8); color: #07121d; box-shadow: 0 8px 20px rgba(99,216,255,.14); }
    .store-filter-actions .button-secondary { width: 100%; border: 1px solid rgba(145,188,229,.18); border-radius: 8px; background: #101d2d; color: #b8c8db; }
    .store-toolbar { display: grid; grid-template-columns: minmax(180px, 1fr) auto; gap: 12px; margin-bottom: 14px; }
    .store-search { display: grid; grid-template-columns: 1fr auto; overflow: hidden; border: 1px solid rgba(145,188,229,.24); border-radius: 10px; background: #101d2d; box-shadow: inset 0 1px 0 rgba(255,255,255,.02); }
    .store-search:focus-within { border-color: rgba(99,216,255,.58); box-shadow: 0 0 0 3px rgba(99,216,255,.08); }
    .store-search input { border: 0; border-radius: 0; background: transparent; color: #e8f0fa; }
    .store-search input::placeholder { color: #71879f; }
    .store-search button { width: 48px; border: 0; border-left: 1px solid rgba(145,188,229,.14); background: #14263a; color: #63d8ff; cursor: pointer; }
    .store-sort { min-width: 180px; border: 1px solid rgba(145,188,229,.24); border-radius: 10px; background: #101d2d; color: #dcecf9; }
    .store-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
    .store-product-card { display: flex; min-width: 0; flex-direction: column; overflow: hidden; border: 1px solid rgba(145,188,229,.16); border-radius: 16px; background: linear-gradient(155deg, #142238, #0d1725); box-shadow: 0 12px 32px rgba(0,0,0,.22); transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease; }
    .store-product-card:hover { transform: translateY(-3px); border-color: rgba(99,216,255,.42); box-shadow: 0 18px 38px rgba(0,0,0,.28), 0 0 22px rgba(99,216,255,.08); }
    .store-product-link { position: relative; display: grid; min-height: 190px; place-items: center; border-bottom: 1px solid rgba(145,188,229,.12); background: radial-gradient(circle at 50% 45%, rgba(99,216,255,.10), transparent 58%), #0a1421; text-decoration: none; }
    .store-product-link img { width: 100%; height: 190px; padding: 10px; object-fit: contain; filter: drop-shadow(0 12px 16px rgba(0,0,0,.22)); }
    .store-product-badge { position: absolute; top: 10px; left: 10px; padding: 5px 8px; border: 1px solid rgba(99,216,255,.24); border-radius: 999px; background: #63d8ff; color: #07121d; font-size: .68rem; font-weight: 900; box-shadow: 0 6px 16px rgba(99,216,255,.18); }
    .store-product-info { display: flex; flex: 1; flex-direction: column; padding: 13px; }
    .store-product-brand { color: #63d8ff; font-size: .72rem; font-weight: 850; letter-spacing: .08em; text-transform: uppercase; }
    .store-product-info h2 { min-height: 48px; margin: 6px 0; color: #eef6ff; font-size: .92rem; line-height: 1.45; }
    .store-product-info h2 a { color: inherit; text-decoration: none; }
    .store-product-details { display: -webkit-box; min-height: 38px; margin: 0 0 10px; overflow: hidden; color: #a7b5c8; font-size: .78rem; line-height: 1.55; -webkit-box-orient: vertical; -webkit-line-clamp: 2; }
    .store-product-bottom { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-top: auto; padding-top: 10px; border-top: 1px solid rgba(145,188,229,.12); }
    .store-product-price { display: grid; gap: 2px; color: #73e5b3; font-weight: 850; }
    .store-product-price small { color: #93a7be; font-size: .68rem; }
    .store-product-add { width: 42px; height: 42px; border: 1px solid rgba(99,216,255,.28); border-radius: 12px; background: linear-gradient(135deg, #63d8ff, #36a8d8); color: #07111d; font-size: 1.5rem; font-weight: 900; cursor: pointer; box-shadow: 0 8px 18px rgba(99,216,255,.18); }
    .store-product-add:hover { box-shadow: 0 10px 24px rgba(99,216,255,.28); transform: translateY(-2px); }
    .store-product-add:disabled { cursor: not-allowed; background: #334155; color: #94a3b8; border-color: #475569; box-shadow: none; transform: none; }
    .store-empty { grid-column: 1 / -1; padding: 28px; border: 1px dashed rgba(145,188,229,.24); border-radius: 14px; background: rgba(11,20,32,.72); color: #a7b5c8; text-align: center; }
    @media (max-width: 1100px) { .store-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    @media (max-width: 820px) { .store-category-layout { grid-template-columns: 1fr; } .store-filter { position: static; grid-template-columns: repeat(3, minmax(0, 1fr)); } .store-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 560px) { .store-toolbar { grid-template-columns: 1fr; } .store-filter { grid-template-columns: 1fr; } .store-grid { grid-template-columns: 1fr; } }
</style>

<div class="store-category-page">
    <div class="store-category-breadcrumb">หน้าแรก / {{ $categoryLabel }}</div>
    <div class="store-category-title">
        <h1>{{ $categoryLabel }}</h1>
        @if ($section === 'prebuilt' && ! empty($vendor))
            <span class="store-filter-option">กรอง vendor: <strong>{{ strtoupper($vendor) }}</strong></span>
        @endif
    </div>

    <div class="store-category-layout">
        <aside class="store-filter">
            <form method="GET" action="{{ route('products.category', ['section' => $section]) }}">
                @if (! empty(request()->query('search')))
                    <input type="hidden" name="search" value="{{ request()->query('search') }}">
                @endif
                @if (! empty(request()->query('sort')))
                    <input type="hidden" name="sort" value="{{ request()->query('sort') }}">
                @endif
                @if (! empty($vendor))
                    <input type="hidden" name="vendor" value="{{ $vendor }}">
                @endif

                @if ($brandOptions)
                    <div class="store-filter-panel">
                        <h3>ยี่ห้อสินค้า</h3>
                        @foreach ($brandOptions as $brand)
                            <label class="store-filter-option">
                                <input type="checkbox" name="brands[]" value="{{ $brand }}" {{ in_array($brand, $selectedBrands, true) ? 'checked' : '' }}>
                                {{ $brand }}
                            </label>
                        @endforeach
                    </div>
                @endif

                <div class="store-filter-panel">
                    <h3>ช่วงราคา</h3>
                    <div class="store-price-row">
                        <input type="number" name="min_price" min="0" placeholder="ต่ำสุด" value="{{ request()->query('min_price') }}">
                        <input type="number" name="max_price" min="0" placeholder="สูงสุด" value="{{ request()->query('max_price') }}">
                    </div>
                </div>

                <div class="store-filter-panel">
                    <h3>ความพร้อมของสินค้า</h3>
                    <label class="store-filter-option">
                        <input type="checkbox" name="in_stock" value="1" {{ request()->boolean('in_stock') ? 'checked' : '' }}>
                        มีสินค้าในสต็อก
                    </label>
                </div>

                <div class="store-filter-actions">
                    <button type="submit" class="button-primary">ค้นหาและกรอง</button>
                    <a href="{{ route('products.category', ['section' => $section]) }}" class="button-secondary">ล้างตัวกรอง</a>
                </div>
            </form>
        </aside>

        <main>
            <form method="GET" action="{{ route('products.category', ['section' => $section]) }}" class="store-toolbar">
                @foreach ($selectedBrands as $brand)
                    <input type="hidden" name="brands[]" value="{{ $brand }}">
                @endforeach
                @if (request()->boolean('in_stock'))
                    <input type="hidden" name="in_stock" value="1">
                @endif
                @if (request()->query('min_price') !== null)
                    <input type="hidden" name="min_price" value="{{ request()->query('min_price') }}">
                @endif
                @if (request()->query('max_price') !== null)
                    <input type="hidden" name="max_price" value="{{ request()->query('max_price') }}">
                @endif
                @if (! empty($vendor))
                    <input type="hidden" name="vendor" value="{{ $vendor }}">
                @endif
                <label class="store-search">
                    <span class="sr-only">ค้นหาสินค้า</span>
                    <input type="search" name="search" value="{{ request()->query('search') }}" placeholder="ค้นหาสินค้าในหมวดนี้">
                    <button type="submit" aria-label="ค้นหา">⌕</button>
                </label>
                <select class="store-sort" name="sort" onchange="this.form.submit()" aria-label="เรียงลำดับสินค้า">
                    <option value="recommended" {{ request()->query('sort', 'recommended') === 'recommended' ? 'selected' : '' }}>แนะนำ</option>
                    <option value="price_low" {{ request()->query('sort') === 'price_low' ? 'selected' : '' }}>ราคา: ต่ำไปสูง</option>
                    <option value="price_high" {{ request()->query('sort') === 'price_high' ? 'selected' : '' }}>ราคา: สูงไปต่ำ</option>
                    <option value="name" {{ request()->query('sort') === 'name' ? 'selected' : '' }}>ชื่อสินค้า</option>
                </select>
            </form>

            @if ($products->isEmpty())
                <div class="store-empty">ไม่พบสินค้าที่ตรงกับตัวกรองในหมวดนี้</div>
            @else
                <div class="store-grid">
                    @foreach ($products as $product)
                        @php
                            $brand = collect($brandOptions)->first(fn ($option) => stripos($product->name, $option) !== false) ?? $categoryLabel;
                        @endphp
                        <article class="store-product-card">
                            <a class="store-product-link" href="{{ route('products.item', ['id' => $product->id]) }}">
                                @if ($product->stock <= 0)
                                    <span class="store-product-badge">หมดสต็อก</span>
                                @elseif ($loop->first)
                                    <span class="store-product-badge">แนะนำ</span>
                                @endif
                                @if ($product->image_path)
                                    <img class="category-product-image" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->image_path) }}" alt="{{ $product->name }}" loading="lazy">
                                @else
                                    <span style="font-size:3.5rem;font-weight:900;color:#94a3b8;">{{ strtoupper(substr($categoryLabel, 0, 2)) }}</span>
                                @endif
                            </a>
                            <div class="store-product-info">
                                <div class="store-product-brand">{{ $brand }}</div>
                                <h2><a href="{{ route('products.item', ['id' => $product->id]) }}">{{ $product->name }}</a></h2>
                                <p class="store-product-details">{{ $product->details ?? 'รายละเอียดสินค้าเพิ่มเติม' }}</p>
                                <div class="store-product-bottom">
                                    <div class="store-product-price">
                                        {{ number_format($product->price, 2) }} บาท
                                        <small>{{ $product->stock > 0 ? 'มีสต็อก ' . $product->stock . ' ชิ้น' : 'สินค้าหมด' }}</small>
                                    </div>
                                    <form method="POST" action="{{ route('cart.add.product') }}" style="margin:0;">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <button type="submit" class="store-product-add" aria-label="เพิ่ม {{ $product->name }} ลงตะกร้า" {{ $product->stock <= 0 ? 'disabled' : '' }}>+</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </main>
    </div>
</div>
@endsection
