@props(['icon' => ''])

<h3 class="section-title">
    <i data-lucide="{{$icon}}"></i>
    {{ $slot }}
</h3>
