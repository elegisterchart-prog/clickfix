@extends('layouts.app')

@section('content')
@php
    $imageUrl = ! empty($item['image_path'])
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($item['image_path'])
        : null;
    $stock = (int) ($item['stock'] ?? 0);
    $wishlistIds = (array) session('wishlist.product_ids', []);
    $compareIds = (array) session('compare.product_ids', []);
    $isWishlisted = in_array((string) $item['id'], $wishlistIds, true);
    $isCompared = in_array((string) $item['id'], $compareIds, true);
    $specKeys = [
        'socket' => 'Socket',
        'cores' => 'จำนวนคอร์',
        'threads' => 'จำนวนเธรด',
        'base_clock' => 'ความถี่ฐาน',
        'boost_clock' => 'ความถี่บูสต์',
        'cache' => 'แคช',
        'chipset' => 'Chipset',
        'vram' => 'VRAM',
        'tdp' => 'TDP',
        'type' => 'ชนิด',
        'speed' => 'ความเร็ว',
        'capacity' => 'ความจุ',
        'read' => 'อ่านข้อมูล',
        'write' => 'เขียนข้อมูล',
        'wattage' => 'กำลังไฟ',
        'efficiency' => 'ประสิทธิภาพ',
    ];
@endphp

<style>
    .product-detail-page { display: grid; grid-template-columns: minmax(280px, .92fr) minmax(360px, 1.08fr); gap: 24px; padding: 22px; border: 1px solid rgba(145,188,229,.16); border-radius: 24px; background: linear-gradient(155deg, rgba(20,34,53,.98), rgba(11,20,32,.98)); box-shadow: 0 18px 46px rgba(0,0,0,.22); }
    .product-gallery { display: grid; grid-template-columns: 78px minmax(0,1fr); gap: 12px; min-width: 0; }
    .product-thumbnails { display: grid; align-content: start; gap: 8px; }
    .product-thumbnail { display: grid; height: 70px; place-items: center; border: 1px solid rgba(145,188,229,.14); border-radius: 12px; background: #f8fafc; cursor: pointer; overflow: hidden; }
    .product-thumbnail.is-active { border-color: #63d8ff; box-shadow: 0 0 0 2px rgba(99,216,255,.12); }
    .product-thumbnail img { width: 100%; height: 100%; object-fit: contain; }
    .product-main-image { display: grid; min-height: 430px; place-items: center; overflow: hidden; border: 1px solid rgba(145,188,229,.12); border-radius: 18px; background: radial-gradient(circle at 50% 45%, rgba(99,216,255,.12), transparent 58%), #f8fafc; }
    .product-main-image img { width: 100%; height: 430px; padding: 18px; object-fit: contain; }
    .product-main-placeholder { color: #94a3b8; font-size: 5rem; font-weight: 900; }
    .product-info { min-width: 0; color: #e8f0fa; }
    .product-category { display: inline-flex; align-items: center; border: 1px solid rgba(99,216,255,.16); border-radius: 999px; padding: 5px 10px; background: rgba(99,216,255,.08); color: #63d8ff; font-size: .72rem; font-weight: 900; letter-spacing: .08em; text-transform: uppercase; }
    .product-info h1 { margin: 10px 0 6px; color: #eef6ff; font-size: clamp(1.55rem,2.5vw,2.25rem); line-height: 1.28; }
    .product-sku { color: #93a7be; font-size: .86rem; }
    .product-price-panel { display: grid; gap: 8px; margin: 18px 0 14px; padding: 16px 0; border-top: 1px solid rgba(145,188,229,.12); border-bottom: 1px solid rgba(145,188,229,.12); }
    .product-price-panel > div { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
    .product-price-panel span { color: #a7b5c8; }
    .product-price-panel strong { color: #73e5b3; font-size: 1.7rem; }
    .product-description { color: #b8c8db; line-height: 1.75; }
    .product-highlight { margin: 14px 0; padding: 12px 14px; border: 1px solid rgba(99,216,255,.14); border-radius: 12px; background: rgba(99,216,255,.06); color: #b9eaff; }
    .product-spec-list { display: grid; gap: 0; margin: 14px 0; border-top: 1px solid rgba(145,188,229,.10); }
    .product-spec-row { display: grid; grid-template-columns: 120px 1fr; gap: 12px; padding: 8px 0; border-bottom: 1px solid rgba(145,188,229,.10); color: #a7b5c8; font-size: .88rem; }
    .product-spec-row strong { color: #dcecf9; }
    .product-purchase-meta { display: grid; grid-template-columns: 1fr auto; gap: 12px; align-items: center; margin-top: 16px; }
    .product-stock { color: #73e5b3; font-weight: 800; }
    .product-stock.is-empty { color: #ff9aa3; }
    .product-quantity { display: inline-flex; align-items: center; gap: 4px; border: 1px solid rgba(145,188,229,.18); border-radius: 12px; background: #101d2d; }
    .product-quantity button { width: 38px; height: 38px; border: 0; background: transparent; color: #63d8ff; font-size: 1.25rem; cursor: pointer; }
    .product-quantity input { width: 48px; border: 0; background: transparent; color: #e8f0fa; text-align: center; }
    .product-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 16px; }
    .product-actions form { margin: 0; }
    .product-actions button { width: 100%; min-height: 48px; border-radius: 12px; }
    .product-actions .button-secondary { width: 100%; border: 1px solid rgba(99,216,255,.26); background: rgba(99,216,255,.06); color: #63d8ff; }
    .product-actions .button-primary { border: 0; background: linear-gradient(135deg, #63d8ff, #36a8d8); color: #07121d; }
    .product-detail-tools { display: flex; gap: 14px; margin-top: 14px; color: #93a7be; font-size: .82rem; }
    .product-detail-tools form { margin: 0; }
    .product-detail-tool { display: inline-flex; align-items: center; gap: 6px; min-height: 36px; border: 1px solid transparent; background: transparent; color: #93a7be; font: inherit; cursor: pointer; }
    .product-detail-tool:hover, .product-detail-tool.is-active { color: #63d8ff; }
    .product-detail-tool.is-active { border-color: rgba(99,216,255,.18); border-radius: 999px; padding: 0 10px; background: rgba(99,216,255,.08); }
    @media (max-width: 900px) { .product-detail-page { grid-template-columns: 1fr; } .product-main-image, .product-main-image img { min-height: 360px; height: 360px; } }
    @media (max-width: 560px) { .product-detail-page { padding: 14px; } .product-gallery { grid-template-columns: 58px minmax(0,1fr); } .product-thumbnail { height: 58px; } .product-main-image, .product-main-image img { min-height: 280px; height: 280px; } .product-purchase-meta { grid-template-columns: 1fr; } .product-actions { grid-template-columns: 1fr; } }
</style>

<div class="card product-detail-card">
    <a href="{{ url()->previous() }}" class="button-secondary" style="margin-bottom:12px;">ย้อนกลับ</a>

    <div class="product-detail-page">
        <div class="product-gallery">
            <div class="product-thumbnails" aria-label="รูปภาพสินค้า">
                @for ($thumb = 0; $thumb < 4; $thumb++)
                    @if ($imageUrl)
                        <button type="button" class="product-thumbnail {{ $thumb === 0 ? 'is-active' : '' }}" data-image="{{ $imageUrl }}" aria-label="รูปสินค้ามุมที่ {{ $thumb + 1 }}">
                            <img src="{{ $imageUrl }}" alt="" loading="lazy">
                        </button>
                    @else
                        <button type="button" class="product-thumbnail {{ $thumb === 0 ? 'is-active' : '' }}" aria-label="รูปสินค้ามุมที่ {{ $thumb + 1 }}">
                            {{ strtoupper(substr($item['category'] ?? 'P', 0, 2)) }}
                        </button>
                    @endif
                @endfor
            </div>
            <div class="product-main-image" id="product-main-image">
                @if ($imageUrl)
                    <img class="product-detail-image" src="{{ $imageUrl }}" alt="รูปสินค้า {{ $item['name'] }}" loading="lazy">
                @else
                    <span class="product-main-placeholder">{{ strtoupper(substr($item['category'] ?? 'P', 0, 2)) }}</span>
                @endif
            </div>
        </div>

        <div class="product-info">
            <span class="product-category">{{ $item['category'] ?? 'สินค้า' }}</span>
            <h1>{{ $item['name'] }}</h1>
            <div class="product-sku">รหัสสินค้า: {{ $item['sku'] ?? '-' }}</div>

            <div class="product-price-panel">
                <div><span>ราคาขายปลีก</span><strong>{{ number_format($item['price'] ?? 0, 2) }} บาท</strong></div>
            </div>

            <div class="product-description">{{ $item['details'] ?? 'ไม่มีรายละเอียดเพิ่มเติมสำหรับสินค้ารายการนี้' }}</div>
            <div class="product-highlight">สั่งได้ทันที จัดส่งพร้อมใบกำกับ และรับประกันตามเงื่อนไขของสินค้า</div>

            @php $hasSpecs = false; @endphp
            <div class="product-spec-list">
                @foreach ($specKeys as $key => $label)
                    @if (isset($item[$key]) && $item[$key] !== '')
                        @php $hasSpecs = true; @endphp
                        <div class="product-spec-row">
                            <strong>{{ $label }}</strong>
                            <span>{{ is_array($item[$key]) ? implode(', ', (array) $item[$key]) : $item[$key] }}</span>
                        </div>
                    @endif
                @endforeach
                @if (! $hasSpecs)
                    <div class="product-spec-row"><strong>หมายเหตุ</strong><span>ยังไม่มีข้อมูลสเปกเพิ่มเติม</span></div>
                @endif
            </div>

            <form method="POST" action="{{ route('cart.add.product') }}" id="product-detail-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                <input type="hidden" name="buy_now" value="0" id="buy-now-value">

                <div class="product-purchase-meta">
                    <div class="product-stock {{ $stock <= 0 ? 'is-empty' : '' }}">{{ $stock > 0 ? 'สต็อก: '.$stock.' ชิ้น' : 'สินค้าหมด' }}</div>
                    <div class="product-quantity" aria-label="จำนวนสินค้า">
                        <button type="button" id="quantity-minus" aria-label="ลดจำนวน">−</button>
                        <input type="number" name="quantity" id="product-quantity" min="1" max="{{ max(1, $stock) }}" value="1" {{ $stock <= 0 ? 'disabled' : '' }}>
                        <button type="button" id="quantity-plus" aria-label="เพิ่มจำนวน">+</button>
                    </div>
                </div>

                <div class="product-actions">
                    <button type="submit" class="button-secondary" {{ $stock <= 0 ? 'disabled' : '' }}>เพิ่มลงตะกร้า</button>
                    <button type="submit" class="button-primary" id="buy-now-button" {{ $stock <= 0 ? 'disabled' : '' }}>ซื้อเลย</button>
                </div>
            </form>

            <div class="product-detail-tools">
                <button type="button" class="product-detail-tool" id="share-product" data-share-title="{{ $item['name'] }}" data-share-url="{{ url()->current() }}">แชร์สินค้า</button>
                <form method="POST" action="{{ route('products.wishlist', ['id' => $item['id']]) }}">
                    @csrf
                    <button type="submit" class="product-detail-tool {{ $isWishlisted ? 'is-active' : '' }}">
                        {{ $isWishlisted ? '♥ ในรายการโปรด' : '♡ เพิ่มลงรายการโปรด' }}
                    </button>
                </form>
                <form method="POST" action="{{ route('products.compare', ['id' => $item['id']]) }}">
                    @csrf
                    <button type="submit" class="product-detail-tool {{ $isCompared ? 'is-active' : '' }}">
                        {{ $isCompared ? '✓ ในรายการเปรียบเทียบ' : '⇄ เปรียบเทียบ' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const quantity = document.getElementById('product-quantity');
    const minus = document.getElementById('quantity-minus');
    const plus = document.getElementById('quantity-plus');
    const buyNow = document.getElementById('buy-now-button');
    const buyNowValue = document.getElementById('buy-now-value');
    const mainImage = document.querySelector('#product-main-image img');

    if (quantity) {
        const max = Number(quantity.max || 99);
        minus?.addEventListener('click', () => quantity.value = Math.max(1, Number(quantity.value || 1) - 1));
        plus?.addEventListener('click', () => quantity.value = Math.min(max, Number(quantity.value || 1) + 1));
    }

    buyNow?.addEventListener('click', () => { buyNowValue.value = '1'; });

    document.querySelectorAll('.product-thumbnail[data-image]').forEach((button) => {
        button.addEventListener('click', () => {
            document.querySelectorAll('.product-thumbnail').forEach((item) => item.classList.remove('is-active'));
            button.classList.add('is-active');
            if (mainImage) mainImage.src = button.dataset.image;
        });
    });

    document.getElementById('share-product')?.addEventListener('click', async (event) => {
        const button = event.currentTarget;
        const shareData = {
            title: button.dataset.shareTitle,
            url: button.dataset.shareUrl,
        };

        if (navigator.share) {
            try {
                await navigator.share(shareData);
                return;
            } catch (error) {
                if (error.name === 'AbortError') return;
            }
        }

        try {
            await navigator.clipboard.writeText(shareData.url);
            button.textContent = 'คัดลอกลิงก์แล้ว';
            window.setTimeout(() => { button.textContent = 'แชร์สินค้า'; }, 1800);
        } catch {
            window.prompt('คัดลอกลิงก์สินค้า', shareData.url);
        }
    });
})();
</script>
@endsection
