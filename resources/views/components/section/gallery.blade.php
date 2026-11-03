@props(['description'])

<section aria-labelledby="gallery-title" class="py-16 md:py-24 lg:py-section">
    <div class="mx-auto max-w-xl px-4 sm:max-w-none sm:px-6 lg:px-gutter xl:max-w-7xl 2xl:max-w-[88rem]">

    <!-- Header: judul kiri, deskripsi kanan -->
    <header class="mb-8 flex flex-col gap-4 md:mb-10 md:flex-row md:items-center md:justify-between md:gap-8 lg:mb-12">
        <h2
        id="gallery-title"
        data-aos="fade-right" data-aos-duration="800"
        class="animate-fade-in motion-reduce:animate-none font-heading text-3xl font-bold text-ink sm:text-4xl"
        >
        {{ $title }}
        </h2>

        <p data-aos="fade-left" data-aos-duration="800" data-aos-delay="150" class="animate-fade-in motion-reduce:animate-none max-w-xs text-xs font-light text-muted md:max-w-[17rem] lg:max-w-xs lg:text-sm">
        {{ $description }}
        </p>
    </header>

    <!--
        Grid:
        - Mobile (<md)  : 2 kolom. Urutan: Before | After, lalu During (full width), per orang.
        - Tablet & atas : 3 kolom (1fr · 2fr · 1fr), 2 baris -> Before | During | After.
    -->
    <div
        class="grid grid-cols-2 gap-2 md:grid-cols-[1fr_2fr_1fr] md:auto-rows-[clamp(14rem,22vw,22rem)] md:gap-2.5 lg:gap-3"
    >
        {{ $slot }}
    </div>
    </div>
</section>
