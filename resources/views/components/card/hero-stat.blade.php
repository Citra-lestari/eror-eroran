@props(['value', 'label', 'delay' => 0, 'tone' => 'light'])

@php
    $iconStyles = [
        'dark'  => 'shrink-0 text-ink lg:mt-1.5',
        'light' => 'shrink-0 text-subtle lg:mt-1.5',
    ][$tone];
@endphp

<li data-aos="fade-up" data-aos-delay="{{ $delay }}" data-aos-duration="700" class="flex flex-col gap-2 lg:flex-row lg:items-start lg:gap-10">
  <span class="{{ $iconStyles }}">
    {{ $icon }}
  </span>
  <div>
    <p class="stat-number font-poppins text-3xl md:text-4xl">{{ $value }}</p>
    <p class="mt-1 text-xs font-light leading-snug text-muted md:text-sm lg:w-32">{{ $label }}</p>
  </div>
</li>
