@props(['description'])

<section id="services" class="mx-auto max-w-7xl pb-16 pt-10 md:pb-20 md:pt-16 lg:py-section" aria-labelledby="treatments-title">

  <div class="flex flex-col gap-3 px-5 md:px-gutter lg:flex-row lg:items-center lg:justify-between lg:px-14">
    <h2 id="treatments-title" data-aos="fade-right" data-aos-duration="800" class="font-poppins text-3xl font-semibold leading-snug text-ink md:text-4xl">
      {{ $title }}
    </h2>
    <p data-aos="fade-left" data-aos-duration="800" data-aos-delay="150" class="max-w-xs text-sm font-light leading-relaxed text-muted lg:max-w-[19rem]">
      {{ $description }}
    </p>
  </div>

  <div class="mt-8 lg:mt-12 lg:px-14">
    <div id="treatments-swiper" class="swiper -my-3 py-3">
      <div class="swiper-wrapper">
        {{ $slot }}
      </div>
    </div>
  </div>
</section>

@push('scripts')
  <script>
    // Treatments slider: mobile 1.5, tablet 2.5, desktop 4
    new Swiper('#treatments-swiper', {
      slidesPerView: 1.5,
      spaceBetween: 16,
      slidesOffsetBefore: 20,
      slidesOffsetAfter: 20,
      grabCursor: true,
      breakpoints: {
        768:  { slidesPerView: 2.5, spaceBetween: 20, slidesOffsetBefore: 32, slidesOffsetAfter: 32 },
        1024: { slidesPerView: 4,   spaceBetween: 20, slidesOffsetBefore: 0,  slidesOffsetAfter: 0 }
      }
    });
  </script>
@endpush
