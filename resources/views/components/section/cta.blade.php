@props(['image', 'imageAlt', 'description', 'primaryLabel', 'primaryHref', 'secondaryLabel', 'secondaryHref'])

<section aria-labelledby="cta-title" class="py-16 md:py-24 lg:py-section">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-gutter 2xl:max-w-[88rem]">

    <div data-aos="fade-up" data-aos-duration="900" class="animate-fade-in motion-reduce:animate-none relative isolate overflow-hidden rounded-lg bg-canvas md:min-h-[22rem] lg:min-h-[23.75rem] xl:min-h-[26rem] 2xl:min-h-[28rem]">

        <!-- Foto latar. Ganti src dengan foto asli (wajah pasien sebaiknya berada di sisi kanan). -->
        <img
        src="{{ $image }}"
        alt="{{ $imageAlt }}"
        loading="lazy"
        class="absolute inset-0 -z-20 h-full w-full object-cover object-[70%_top] md:object-right"
        />

        <!-- Overlay gradasi: mobile dari bawah ke atas, tablet+ dari kiri ke kanan -->
        <div
        aria-hidden="true"
        class="absolute inset-0 -z-10 bg-[linear-gradient(to_top,var(--color-canvas)_0%,var(--color-canvas)_55%,transparent_100%)] md:bg-[linear-gradient(to_right,var(--color-canvas)_0%,var(--color-canvas)_32%,transparent_62%)]"
        ></div>

        <!-- Konten -->
        <div class="flex h-full min-h-[inherit] flex-col justify-end px-5 pb-8 pt-56 sm:px-8 sm:pt-72 md:justify-center md:px-10 md:py-12 lg:pl-12 xl:pl-16">
        <div class="max-w-md md:max-w-[22rem] lg:max-w-sm xl:max-w-md">
            <h2 id="cta-title" class="font-heading text-3xl font-bold text-ink-soft md:text-4xl">
            {{ $title }}
            </h2>

            <p class="mt-3 max-w-sm text-xs font-light text-muted md:mt-4 md:text-sm xl:max-w-md">
            {{ $description }}
            </p>

            <div class="mt-5 flex flex-wrap gap-3 md:mt-6">
            <!-- Tombol utama (komponen .btn-primary dari token) -->
            <x-ui.button :href="$primaryHref" class="flex-1 sm:flex-none">
                <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                </svg>
                {{ $primaryLabel }}
            </x-ui.button>

            <!-- Tombol outline -->
            <a
                href="{{ $secondaryHref }}"
                class="inline-flex flex-1 items-center justify-center rounded-sm border border-primary-600 bg-surface/40 px-4 py-2 text-xs font-medium text-primary-600 transition-colors duration-200 hover:bg-primary-50 sm:flex-none"
            >
                {{ $secondaryLabel }}
            </a>
            </div>
        </div>
        </div>

    </div>
    </div>
</section>
