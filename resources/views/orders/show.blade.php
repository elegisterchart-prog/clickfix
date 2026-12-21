@extends('layouts.app')

@section('content')
<style>
    .order-tracking { padding:18px;border:1px solid rgba(145,188,229,.16);border-radius:18px;background:linear-gradient(155deg,rgba(20,34,53,.98),rgba(11,20,32,.98));color:#e8f0fa; }
    .order-tracking-header { display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px; }
    .order-status-badge { display:inline-flex;padding:6px 10px;border:1px solid rgba(99,216,255,.18);border-radius:999px;background:rgba(99,216,255,.08);color:#63d8ff;font-size:.82rem;font-weight:800; }
    .order-status-cancelled { border-color:rgba(255,154,163,.20);background:rgba(255,154,163,.08);color:#ff9aa3; }
    .order-status-completed,.order-status-dispatched { border-color:rgba(115,229,179,.20);background:rgba(115,229,179,.08);color:#73e5b3; }
    .order-timeline { position:relative;display:grid;gap:0;margin:0;padding:0;list-style:none; }
    .order-timeline-step { position:relative;display:grid;grid-template-columns:34px 1fr;gap:10px;min-height:62px; }
    .order-timeline-step:not(:last-child)::before { content:"";position:absolute;left:12px;top:26px;width:2px;height:36px;background:#26384d; }
    .order-timeline-step.is-complete:not(:last-child)::before { background:linear-gradient(#73e5b3,#63d8ff); }
    .order-timeline-dot { z-index:1;display:grid;width:26px;height:26px;margin-top:2px;place-items:center;border:2px solid #71879f;border-radius:50%;background:#101a28;color:#71879f;font-size:.72rem;font-weight:900; }
    .order-timeline-step.is-complete .order-timeline-dot { border-color:#63d8ff;background:#63d8ff;color:#07121d;box-shadow:0 0 14px rgba(99,216,255,.35); }
    .order-timeline-step.is-current .order-timeline-dot { border-color:#73e5b3;background:#73e5b3;animation:order-status-pulse 1.8s ease-out infinite; }
    .order-timeline-content strong { color:#dcecf9;font-size:.92rem; }
    .order-timeline-content p { margin:4px 0 0;color:#93a7be;font-size:.82rem;line-height:1.5; }
    @keyframes order-status-pulse { 0%{box-shadow:0 0 0 0 rgba(115,229,179,.55)}70%{box-shadow:0 0 0 9px rgba(115,229,179,0)}100%{box-shadow:0 0 0 0 rgba(115,229,179,0)} }
</style>
<div class="card">
    <a href="{{ route('orders.index') }}" class="button-secondary" style="margin-bottom:12px; display:inline-block;">ย้อนกลับ</a>
    <h2>รายละเอียดคำสั่งซื้อ #{{ $order->id }}</h2>

    @php
        $trackingSteps = [
            ['status' => 'new', 'label' => 'รอชำระเงิน'],
            ['status' => 'paid', 'label' => 'ชำระเงินแล้ว'],
            ['status' => 'processing', 'label' => 'กำลังเตรียมสินค้า'],
            ['status' => 'awaiting_test', 'label' => 'ทดสอบ/ตรวจสอบ'],
            ['status' => 'dispatched', 'label' => 'จัดส่งแล้ว'],
            ['status' => 'completed', 'label' => 'สำเร็จ'],
        ];
        $currentStep = $order->status_step;
        $statusUpdatesByStatus = $order->statusUpdates->keyBy('status');
        $lastUpdate = $order->statusUpdates->last();
    @endphp

    <div class="order-tracking" style="margin:16px 0;">
        <div class="order-tracking-header">
            <div>
                <div style="color:#93a7be;font-size:.82rem;">ติดตามสถานะคำสั่งซื้อ</div>
                <strong style="font-size:1.1rem;">{{ $order->status_label }}</strong>
            </div>
            <span class="order-status-badge order-status-{{ $order->status }}">{{ $order->status_label }}</span>
        </div>

        @if ($order->status === 'cancelled')
            <div class="order-status-badge order-status-cancelled">คำสั่งซื้อถูกยกเลิก</div>
        @else
            <ol class="order-timeline">
                @foreach ($trackingSteps as $index => $step)
                    @php
                        $stepNumber = $index + 1;
                        $update = $statusUpdatesByStatus->get($step['status']);
                        $isComplete = $currentStep > $stepNumber;
                        $isCurrent = $currentStep === $stepNumber;
                    @endphp
                    <li class="order-timeline-step {{ $isComplete ? 'is-complete' : '' }} {{ $isCurrent ? 'is-current' : '' }}">
                        <span class="order-timeline-dot">{{ $isComplete || $isCurrent ? '✓' : $stepNumber }}</span>
                        <div class="order-timeline-content">
                            <strong>{{ $step['label'] }}</strong>
                            @if ($update)
                                <p>{{ $update->note ?: 'อัปเดตเมื่อ '.$update->created_at->format('d/m/Y H:i') }}</p>
                                @if ($update->updater)
                                    <p>โดย {{ $update->updater->name }}</p>
                                @endif
                            @elseif ($isCurrent)
                                <p>อยู่ระหว่างขั้นตอนนี้</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        @endif
    </div>

    <div style="display:flex; gap:20px; margin-top:12px; flex-wrap:wrap;">
        <div style="flex:1; min-width:280px;">
            <h3>ข้อมูลลูกค้า</h3>
            <div>ชื่อ: {{ $order->name ?? ($order->user?->name ?? '-') }}</div>
            <div>อีเมล: {{ $order->email ?? ($order->user?->email ?? '-') }}</div>
            <div>เบอร์: {{ $order->phone ?? '-' }}</div>

            <h3 style="margin-top:16px;">รายการ</h3>
            <div style="background:#f8fafc; padding:12px; border-radius:8px;">
                @foreach ($order->items as $item)
                    <div style="margin-bottom:16px; padding-bottom:12px; border-bottom:1px solid #dbeafe;">
                        <strong>{{ $item['name'] }}</strong>
                        <div style="color:#475569; font-size:0.95rem; margin-top:4px;">จำนวน: {{ count($item['components']) }} · {{ number_format($item['total'], 2) }} บาท</div>
                        @if (!empty($item['components']) && is_array($item['components']))
                            <div style="margin-top:10px; margin-left:6px;">
                                @foreach ($item['components'] as $component)
                                    <div style="margin-bottom:6px;">
                                        <span style="font-weight:600;">{{ $component['section'] ?? '-' }}</span>
                                        <span style="color:#475569;">: {{ $component['option']['name'] ?? '-' }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <h3 style="margin-top:16px;">ไฟล์ที่อัปโหลด</h3>
            <div>
                @if ($order->attachments && count($order->attachments))
                    <ul>
                        @foreach ($order->attachments as $i => $p)
                            <li><a href="{{ Storage::url($p) }}" target="_blank">ไฟล์ที่ {{ $i + 1 }}</a></li>
                        @endforeach
                    </ul>
                @else
                    <div>ยังไม่มีไฟล์</div>
                @endif
            </div>
        </div>

        <div style="width:360px;">
            <h3>สถานะคำสั่งซื้อ</h3>
            <div style="padding:12px; border-radius:8px; background:#fff; border:1px solid #e2e8f0;">
                <strong>{{ $order->status_label }}</strong>
                <div style="margin-top:8px; color:#64748b;">วันที่สั่งซื้อ: {{ $order->created_at?->format('Y-m-d H:i') ?? '-' }}</div>
                <div style="margin-top:8px;">หมายเหตุ: {{ $order->notes ?? '-' }}</div>

                @if (($order->status ?? '') !== 'cancelled' && ! empty($promptPaySvg))
                    <div style="margin-top:16px;text-align:center;">
                        <div style="font-weight:800;color:#172033;">สแกนชำระเงิน PromptPay</div>
                        <div style="margin:8px 0;font-size:1.35rem;font-weight:900;color:#0f766e;">{{ number_format($order->total, 2) }} บาท</div>
                        <div style="width:220px;max-width:100%;margin:0 auto;padding:12px;border:1px solid #dbe4ef;border-radius:16px;background:#fff;">
                            <img src="{{ $promptPaySvg }}" alt="QR PromptPay ยอด {{ number_format($order->total, 2) }} บาท" style="display:block;width:100%;height:auto;">
                        </div>
                        <div style="margin-top:8px;font-size:.85rem;color:#64748b;">เลข PromptPay: {{ config('payment.promptpay_id') }}</div>
                    </div>
                @endif

                @if (($order->status ?? '') !== 'cancelled')
                    <form method="POST" action="{{ route('orders.cancel', ['id' => $order->id]) }}" style="margin-top:16px;">
                        @csrf
                        <button type="submit" class="button-danger" onclick="return confirm('คุณต้องการยกเลิกคำสั่งซื้อนี้หรือไม่?')">
                            ยกเลิกการสั่งซื้อ
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
