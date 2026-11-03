@props(['value', 'label', 'delay' => 0])

<li data-aos="zoom-in" data-aos-duration="600" data-aos-delay="{{ $delay }}">
  <p class="stat-number font-poppins text-3xl font-semibold text-primary-600 md:text-4xl">{{ $value }}</p>
  <p class="mt-1 text-xs font-light text-muted md:text-sm">{{ $label }}</p>
</li>
