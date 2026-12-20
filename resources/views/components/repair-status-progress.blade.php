@php
    $statusGroup = $repair->status_group ?? 'unknown';
    $statusProgress = match ($statusGroup) {
        'waiting' => 25,
        'in_progress' => 75,
        'completed' => 100,
        default => 0,
    };
    $progressLabel = match ($statusGroup) {
        'waiting' => 'กำลังรอคิว',
        'in_progress' => 'กำลังดำเนินการ',
        'completed' => 'ดำเนินการเสร็จสิ้น',
        default => 'รอดำเนินการ',
    };
@endphp

@php
    $progressCssGroup = match ($statusGroup) {
        'waiting' => 'waiting',
        'in_progress' => 'working',
        'completed' => 'completed',
        default => 'unknown',
    };
@endphp
<section class="repair-progress repair-progress-{{ $progressCssGroup }} {{ isset($compact) && $compact ? 'repair-progress-compact' : '' }}" aria-label="สถานะงานซ่อม {{ $repair->status_label }}">
    <div class="repair-progress-heading">
        <div>
            <span class="repair-progress-kicker">สถานะงานซ่อม</span>
            <strong>{{ $progressLabel }}</strong>
        </div>
        <span class="repair-progress-percent">{{ $statusProgress }}%</span>
    </div>

    <div class="repair-progress-track" role="progressbar"
         aria-valuemin="0"
         aria-valuemax="100"
         aria-valuenow="{{ $statusProgress }}"
         aria-label="{{ $repair->status_label }}">
        <div class="repair-progress-fill" style="--progress: {{ $statusProgress }}%;"></div>
        <div class="repair-progress-glow" style="--progress: {{ $statusProgress }}%;"></div>
        <div class="repair-progress-marker" style="--progress: {{ $statusProgress }}%;" aria-hidden="true">
            <span></span>
        </div>
        <div class="repair-progress-scale" aria-hidden="true">
            <span style="--position:0%">0</span>
            <span style="--position:25%">25</span>
            <span style="--position:50%">50</span>
            <span style="--position:75%">75</span>
            <span style="--position:100%">100</span>
        </div>
    </div>

    <div class="repair-progress-steps">
        <div class="repair-progress-step {{ in_array($statusGroup, ['waiting', 'in_progress', 'completed'], true) ? 'is-active' : '' }} {{ $statusGroup === 'waiting' ? 'is-current' : '' }}">
            <span class="repair-progress-dot"></span>
            <strong>ระหว่างรอคิว</strong>
        </div>
        <div class="repair-progress-step {{ in_array($statusGroup, ['in_progress', 'completed'], true) ? 'is-active' : '' }} {{ $statusGroup === 'in_progress' ? 'is-current' : '' }}">
            <span class="repair-progress-dot"></span>
            <strong>กำลังดำเนินการ</strong>
        </div>
        <div class="repair-progress-step {{ $statusGroup === 'completed' ? 'is-active is-current' : '' }}">
            <span class="repair-progress-dot"></span>
            <strong>เสร็จสิ้น</strong>
        </div>
    </div>
</section>
