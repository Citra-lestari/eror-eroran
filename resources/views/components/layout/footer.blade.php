@props(['brand', 'brandLabel', 'description', 'linkGroups', 'contactTitle', 'contactLinks', 'copyright', 'legalLinks'])

<footer class="bg-canvas py-12 md:py-16 lg:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-gutter 2xl:max-w-[88rem]">

    <!-- Baris atas: brand + navigasi -->
    <div class="grid gap-10 lg:grid-cols-[1fr_auto] lg:gap-16 xl:gap-24">

        <!-- Brand -->
        <div class="max-w-md xl:max-w-lg">
        <a href="/" class="inline-flex items-center gap-2.5" aria-label="{{ $brandLabel }}">
            <!-- Ikon logo (ganti dengan file logo asli) -->
            <svg class="size-6 text-primary-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <circle cx="12" cy="12" r="2.6" />
            <circle cx="12" cy="5.2" r="3.2" />
            <circle cx="12" cy="18.8" r="3.2" />
            <circle cx="5.9" cy="8.6" r="3.2" />
            <circle cx="18.1" cy="8.6" r="3.2" />
            <circle cx="5.9" cy="15.4" r="3.2" />
            <circle cx="18.1" cy="15.4" r="3.2" />
            </svg>
            <span class="font-heading text-xl font-bold tracking-tight text-ink">{{ $brand }}</span>
        </a>

        <p class="mt-5 text-sm font-light text-muted md:mt-6">
            {{ $description }}
        </p>
        </div>

        <!-- Kolom navigasi -->
        <nav aria-label="Footer" class="grid grid-cols-2 gap-x-8 gap-y-10 sm:grid-cols-3 md:gap-x-10 lg:gap-x-12">

        @foreach ($linkGroups as $group)
        <div>
            <h2 class="font-heading text-base font-medium text-ink">{{ $group->title }}</h2>
            <ul class="mt-3 space-y-2.5 text-sm font-light text-muted">
            @foreach ($group->links as $link)
            <li><a href="{{ $link->href }}" class="transition-colors hover:text-primary-600">{{ $link->label }}</a></li>
            @endforeach
            </ul>
        </div>
        @endforeach

        <div class="col-span-2 sm:col-span-1">
            <h2 class="font-heading text-base font-medium text-ink">{{ $contactTitle }}</h2>
            <ul class="mt-3 space-y-2.5 text-sm font-light text-muted">
            @foreach ($contactLinks as $link)
                @if ($link->wrap)
                <li><a href="{{ $link->href }}" class="break-words transition-colors hover:text-primary-600">{{ $link->label }}</a></li>
                @else
                <li><a href="{{ $link->href }}" class="transition-colors hover:text-primary-600">{{ $link->label }}</a></li>
                @endif
            @endforeach
            </ul>
        </div>

        </nav>
    </div>

    <!-- Baris bawah: copyright + legal -->
    <div class="mt-12 flex flex-col gap-4 text-xs font-light text-muted sm:text-sm md:mt-14 md:flex-row md:items-center md:justify-between lg:mt-16">
        <p>{{ $copyright }}</p>

        <nav aria-label="Legal">
        <ul class="flex flex-wrap gap-x-5 gap-y-2">
            @foreach ($legalLinks as $link)
            <li><a href="{{ $link->href }}" class="transition-colors hover:text-primary-600">{{ $link->label }}</a></li>
            @endforeach
        </ul>
        </nav>
    </div>

    </div>
</footer>
