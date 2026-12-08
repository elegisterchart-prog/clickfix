@extends('layouts.app')

@section('content')
<div class="card">
    <a href="{{ route('admin.dashboard') }}" class="button-secondary" style="margin-bottom:12px; display:inline-block;">ย้อนกลับ</a>
    <h2>รายละเอียดแจ้งซ่อม (สำหรับแอดมิน) #{{ $repair->id }}</h2>

    <div style="display:flex; gap:20px; margin-top:12px;">
        <div style="flex:1;">
            <h3>ข้อมูลผู้แจ้ง</h3>
            <div>ชื่อ: {{ $repair->name ?? ($repair->user->name ?? '-') }}</div>
            <div>อีเมล: {{ $repair->email ?? ($repair->user->email ?? '-') }}</div>
            <div>เบอร์: {{ $repair->phone ?? '-' }}</div>

            <h3 style="margin-top:16px;">ข้อมูลอุปกรณ์</h3>
            <div>ประเภท: {{ $repair->device_type ?? '-' }}</div>
            <div>รุ่น: {{ $repair->device_model ?? '-' }}</div>
            <div>Serial: {{ $repair->serial_number ?? '-' }}</div>

            <h3 style="margin-top:16px;">รายละเอียด</h3>
            <div style="background:#f8fafc; padding:12px; border-radius:8px;">{{ $repair->details ?? '-' }}</div>

            <h3 style="margin-top:16px;">ไฟล์แนบตัวอย่าง</h3>
            <div>
                @if ($repair->attachments && count($repair->attachments))
                    <div style="display:flex; flex-wrap:wrap; gap:10px; margin-top:8px;">
                        @foreach ($repair->attachments as $i => $path)
                            <div style="width:220px; border:1px solid #e6e6e6; padding:8px; border-radius:10px; background:#fff; text-align:center;">
                                @php
                                    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                                    $previewUrl = route('repairs.preview', ['id' => $repair->id, 'index' => $i]);
                                    $downloadUrl = route('repairs.download', ['id' => $repair->id, 'index' => $i]);
                                @endphp
                                @if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'heic'], true))
                                    <a href="{{ $previewUrl }}" target="_blank" rel="noopener"><img src="{{ $previewUrl }}" alt="รูปจากลูกค้า #{{ $i + 1 }}" loading="lazy" style="width:100%; height:150px; object-fit:contain; border-radius:6px;"></a>
                                @elseif (in_array($ext, ['mp4', 'mov', 'avi', 'mkv', 'webm'], true))
                                    <video controls playsinline preload="metadata" style="width:100%; max-height:180px; border-radius:6px;">
                                        <source src="{{ $previewUrl }}">
                                        เบราว์เซอร์ไม่รองรับการเล่นวิดีโอนี้
                                    </video>
                                @else
                                    <div style="height:150px; display:flex; align-items:center; justify-content:center;">ไฟล์ {{ strtoupper($ext) }}</div>
                                @endif
                                <div style="margin-top:8px; font-size:0.9rem;"><a href="{{ $downloadUrl }}">ดาวน์โหลด</a></div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div>ไม่มีไฟล์แนบ</div>
                @endif
            </div>

            <h3 style="margin-top:16px;">ประวัติการอัปเดตงาน</h3>
            <div>
                @if ($repair->updates && $repair->updates->count())
                    <ul>
                        @foreach ($repair->updates as $u)
                            <li style="margin-bottom:12px; padding:8px; border:1px solid #eef2ff; border-radius:6px;">
                                <div style="font-weight:600;">@if($u->status) สถานะ: {{ $u->status_label }} @endif</div>
                                <div style="font-size:0.95rem; color:#374151; margin-top:6px;">{{ $u->message ?? '-' }}</div>
                                <div style="margin-top:6px;">
                                    @if ($u->attachments && count($u->attachments))
                                        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,220px)); gap:10px;">
                                            @foreach ($u->attachments as $i => $path)
                                                @php
                                                    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                                                    $previewUrl = route('repairs.update.preview', ['repairId' => $repair->id, 'updateId' => $u->id, 'index' => $i]);
                                                    $downloadUrl = route('repairs.update.download', ['repairId' => $repair->id, 'updateId' => $u->id, 'index' => $i]);
                                                @endphp
                                                <div style="padding:8px; border:1px solid #e2e8f0; border-radius:10px; background:#fff;">
                                                    @if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'heic'], true))
                                                        <a href="{{ $previewUrl }}" target="_blank" rel="noopener"><img src="{{ $previewUrl }}" alt="ไฟล์ภาพจากการอัปเดต #{{ $i + 1 }}" loading="lazy" style="width:100%; max-height:180px; object-fit:contain; border-radius:6px;"></a>
                                                    @elseif (in_array($ext, ['mp4', 'mov', 'avi', 'mkv', 'webm'], true))
                                                        <video controls playsinline preload="metadata" style="width:100%; max-height:180px; border-radius:6px;">
                                                            <source src="{{ $previewUrl }}">
                                                            เบราว์เซอร์ไม่รองรับการเล่นวิดีโอนี้
                                                        </video>
                                                    @else
                                                        <div>ไฟล์อัปเดต #{{ $i + 1 }}</div>
                                                    @endif
                                                    <a href="{{ $downloadUrl }}" style="display:inline-block; margin-top:8px;">ดาวน์โหลด</a>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                                <div style="font-size:0.85rem; color:#6b7280; margin-top:6px;">โดย: {{ $u->user?->name ?? 'เจ้าหน้าที่' }} เมื่อ {{ $u->created_at->format('Y-m-d H:i') }}</div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div>ยังไม่มีการอัปเดต</div>
                @endif
            </div>
        </div>

        <div style="width:320px;">
            <h3>การจัดการ (Admin)</h3>
            <div>สถานะปัจจุบัน: <strong>{{ $repair->status_label }}</strong></div>
            <div style="margin-top:8px;">สถานะเสนอราคา: <strong>{{ $repair->quote_status_label }}</strong></div>
            <div style="margin-top:12px;">
                <form method="POST" action="{{ route('admin.repairs.quote', ['id' => $repair->id]) }}">
                    @csrf
                    <div class="form-group">
                        <label>ราคาเสนอ (บาท)</label>
                        <input type="number" step="0.01" min="0" name="quote_price" value="{{ old('quote_price', $repair->quote_price) }}" required>
                    </div>
                    <div class="form-group" style="margin-top:10px;">
                        <label>ข้อความถึงลูกค้า</label>
                        <textarea name="quote_message" rows="3">{{ old('quote_message', $repair->quote_message) }}</textarea>
                    </div>
                    <div style="margin-top:8px;"><button class="button-primary" type="submit">ส่งใบเสนอราคา</button></div>
                </form>
            </div>

            <div style="margin-top:16px;">
                <form method="POST" action="{{ route('admin.repairs.assign', ['id' => $repair->id]) }}">
                    @csrf
                    <div class="form-group" style="margin-top:10px;">
                        <label>มอบหมายให้ (อีเมลช่าง)</label>
                        <input type="email" name="assigned_to" value="{{ $repair->assigned_to ?? '' }}" placeholder="ใส่อีเมลช่าง เช่น tech@example.com">
                    </div>
                    <div style="margin-top:8px;"><button class="button-primary" type="submit">มอบหมายงาน</button></div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
