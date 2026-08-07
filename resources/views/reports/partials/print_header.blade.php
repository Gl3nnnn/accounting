<div class="print-only report-print-header">
    <div class="company">{{ config('app.name', '') }}</div>
    @if(!empty($subtitle))
        <div class="subtitle">{{ $subtitle }}</div>
    @endif
    <div class="title">{{ $title }}</div>
    <div class="meta">
        @if(!empty($periodLabel))
            <span>Period: {{ $periodLabel }}</span>
        @endif
        <span>Printed: {{ now()->format('F j, Y h:i A') }}</span>
    </div>
</div>
