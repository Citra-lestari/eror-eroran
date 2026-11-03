@props(['image', 'alt', 'caption', 'order', 'aos' => 'fade-up', 'delay' => 0, 'animationDelay' => null])

@php
    $figureStyles = [
        1 => 'group animate-fade-in motion-reduce:animate-none relative order-1 aspect-[4/5] overflow-hidden rounded-md bg-tint md:order-none md:aspect-auto',
        2 => 'group animate-fade-in motion-reduce:animate-none relative order-2 aspect-[4/5] overflow-hidden rounded-md bg-tint md:order-none md:aspect-auto',
        3 => 'group animate-fade-in motion-reduce:animate-none relative order-3 col-span-2 aspect-[16/10] overflow-hidden rounded-md bg-tint md:order-none md:col-span-1 md:aspect-auto',
        4 => 'group animate-fade-in motion-reduce:animate-none relative order-4 aspect-[4/5] overflow-hidden rounded-md bg-tint md:order-none md:aspect-auto',
        5 => 'group animate-fade-in motion-reduce:animate-none relative order-5 aspect-[4/5] overflow-hidden rounded-md bg-tint md:order-none md:aspect-auto',
        6 => 'group animate-fade-in motion-reduce:animate-none relative order-6 col-span-2 aspect-[16/10] overflow-hidden rounded-md bg-tint md:order-none md:col-span-1 md:aspect-auto',
    ][$order];
@endphp

<figure data-aos="{{ $aos }}" data-aos-duration="700" data-aos-delay="{{ $delay }}" class="{{ $figureStyles }}" @if ($animationDelay) style="animation-delay:{{ $animationDelay }}" @endif>
<img
    src="{{ $image }}"
    alt="{{ $alt }}"
    loading="lazy"
    class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-smooth group-hover:scale-105"
/>
<figcaption class="absolute bottom-2.5 left-2.5 rounded-pill border border-white/40 bg-white/20 px-3.5 py-1.5 font-heading text-xs text-white backdrop-blur-md sm:bottom-3 sm:left-3 md:text-sm">
    {{ $caption }}
</figcaption>
</figure>
