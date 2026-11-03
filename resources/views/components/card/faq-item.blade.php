@props(['question', 'answer', 'open' => false])

<details class="group rounded-lg border border-primary-100 bg-surface transition-shadow open:shadow-card hover:shadow-card" @if ($open) open @endif>
  <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-5 md:px-8 md:py-6 [&::-webkit-details-marker]:hidden">
    <h3 class="font-poppins text-base font-medium leading-snug text-ink md:text-lg lg:text-xl">{{ $question }}</h3>
    <svg class="size-5 shrink-0 text-ink transition-transform duration-300 group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <path d="m6 9 6 6 6-6" />
    </svg>
  </summary>
  <p class="-mt-1 px-5 pb-5 text-sm font-light leading-snug text-muted md:px-8 md:pb-6">{{ $answer }}</p>
</details>
