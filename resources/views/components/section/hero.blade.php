@props(['image', 'imageAlt', 'description', 'primaryLabel', 'primaryHref', 'secondaryLabel', 'secondaryHref'])

<section class="mx-auto flex max-w-7xl flex-col lg:grid lg:grid-cols-1" aria-labelledby="hero-title">

  <!-- 1. Teks + CTA -->
  <div class="relative z-10 order-1 px-5 pt-6 md:px-gutter md:pt-10 lg:col-start-1 lg:row-start-1 lg:self-start lg:px-14 lg:pt-10">
    <h1 id="hero-title" data-aos="fade-up" data-aos-duration="800" class="font-poppins text-4xl font-semibold leading-snug text-ink md:max-w-xl md:text-5xl lg:text-4xl xl:text-5xl">
      {{ $title }}
    </h1>

    <p data-aos="fade-up" data-aos-duration="800" data-aos-delay="150" class="mt-4 max-w-xs text-sm font-light leading-relaxed text-muted md:max-w-sm lg:max-w-xs">
      {{ $description }}
    </p>

    <div data-aos="fade-up" data-aos-duration="800" data-aos-delay="300" class="mt-6 flex items-center gap-5">
      <x-ui.button :href="$primaryHref" class="px-5 py-2.5 text-sm">{{ $primaryLabel }}</x-ui.button>
      <a href="{{ $secondaryHref }}" class="btn-link text-sm">
        {{ $secondaryLabel }}
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M5 12h14M13 6l6 6-6 6" />
        </svg>
      </a>
    </div>
  </div>

  <!-- 2. Foto hero (disembunyikan di mobile) -->
  <div class="relative order-2 mt-6 hidden md:block lg:col-start-1 lg:row-start-1 lg:mt-0">
    <img
      src="{{ $image }}"
      alt="{{ $imageAlt }}"
      class="block h-auto w-full select-none"
      draggable="false"
    />
  </div>

  <!-- 3. Statistik -->
  <div class="relative z-10 order-3 px-5 pb-10 pt-8 md:px-gutter lg:col-start-1 lg:row-start-1 lg:self-end lg:justify-self-end lg:px-14 lg:pb-12 lg:pt-0">
    <ul class="grid grid-cols-3 gap-4 border-t border-line pt-6 md:gap-8 lg:grid-cols-1 lg:gap-7 lg:border-0 lg:pt-0">
      {{ $stats }}
    </ul>
  </div>
</section>
