@extends('layouts.app')

@section('content')
<main class="home-page storefront">
    <section class="store-hero" aria-labelledby="store-hero-title">
        <div class="store-hero-copy">
            <p class="eyebrow">ClickFix · Computer care</p>
            <h1 id="store-hero-title" class="hero-title">ทุกเรื่องคอมพิวเตอร์<br>เริ่มได้ที่ ClickFix</h1>
            <p class="store-hero-description">
                เลือกชิ้นส่วน จัดสเป็ค และส่งซ่อมในระบบเดียว พร้อมติดตามความคืบหน้าและดูไฟล์อัปเดตจากช่างได้
            </p>

            <div class="hero-actions">
                @guest
                    <a href="{{ route('register') }}" class="button-primary">เริ่มต้นใช้งาน</a>
                    <a href="{{ route('login') }}" class="button-secondary">เข้าสู่ระบบ</a>
                @else
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="button-primary">ไปแผงควบคุม</a>
                    @elseif(auth()->user()->role === 'technician')
                        <a href="{{ route('technician.dashboard') }}" class="button-primary">ดูงานที่ได้รับ</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="button-primary">เลือกซื้อสินค้า</a>
                        <a href="{{ route('repairs.create') }}" class="button-secondary">แจ้งซ่อม</a>
                    @endif
                @endguest
            </div>

            <div class="hero-highlights" aria-label="บริการหลัก">
                <span><i aria-hidden="true">01</i>เลือกสินค้าและดูสต็อก</span>
                <span><i aria-hidden="true">02</i>จัดสเป็คคอมพิวเตอร์</span>
                <span><i aria-hidden="true">03</i>ติดตามงานซ่อม</span>
            </div>
        </div>

        <div class="hero-panel showcase-panel" aria-hidden="true">
            <div class="showcase-header">
                <span class="showcase-brand"><span class="showcase-brand-mark">C</span> CLICKFIX SYSTEM</span>
                <span class="panel-badge">BUILD · REPAIR</span>
            </div>

            <div class="showcase-stage" aria-hidden="true">
                <div class="showcase-orbit showcase-orbit-one"></div>
                <div class="showcase-orbit showcase-orbit-two"></div>
                <div class="showcase-device">
                    <div class="device-topbar"><i></i><i></i><i></i><span>MY WORKSPACE</span></div>
                    <div class="device-body">
                        <div class="device-sidebar">
                            <span class="sidebar-dot active"></span>
                            <span class="sidebar-dot"></span>
                            <span class="sidebar-dot"></span>
                            <span class="sidebar-dot"></span>
                        </div>
                        <div class="device-content">
                            <div class="device-kicker">SERVICE OVERVIEW</div>
                            <div class="device-title-line"></div>
                            <div class="device-title-line short"></div>
                            <div class="device-progress">
                                <span></span><span></span><span></span><span></span>
                            </div>
                            <div class="device-info-row">
                                <div><small>PRODUCTS</small><strong>READY</strong></div>
                                <div><small>REPAIR</small><strong>TRACKED</strong></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="showcase-float showcase-float-top"><span class="float-pulse"></span> เช็กสถานะได้</div>
                <div class="showcase-float showcase-float-bottom"><span>PC</span> จัดสเป็คตามการใช้งาน</div>
            </div>

            <div class="showcase-footer">
                <span>SHOP COMPONENTS</span>
                <span class="showcase-footer-line"></span>
                <span>FOLLOW REPAIRS</span>
            </div>
        </div>
    </section>

    <section class="service-benefits" id="services" aria-labelledby="services-title">
        <div class="section-heading-row">
            <div>
                <span class="section-kicker">WHAT YOU CAN DO</span>
                <h2 id="services-title">ครบทุกขั้นตอนในที่เดียว</h2>
            </div>
            <p>เครื่องมือที่ช่วยให้การเลือกซื้อและดูแลงานซ่อมเป็นเรื่องง่ายขึ้น</p>
        </div>

        <div class="benefit-grid">
            <article class="benefit-card">
                <span class="benefit-index">01</span>
                <span class="benefit-icon" aria-hidden="true">01</span>
                <h3>เลือกซื้อชิ้นส่วน</h3>
                <p>เลือกตามหมวด ดูราคาและจำนวนสินค้าคงเหลือก่อนตัดสินใจ</p>
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}">สำรวจสินค้า <span aria-hidden="true">↗</span></a>
            </article>
            <article class="benefit-card">
                <span class="benefit-index">02</span>
                <span class="benefit-icon" aria-hidden="true">02</span>
                <h3>จัดสเป็คทีละส่วน</h3>
                <p>ประกอบรายการอุปกรณ์ให้เหมาะกับความต้องการและงบประมาณ</p>
                <a href="{{ auth()->check() ? route('specs') : route('login') }}">เริ่มจัดสเป็ค <span aria-hidden="true">↗</span></a>
            </article>
            <article class="benefit-card">
                <span class="benefit-index">03</span>
                <span class="benefit-icon" aria-hidden="true">03</span>
                <h3>ติดตามงานซ่อม</h3>
                <p>ส่งรายละเอียดและไฟล์ประกอบ แล้วติดตามสถานะการซ่อมได้จากบัญชี</p>
                <a href="{{ auth()->check() ? route('repairs.index') : route('login') }}">ดูงานซ่อม <span aria-hidden="true">↗</span></a>
            </article>
            <article class="benefit-card">
                <span class="benefit-index">04</span>
                <span class="benefit-icon" aria-hidden="true">04</span>
                <h3>ดูอัปเดตจากช่าง</h3>
                <p>เปิดดูภาพหรือคลิปที่ช่างส่งให้จากหน้ารายละเอียดงาน โดยไม่ต้องดาวน์โหลด</p>
                <a href="{{ auth()->check() ? route('repairs.index') : route('login') }}">ติดตามบริการ <span aria-hidden="true">↗</span></a>
            </article>
        </div>
    </section>

    <section class="featured-products" id="featured-products" aria-labelledby="featured-products-title">
        <div class="section-heading-row">
            <div>
                <span class="section-kicker">IN THE STORE</span>
                <h2 id="featured-products-title">สินค้าพร้อมเลือก</h2>
            </div>
            <a class="text-link" href="{{ auth()->check() ? route('dashboard') : route('login') }}">ดูหมวดหมู่ทั้งหมด <span aria-hidden="true">↗</span></a>
        </div>

        @if($featuredProducts->isNotEmpty())
            <div class="featured-product-grid">
                @foreach($featuredProducts as $product)
                    @php
                        $categoryLabel = \App\Models\Product::categories()[$product->category] ?? strtoupper($product->category);
                        $productUrl = auth()->check()
                            ? route('products.item', ['id' => $product->id])
                            : route('login');
                    @endphp
                    <article class="store-product-card">
                        <a class="product-art product-art-{{ $product->category }}{{ $product->image_path ? ' has-product-image' : '' }}" href="{{ $productUrl }}" aria-label="ดูรายละเอียด {{ $product->name }}">
                            @if($product->image_path)
                                <img class="product-art-image" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->image_path) }}" alt="" loading="lazy">
                            @else
                                <span class="product-art-label">{{ strtoupper(substr($product->category, 0, 3)) }}</span>
                                <span class="product-art-orbit"></span>
                                <span class="product-art-baseline"></span>
                            @endif
                            <span class="product-art-caption">CLICKFIX COMPONENTS</span>
                        </a>
                        <div class="store-product-info">
                            <span class="product-category-label">{{ $categoryLabel }}</span>
                            <h3><a href="{{ $productUrl }}">{{ $product->name }}</a></h3>
                            @if($product->details)
                                <p>{{ \Illuminate\Support\Str::limit($product->details, 92) }}</p>
                            @else
                                <p>ดูข้อมูลสินค้าและรายละเอียดเพิ่มเติม</p>
                            @endif
                            <div class="product-card-bottom">
                                <div>
                                    <strong>{{ number_format($product->price, 2) }} <small>บาท</small></strong>
                                    <span class="product-stock">{{ $product->stock }} ชิ้นในสต็อก</span>
                                </div>
                                @auth
                                    <form method="POST" action="{{ route('cart.add.product') }}">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <button type="submit" class="product-add-button" aria-label="เพิ่ม {{ $product->name }} ลงตะกร้า">+</button>
                                    </form>
                                @else
                                    <a class="product-add-button" href="{{ route('login') }}" aria-label="เข้าสู่ระบบเพื่อเลือก {{ $product->name }}">+</a>
                                @endauth
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="store-empty-state">
                <span class="empty-state-mark" aria-hidden="true">CF</span>
                <div>
                    <h3>ยังไม่มีสินค้าในสต็อก</h3>
                    <p>เมื่อมีสินค้าในระบบ จะแสดงรายการให้เลือกที่ส่วนนี้</p>
                </div>
                @auth
                    <a href="{{ route('dashboard') }}" class="button-secondary">ดูหมวดหมู่สินค้า</a>
                @else
                    <a href="{{ route('login') }}" class="button-secondary">เข้าสู่ระบบ</a>
                @endauth
            </div>
        @endif
    </section>

    <section class="repair-showcase" id="repair-service" aria-labelledby="repair-showcase-title">
        <div class="repair-showcase-copy">
            <span class="section-kicker">REPAIR, MADE CLEAR</span>
            <h2 id="repair-showcase-title">รู้ความคืบหน้า<br>ทุกช่วงของงานซ่อม</h2>
            <p>ส่งรายละเอียดและไฟล์ประกอบ รับใบเสนอราคา แล้วเปิดดูสถานะกับอัปเดตจากช่างได้ในหน้ารายการซ่อมของคุณ</p>
            <a href="{{ auth()->check() ? route('repairs.create') : route('login') }}" class="button-primary">เริ่มแจ้งซ่อม</a>
        </div>

        <ol class="repair-steps">
            <li>
                <span class="repair-step-number">01</span>
                <div><strong>ส่งคำขอ</strong><small>ระบุอุปกรณ์และอาการ พร้อมแนบรูปได้</small></div>
                <span class="repair-step-state">เริ่มต้น</span>
            </li>
            <li>
                <span class="repair-step-number">02</span>
                <div><strong>ตรวจสอบและเสนอราคา</strong><small>ตรวจรายละเอียดและยืนยันก่อนเริ่มงาน</small></div>
                <span class="repair-step-state">ตรวจสอบ</span>
            </li>
            <li>
                <span class="repair-step-number">03</span>
                <div><strong>ติดตามการซ่อม</strong><small>ดูสถานะและไฟล์ภาพ/คลิปจากช่าง</small></div>
                <span class="repair-step-state">ติดตามได้</span>
            </li>
        </ol>
    </section>

    <section class="home-ai-section" id="assistant" aria-labelledby="assistant-title">
        <div class="ai-home-shell">
            <div class="ai-home-header">
                <div>
                    <span class="section-kicker">NEED A HAND?</span>
                    <h2 id="assistant-title">ถามผู้ช่วย ClickFix</h2>
                </div>
                <div class="ai-status-pill"><span class="ai-status-dot"></span>ผู้ช่วยสินค้าและงานซ่อม</div>
            </div>

            @auth
                <div id="home-ai-chat" class="ai-home-chat" aria-live="polite" aria-busy="false">
                    <div class="ai-bubble assistant">สวัสดี! ถามเกี่ยวกับชิ้นส่วนคอมพิวเตอร์ การจัดสเป็ค หรือการแจ้งซ่อมได้เลย</div>
                </div>
                <p id="home-ai-status" class="sr-only" role="status" aria-live="polite"></p>

                <form id="home-ai-form" class="ai-home-form">
                    @csrf
                    <label class="sr-only" for="home-ai-input">ถามผู้ช่วย ClickFix</label>
                    <input id="home-ai-input" class="ai-home-input" type="text" maxlength="5000" placeholder="พิมพ์คำถามของคุณ..." required>
                    <button type="submit" class="button-primary" id="home-ai-send">ส่งคำถาม</button>
                </form>
            @else
                <div class="ai-guest-prompt">
                    <p>เข้าสู่ระบบเพื่อเริ่มสนทนากับผู้ช่วยเกี่ยวกับสินค้าและบริการซ่อม</p>
                    <a href="{{ route('login') }}" class="button-primary">เข้าสู่ระบบเพื่อถาม</a>
                </div>
            @endauth
        </div>
    </section>

    <section class="closing-cta" aria-labelledby="closing-cta-title">
        <div>
            <span class="section-kicker">CLICKFIX, YOUR WAY</span>
            <h2 id="closing-cta-title">พร้อมเริ่มดูแลคอมพิวเตอร์ของคุณหรือยัง?</h2>
            <p>เลือกสินค้า จัดสเป็ค หรือเริ่มส่งคำขอซ่อมได้จากบัญชี ClickFix</p>
        </div>
        <div class="closing-cta-actions">
            @guest
                <a href="{{ route('register') }}" class="button-primary">สร้างบัญชี</a>
                <a href="{{ route('login') }}" class="button-secondary">เข้าสู่ระบบ</a>
            @else
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="button-primary">ไปแผงควบคุม</a>
                @elseif(auth()->user()->role === 'technician')
                    <a href="{{ route('technician.dashboard') }}" class="button-primary">ไปพื้นที่ช่าง</a>
                @else
                    <a href="{{ route('dashboard') }}" class="button-primary">เลือกซื้อสินค้า</a>
                    <a href="{{ route('repairs.create') }}" class="button-secondary">แจ้งซ่อม</a>
                @endif
            @endguest
        </div>
    </section>
