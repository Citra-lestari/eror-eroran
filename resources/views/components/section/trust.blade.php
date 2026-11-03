@props(['description'])

<section id="about" class="scroll-mt-4" aria-labelledby="trust-title">
  <div class="mx-auto max-w-7xl px-5 pb-12 md:px-gutter md:pb-16 lg:px-14">

    <div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
      <div data-aos="fade-right" data-aos-duration="800">
        <h2 id="trust-title" class="font-poppins text-3xl font-semibold leading-snug text-ink lg:text-4xl">
          {{ $title }}
        </h2>
        <p class="mt-4 max-w-sm text-sm font-light leading-relaxed text-muted">
          {{ $description }}
        </p>
      </div>

      <ul class="grid grid-cols-3 gap-4 md:gap-8 lg:flex lg:gap-8">
        {{ $stats }}
      </ul>
    </div>

    <ul class="mt-8 grid gap-4 md:mt-10 md:grid-cols-3 lg:gap-6">
      {{ $features }}
    </ul>
  </div>
</section>
