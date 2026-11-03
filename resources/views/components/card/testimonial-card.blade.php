@props(['name', 'quote', 'avatar' => null, 'initials' => null])

<figure class="flex h-full flex-col rounded-lg border border-primary-200 bg-surface p-5 md:p-6">
  <figcaption class="flex items-center gap-3">
    @if ($avatar)
    <img src="{{ $avatar }}" alt="{{ $name }}" loading="lazy" class="size-10 shrink-0 rounded-full object-cover" />
    @else
    <span class="grid size-10 shrink-0 place-items-center rounded-full bg-tint text-sm font-medium text-primary-700" aria-hidden="true">{{ $initials }}</span>
    @endif
    <div>
      <p class="text-base font-medium leading-tight text-ink">{{ $name }}</p>
      <div class="mt-1 flex gap-0.5 text-primary-600" role="img" aria-label="5 out of 5 stars">
      <svg class="size-3.5"><use href="#icon-star" /></svg>
      <svg class="size-3.5"><use href="#icon-star" /></svg>
      <svg class="size-3.5"><use href="#icon-star" /></svg>
      <svg class="size-3.5"><use href="#icon-star" /></svg>
      <svg class="size-3.5"><use href="#icon-star" /></svg>
      </div>
    </div>
  </figcaption>
  <blockquote class="mt-4 text-sm font-light leading-relaxed text-muted">{{ $quote }}</blockquote>
</figure>
