@props([
    'image',
    'imageAlt',
    'description',
    'primaryLabel',
    'primaryHref',
    'secondaryLabel',
    'secondaryHref',
    'beforeImage',
    'beforeAlt',
    'beforeLabel',
    'afterImage',
    'afterAlt',
    'afterLabel',
])

<section id="results" class="mx-auto max-w-7xl px-5 pb-16 md:px-gutter md:pb-20 lg:px-14 lg:pb-section" aria-labelledby="results-title">
  <div class="grid items-center gap-10 lg:grid-cols-[5fr_7fr] lg:gap-16">

    <!-- Kiri: foto + teks -->
    <div data-aos="fade-right" data-aos-duration="900" class="md:grid md:grid-cols-2 md:items-center md:gap-8 lg:block">
      <img
        src="{{ $image }}"
        alt="{{ $imageAlt }}"
        loading="lazy"
        class="aspect-33/20 w-full rounded-md object-cover"
      />

      <div class="mt-6 md:mt-0 lg:mt-8">
        <h2 id="results-title" class="font-poppins text-3xl font-semibold leading-snug text-ink lg:text-4xl">
          {{ $title }}
        </h2>
        <p class="mt-4 max-w-md text-sm font-light leading-relaxed text-muted">
          {{ $description }}
        </p>
        <div class="mt-6 flex items-center gap-5">
          <x-ui.button :href="$primaryHref" class="px-5 py-2.5 text-sm">{{ $primaryLabel }}</x-ui.button>
          <a href="{{ $secondaryHref }}" class="btn-link text-sm">
            {{ $secondaryLabel }}
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M5 12h14M13 6l6 6-6 6" />
            </svg>
          </a>
        </div>
      </div>
    </div>

    <!-- Kanan: before / after slider -->
    <div
      data-aos="fade-left" data-aos-duration="900"
      id="ba"
      class="relative mx-auto aspect-620/530 w-full max-w-xl touch-pan-y select-none overflow-hidden [--pos:50%] lg:max-w-none"
    >
      <img src="{{ $afterImage }}" alt="{{ $afterAlt }}" draggable="false" loading="lazy" class="absolute inset-0 size-full object-cover" />
      <img
        src="{{ $beforeImage }}"
        alt="{{ $beforeAlt }}"
        draggable="false"
        loading="lazy"
        class="absolute inset-0 size-full object-cover [clip-path:inset(0_calc(100%_-_var(--pos))_0_0)]"
      />

      <!-- Garis pembagi -->
      <div class="pointer-events-none absolute bottom-[3%] left-(--pos) top-[2%] w-0.5 -translate-x-1/2 bg-white"></div>

      <!-- Handle -->
      <button
        id="ba-handle"
        type="button"
        role="slider"
        aria-label="Compare before and after"
        aria-valuemin="0"
        aria-valuemax="100"
        aria-valuenow="50"
        class="absolute left-(--pos) top-[41%] grid size-6 -translate-x-1/2 -translate-y-1/2 cursor-ew-resize place-items-center rounded-full bg-white text-ink shadow-card"
      >
        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="m9 6 6 6-6 6" />
        </svg>
      </button>

      <!-- Label -->
      <span class="pointer-events-none absolute bottom-[12%] left-[18.5%] rounded-xs bg-primary-600/75 px-2.5 py-1.5 text-xs font-medium text-white md:px-4 md:py-3 md:text-base">{{ $beforeLabel }}</span>
      <span class="pointer-events-none absolute bottom-[12%] right-[17.4%] rounded-xs bg-primary-600 px-2.5 py-1.5 text-xs font-medium text-white md:px-4 md:py-3 md:text-base">{{ $afterLabel }}</span>
    </div>

  </div>
</section>

@push('scripts')
  <script>
    // Before / after slider (drag atau tombol panah)
    (() => {
      const box = document.getElementById('ba');
      const handle = document.getElementById('ba-handle');
      let pos = 50, dragging = false;

      const setPos = (v) => {
        pos = Math.max(0, Math.min(100, v));
        box.style.setProperty('--pos', pos + '%');
        handle.setAttribute('aria-valuenow', Math.round(pos));
      };
      const fromEvent = (e) => {
        const r = box.getBoundingClientRect();
        setPos(((e.clientX - r.left) / r.width) * 100);
      };

      box.addEventListener('pointerdown', (e) => { dragging = true; box.setPointerCapture(e.pointerId); fromEvent(e); });
      box.addEventListener('pointermove', (e) => { if (dragging) fromEvent(e); });
      ['pointerup', 'pointercancel'].forEach((t) => box.addEventListener(t, () => { dragging = false; }));

      handle.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') { setPos(pos - 5); e.preventDefault(); }
        if (e.key === 'ArrowRight') { setPos(pos + 5); e.preventDefault(); }
      });
    })();
  </script>
@endpush
