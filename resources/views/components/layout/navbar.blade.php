@props(['brand', 'brandLabel', 'links', 'ctaLabel', 'ctaHref'])

<header class="relative z-30">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-5 md:px-gutter lg:grid lg:grid-cols-[1fr_auto_1fr] lg:px-14">

    <!-- Logo -->
    <a href="#" class="flex items-center gap-2" aria-label="{{ $brandLabel }}">
        <svg viewBox="0 0 32 32" class="size-7 text-primary-600" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
        <g>
            <ellipse cx="16" cy="8.5" rx="3.2" ry="5.5" />
            <ellipse cx="16" cy="8.5" rx="3.2" ry="5.5" transform="rotate(60 16 16)" />
            <ellipse cx="16" cy="8.5" rx="3.2" ry="5.5" transform="rotate(120 16 16)" />
            <ellipse cx="16" cy="8.5" rx="3.2" ry="5.5" transform="rotate(180 16 16)" />
            <ellipse cx="16" cy="8.5" rx="3.2" ry="5.5" transform="rotate(240 16 16)" />
            <ellipse cx="16" cy="8.5" rx="3.2" ry="5.5" transform="rotate(300 16 16)" />
        </g>
        </svg>
        <span class="font-poppins text-xl font-semibold text-ink">{{ $brand }}</span>
    </a>

    <!-- Nav desktop -->
    <nav class="hidden lg:block" aria-label="Main navigation">
        <ul class="flex items-center gap-6 text-sm">
        @foreach ($links as $link)
            @if ($loop->first)
                <li><a href="{{ $link->href }}" aria-current="page" class="border-b border-primary-600 pb-1 text-primary-600">{{ $link->label }}</a></li>
            @else
                <li><a href="{{ $link->href }}" class="pb-1 text-subtle transition-colors hover:text-ink">{{ $link->label }}</a></li>
            @endif
        @endforeach
        </ul>
    </nav>

    <!-- CTA desktop -->
    <x-ui.button :href="$ctaHref" class="hidden px-5 py-2.5 text-sm lg:inline-flex lg:justify-self-end">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="3" y="4.5" width="18" height="16" rx="2.5" />
        <path d="M3 9.5h18M8 2.5v4M16 2.5v4" />
        </svg>
        {{ $ctaLabel }}
    </x-ui.button>

    <!-- Hamburger (mobile & tablet) -->
    <button id="menu-toggle" type="button" class="-mr-2 inline-flex size-10 items-center justify-center rounded-sm text-ink transition-colors hover:bg-tint-soft lg:hidden" aria-controls="mobile-menu" aria-expanded="false" aria-label="Toggle menu">
        <svg id="icon-open" class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
        <path d="M4 7h16M4 12h16M4 17h16" />
        </svg>
        <svg id="icon-close" class="hidden size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
        <path d="M6 6l12 12M18 6L6 18" />
        </svg>
    </button>
    </div>

    <!-- Menu mobile & tablet -->
    <div id="mobile-menu" class="hidden border-t border-line bg-canvas px-5 pb-6 pt-2 md:px-gutter lg:hidden">
    <ul class="flex flex-col text-sm">
        @foreach ($links as $link)
            @if ($loop->first)
                <li><a href="{{ $link->href }}" aria-current="page" class="block border-b border-line py-3 font-medium text-primary-600">{{ $link->label }}</a></li>
            @elseif ($loop->last)
                <li><a href="{{ $link->href }}" class="block py-3 text-muted transition-colors hover:text-ink">{{ $link->label }}</a></li>
            @else
                <li><a href="{{ $link->href }}" class="block border-b border-line py-3 text-muted transition-colors hover:text-ink">{{ $link->label }}</a></li>
            @endif
        @endforeach
    </ul>
    <x-ui.button :href="$ctaHref" class="mt-3 w-full px-5 py-3 text-sm md:w-auto">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <rect x="3" y="4.5" width="18" height="16" rx="2.5" />
        <path d="M3 9.5h18M8 2.5v4M16 2.5v4" />
        </svg>
        {{ $ctaLabel }}
    </x-ui.button>
    </div>
</header>

@push('scripts')
  <script>
    // Toggle menu mobile & tablet
    const toggle = document.getElementById('menu-toggle');
    const menu = document.getElementById('mobile-menu');
    const iconOpen = document.getElementById('icon-open');
    const iconClose = document.getElementById('icon-close');

    toggle.addEventListener('click', () => {
      const isOpen = menu.classList.toggle('hidden') === false;
      toggle.setAttribute('aria-expanded', String(isOpen));
      iconOpen.classList.toggle('hidden', isOpen);
      iconClose.classList.toggle('hidden', !isOpen);
    });
  </script>
@endpush
