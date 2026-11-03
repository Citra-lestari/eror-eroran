@props(['description'])

<section id="faq" class="mx-auto max-w-7xl px-5 pb-16 md:px-gutter md:pb-20 lg:px-14 lg:pb-section" aria-labelledby="faq-title">

  <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
    <h2 id="faq-title" data-aos="fade-right" data-aos-duration="800" class="font-poppins text-3xl font-semibold leading-snug text-ink md:text-4xl">
      {{ $title }}
    </h2>
    <p data-aos="fade-left" data-aos-duration="800" data-aos-delay="150" class="max-w-sm text-sm font-light leading-relaxed text-muted lg:max-w-xs">
      {{ $description }}
    </p>
  </div>

  <div class="mt-8 grid items-start gap-4 md:grid-cols-2 lg:mt-10 lg:gap-6">
    <div data-aos="fade-right" data-aos-duration="700" data-aos-delay="100" class="flex flex-col gap-4">
      {{ $left }}
    </div>
    <div data-aos="fade-left" data-aos-duration="700" data-aos-delay="100" class="flex flex-col gap-4">
      {{ $right }}
    </div>
  </div>
</section>
