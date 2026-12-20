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
<style>
    .repair-progress {
        --repair-progress: {{ $statusProgress }}%;
        position: relative;
        margin: 18px 0;
        padding: 22px;
        overflow: hidden;
        border: 1px solid rgba(99, 216, 255, .18);
        border-radius: 22px;
        background: linear-gradient(145deg, rgba(20, 34, 53, .98), rgba(11, 20, 32, .98));
        box-shadow: 0 18px 46px rgba(0, 0, 0, .22);
        color: #e8f0fa;
    }
    .repair-progress-heading { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; margin-bottom: 18px; }
    .repair-progress-heading div { display: grid; gap: 4px; }
    .repair-progress-kicker { color: #a7b5c8; font-size: .82rem; letter-spacing: .08em; text-transform: uppercase; }
    .repair-progress-heading strong { color: #e8f0fa; font-size: 1.12rem; }
    .repair-progress-percent { min-width: 58px; padding: 7px 10px; border: 1px solid rgba(99, 216, 255, .18); border-radius: 999px; background: rgba(99, 216, 255, .08); color: #9ae8ff; text-align: center; font-weight: 800; }
    .repair-progress-track { position: relative; height: 10px; margin: 28px 8px 42px; border-radius: 999px; background: #26384d; box-shadow: inset 0 1px 4px rgba(0, 0, 0, .35); }
    .repair-progress-fill { width: var(--repair-progress); height: 100%; border-radius: inherit; background: linear-gradient(90deg, #73e5b3 0%, #63d8ff 58%, #b7a5ff 100%); box-shadow: 0 0 18px rgba(99, 216, 255, .38); animation: repair-progress-grow 1.05s cubic-bezier(.2, .8, .2, 1) both; }
    .repair-progress-glow { position: absolute; left: 0; bottom: 50%; width: var(--repair-progress); height: 2px; transform: translateY(50%); border-radius: 999px; background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .95), transparent); animation: repair-progress-shimmer 2.4s ease-in-out infinite; }
    .repair-progress-marker { position: absolute; left: var(--repair-progress); top: 50%; width: 28px; height: 28px; transform: translate(-50%, -50%); border: 4px solid #f2fbff; border-radius: 50%; background: #63d8ff; box-shadow: 0 0 0 7px rgba(99, 216, 255, .12), 0 0 24px rgba(99, 216, 255, .72); animation: repair-progress-marker-pulse 2s ease-in-out infinite; }
    .repair-progress-marker span { position: absolute; inset: 7px; border-radius: 50%; background: #fff; }
    .repair-progress-scale { position: static; }
    .repair-progress-scale span { position: absolute; left: var(--position); top: 20px; transform: translateX(-50%); color: #8fa3ba; font-size: .78rem; }
    .repair-progress-steps { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; align-items: start; }
    .repair-progress-step { display: flex; align-items: center; gap: 8px; color: #71879f; font-size: .9rem; }
    .repair-progress-step:nth-child(1) { justify-content: flex-start; text-align: left; }
    .repair-progress-step:nth-child(2) { justify-content: center; text-align: center; }
    .repair-progress-step:nth-child(3) { justify-content: flex-end; text-align: right; }
    .repair-progress-dot { display: block; width: 9px; height: 9px; flex: 0 0 9px; border: 2px solid #71879f; border-radius: 50%; background: #101a28; }
    .repair-progress-step.is-active { color: #d8e8f7; }
    .repair-progress-step.is-active .repair-progress-dot { border-color: #63d8ff; background: #63d8ff; box-shadow: 0 0 12px rgba(99, 216, 255, .48); }
    .repair-progress-step.is-current .repair-progress-dot { animation: repair-progress-dot-pulse 1.8s ease-out infinite; }
    .repair-progress-completed { border-color: rgba(115, 229, 179, .24); }
    .repair-progress-completed .repair-progress-fill { background: linear-gradient(90deg, #63d8ff, #73e5b3); }
    .repair-progress-completed .repair-progress-marker { background: #73e5b3; box-shadow: 0 0 0 7px rgba(115, 229, 179, .12), 0 0 24px rgba(115, 229, 179, .62); }
    .repair-progress-compact { margin: 14px 0 0; padding: 14px 16px 12px; border-radius: 16px; }
    .repair-progress-compact .repair-progress-heading { margin-bottom: 8px; }
    .repair-progress-compact .repair-progress-kicker { display: none; }
    .repair-progress-compact .repair-progress-heading strong { font-size: .96rem; }
    .repair-progress-compact .repair-progress-track { height: 8px; margin: 20px 8px 34px; }
    .repair-progress-compact .repair-progress-marker { width: 22px; height: 22px; border-width: 3px; }
    .repair-progress-compact .repair-progress-marker span { inset: 6px; }
    .repair-progress-compact .repair-progress-scale span { top: 16px; font-size: .68rem; }
    .repair-progress-compact .repair-progress-steps { font-size: .78rem; }
    @keyframes repair-progress-grow { from { width: 0; } to { width: var(--repair-progress); } }
    @keyframes repair-progress-shimmer { 0%, 100% { opacity: .12; transform: translateY(50%) translateX(-35%); } 50% { opacity: .9; transform: translateY(50%) translateX(35%); } }
    @keyframes repair-progress-marker-pulse { 0%, 100% { transform: translate(-50%, -50%) scale(1); } 50% { transform: translate(-50%, -50%) scale(1.08); } }
    @keyframes repair-progress-dot-pulse { 0% { box-shadow: 0 0 0 0 rgba(99, 216, 255, .5); } 70% { box-shadow: 0 0 0 8px rgba(99, 216, 255, 0); } 100% { box-shadow: 0 0 0 0 rgba(99, 216, 255, 0); } }
    @media (max-width: 600px) {
        .repair-progress { padding: 16px 14px; border-radius: 18px; }
        .repair-progress-track { margin-right: 5px; margin-left: 5px; }
        .repair-progress-step { display: grid; justify-items: start; gap: 6px; font-size: .76rem; }
        .repair-progress-step:nth-child(2) { justify-items: center; }
        .repair-progress-step:nth-child(3) { justify-items: end; }
        .repair-progress-step strong { line-height: 1.15; }
    }
    @media (prefers-reduced-motion: reduce) {
        .repair-progress-fill,
        .repair-progress-glow,
        .repair-progress-marker,
        .repair-progress-step.is-current .repair-progress-dot { animation: none !important; }
    }
</style>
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