</main>

<script>
(function () {
    const chatBox = document.getElementById('home-ai-chat');
    const form = document.getElementById('home-ai-form');
    const input = document.getElementById('home-ai-input');
    const sendBtn = document.getElementById('home-ai-send');
    const status = document.getElementById('home-ai-status');
    if (!chatBox || !form || !input || !sendBtn || !status) return;

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    let loadingBubble = null;

    function addBubble(text, role) {
        const bubble = document.createElement('div');
        bubble.className = 'ai-bubble ' + role;
        bubble.textContent = text;
        chatBox.appendChild(bubble);
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    function setLoading(isLoading) {
        sendBtn.disabled = isLoading;
        sendBtn.setAttribute('aria-busy', String(isLoading));
        chatBox.setAttribute('aria-busy', String(isLoading));
        sendBtn.textContent = isLoading ? 'กำลังตอบ...' : 'ส่งคำถาม';
        status.textContent = isLoading ? 'กำลังรอคำตอบจากผู้ช่วย' : '';

        if (isLoading) {
            loadingBubble = document.createElement('div');
            loadingBubble.className = 'ai-bubble assistant ai-loading-skeleton';
            loadingBubble.setAttribute('aria-hidden', 'true');

            for (let index = 0; index < 3; index++) {
                const line = document.createElement('span');
                line.className = 'loading-skeleton-line';
                loadingBubble.appendChild(line);
            }

            chatBox.appendChild(loadingBubble);
            chatBox.scrollTop = chatBox.scrollHeight;
        } else {
            loadingBubble?.remove();
            loadingBubble = null;
        }
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        if (sendBtn.disabled) return;

        const message = input.value.trim();
        if (!message) return;

        addBubble(message, 'user');
        input.value = '';
        setLoading(true);

        fetch('{{ route('ai.chat.message') }}', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-XSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ message: message })
        })
        .then(async response => {
            const data = await response.json().catch(() => ({}));
            if (!response.ok) {
                throw new Error(data.reply || 'บริการไม่พร้อมใช้งาน (HTTP ' + response.status + ')');
            }
            return data;
        })
        .then(data => {
            addBubble((data && data.reply) ? data.reply : 'ขออภัย ไม่มีคำตอบจากระบบ', 'assistant');
        })
        .catch(() => {
            addBubble('ขออภัย ระบบผู้ช่วยยังไม่พร้อมใช้งาน กรุณาลองอีกครั้งภายหลัง', 'assistant');
        })
        .finally(() => {
            setLoading(false);
            input.focus();
        });
    });
})();
</script>
@endsection
