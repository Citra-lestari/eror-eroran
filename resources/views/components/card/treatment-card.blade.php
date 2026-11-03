@props(['image', 'imageAlt', 'duration', 'title', 'audience', 'features', 'buttonLabel', 'buttonHref'])

<article class="card-treatment flex h-full flex-col p-4 md:p-5">
  <img src="{{ $image }}" alt="{{ $imageAlt }}" loading="lazy" class="aspect-5/4 w-full rounded-md object-cover" />

  <span class="badge-duration mt-4 gap-1.5 self-start px-3 py-1.5 text-xs">
    <svg class="size-3.5" aria-hidden="true"><use href="#icon-timer" /></svg>
    {{ $duration }}
  </span>

  <h3 class="font-poppins mt-4 text-xl font-medium text-ink">{{ $title }}</h3>
  <p class="mt-2 text-sm font-light leading-snug text-muted">{{ $audience }}</p>

  <ul class="mb-6 mt-4 flex flex-col gap-3 text-xs font-light text-ink-soft">
    @foreach ($features as $feature)
    <li class="flex items-start gap-2.5">
      <svg class="mt-0.5 size-4 shrink-0 text-primary-500" aria-hidden="true"><use href="#icon-sparkle" /></svg>
      <span>{{ $feature }}</span>
    </li>
    @endforeach
  </ul>

  <x-ui.button :href="$buttonHref" class="mt-auto w-full py-3 text-sm">{{ $buttonLabel }}</x-ui.button>
</article>
