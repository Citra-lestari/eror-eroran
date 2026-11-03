@props(['title', 'description', 'delay' => 0, 'variant' => 'default'])

@php
    $articleStyles = [
        'highlight' => 'h-full rounded-lg border border-primary-200 bg-tint-soft p-5 transition-colors hover:bg-tint-soft lg:p-7',
        'default'   => 'h-full rounded-lg border border-primary-200 bg-surface p-5 transition-colors hover:bg-tint-soft lg:p-7',
    ][$variant];
@endphp

<li data-aos="fade-up" data-aos-duration="700" data-aos-delay="{{ $delay }}">
  <article class="{{ $articleStyles }}">
    {{ $icon }}
    <h3 class="font-poppins mt-5 text-lg font-medium leading-snug text-ink xl:text-xl">{{ $title }}</h3>
    <p class="mt-3 text-sm font-light leading-relaxed text-muted">{{ $description }}</p>
  </article>
</li>
