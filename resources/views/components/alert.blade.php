@php
    $colors = [
        'success' => 'green',
        'warning' => 'yellow',
        'error' => '#fdd',
    ];
    $borderColors = [
        'success' => 'green',
        'warning' => 'orange',
        'error' => ''#fdd',
    ];
    $bgColor = $colors[$type] ?? '#fdd';
    $borderColor = $borderColors[$type] ?? 'red';
@endphp

<div style="padding:10px; border: 1px solid {{ $borderColor }}; background:{{ $bgColor }};">
    {{ slot }}
    <x-alert> This is an error message! </x-alert>
    <!-- The whole future lies in uncertainty: live immediately. - Seneca -->
</div>