@props(['description'])

<section id="testimonials" class="mx-auto max-w-7xl pb-16 md:pb-20 lg:pb-section" aria-labelledby="testimonials-title">

  <div class="px-5 text-center md:px-gutter lg:px-14">
    <h2 id="testimonials-title" data-aos="fade-up" data-aos-duration="800" class="font-poppins text-3xl font-semibold leading-snug text-ink md:text-4xl">
      {{ $title }}
    </h2>
    <p data-aos="fade-up" data-aos-duration="800" data-aos-delay="150" class="mx-auto mt-4 max-w-xl text-sm font-light leading-relaxed text-muted">
      {{ $description }}
    </p>
  </div>

  <div class="mt-8 lg:mt-12 lg:px-14">
    <div id="testimonials-swiper" class="swiper">
      <div class="swiper-wrapper">
        {{ $slot }}
      </div>
    </div>
    <div id="testimonials-pagination" class="swiper-pagination"></div>
  </div>
</section>

@push('scripts')
  <script>
    // Testimonials slider: mobile 1.5, tablet 2.5, desktop 4
    new Swiper('#testimonials-swiper', {
      slidesPerView: 1.5,
      spaceBetween: 16,
      slidesOffsetBefore: 20,
      slidesOffsetAfter: 20,
      grabCursor: true,
      pagination: { el: '#testimonials-pagination', clickable: true },
      breakpoints: {
        768:  { slidesPerView: 2.5, spaceBetween: 20, slidesOffsetBefore: 32, slidesOffsetAfter: 32 },
        1024: { slidesPerView: 4,   spaceBetween: 24, slidesOffsetBefore: 0,  slidesOffsetAfter: 0 }
      }
    });
  </script>
@endpush
