@props(['title' => 'VI Beauty — Premium IV Vitamin Therapy'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $title }}</title>

    <!-- Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11.1.15/swiper-bundle.min.css" />

    <!-- AOS (Animate On Scroll) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />

    <!-- Tailwind CSS v4 (browser build, untuk preview). Untuk production pakai build biasa + theme.css -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.1.11"></script>

    <!-- Design token (isi sama dengan theme.css) -->
    @verbatim
    <style type="text/tailwindcss">
        @theme {
        --font-heading: "Space Grotesk", ui-sans-serif, system-ui, sans-serif;
        --font-sans: "Inter", ui-sans-serif, system-ui, sans-serif;
        --font-poppins: "Poppins", ui-sans-serif, system-ui, sans-serif;

        --color-primary-50: #eef6fd;
        --color-primary-100: #d9ebfa;
        --color-primary-200: #b8d9f5;
        --color-primary-300: #8cc2ee;
        --color-primary-400: #55a4e2;
        --color-primary-500: #2a88d3;
        --color-primary-600: #1f78c1;
        --color-primary-700: #1b619c;
        --color-primary-800: #1a5180;
        --color-primary-900: #194569;
        --color-primary-950: #112c45;

        --color-ink: #14161f;
        --color-ink-soft: #2b2f3a;
        --color-muted: #6b7280;
        --color-subtle: #9aa1ad;
        --color-line: #e5e8ee;
        --color-surface: #ffffff;
        --color-canvas: #fcfcfd;

        --color-tint: #e8f2fb;
        --color-tint-soft: #f1f6fb;

        --color-success: #16a34a;
        --color-warning: #d97706;
        --color-danger: #dc2626;

        --text-2xs: 0.625rem;
        --text-2xs--line-height: 1.5;
        --text-xs: 0.75rem;
        --text-xs--line-height: 1.5;
        --text-sm: 0.875rem;
        --text-sm--line-height: 1.6;
        --text-base: 1rem;
        --text-base--line-height: 1.6;
        --text-xl: 1.25rem;
        --text-xl--line-height: 1.35;
        --text-3xl: 1.875rem;
        --text-3xl--line-height: 1.2;
        --text-4xl: 2.25rem;
        --text-4xl--line-height: 1.25;
        --text-6xl: 3.5rem;
        --text-6xl--line-height: 1.15;

        --tracking-tight: -0.02em;
        --tracking-normal: 0;

        --radius-xs: 0.25rem;
        --radius-sm: 0.375rem;
        --radius-md: 0.5rem;
        --radius-lg: 0.75rem;
        --radius-pill: 9999px;

        --shadow-card: 0 1px 2px rgb(20 22 31 / 0.04), 0 4px 16px rgb(20 22 31 / 0.04);
        --shadow-card-hover: 0 2px 4px rgb(20 22 31 / 0.05), 0 12px 28px rgb(20 22 31 / 0.08);
        --shadow-button: 0 1px 2px rgb(31 120 193 / 0.25);

        --spacing-section: 7.5rem;
        --spacing-gutter: 2rem;

        --breakpoint-sm: 40rem;
        --breakpoint-md: 48rem;
        --breakpoint-lg: 64rem;
        --breakpoint-xl: 80rem;

        --ease-smooth: cubic-bezier(0.22, 1, 0.36, 1);
        }

        @layer base {
        html {
            font-family: var(--font-sans);
            color: var(--color-ink-soft);
            background-color: var(--color-canvas);
            -webkit-font-smoothing: antialiased;
        }
        h1, h2, h3, h4 {
            font-family: var(--font-heading);
            color: var(--color-ink);
            letter-spacing: var(--tracking-tight);
        }
        :focus-visible {
            outline: 2px solid var(--color-primary-600);
            outline-offset: 2px;
        }
        }

        /* Pagination slider testimonial */
        #testimonials-pagination {
        position: static;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.375rem;
        margin-top: 2rem;
        transform: none;
        }
        #testimonials-pagination .swiper-pagination-bullet {
        width: 0.375rem;
        height: 0.375rem;
        margin: 0;
        background: var(--color-primary-300);
        opacity: 1;
        border-radius: var(--radius-pill);
        transition: width 0.3s var(--ease-smooth), background-color 0.3s var(--ease-smooth);
        }
        #testimonials-pagination .swiper-pagination-bullet-active {
        width: 2.75rem;
        background: var(--color-primary-600);
        }

        @layer components {
        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            font-size: var(--text-xs);
            font-weight: 500;
            color: #fff;
            background-color: var(--color-primary-600);
            border-radius: var(--radius-sm);
            box-shadow: var(--shadow-button);
            transition: background-color 0.2s var(--ease-smooth);
        }
        .btn-primary:hover { background-color: var(--color-primary-700); }

        .btn-link {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            font-size: var(--text-xs);
            font-weight: 500;
            color: var(--color-primary-600);
            transition: color 0.2s var(--ease-smooth);
        }
        .btn-link:hover { color: var(--color-primary-700); }

        .stat-number {
            font-family: var(--font-heading);
            font-size: var(--text-3xl);
            font-weight: 500;
            line-height: 1.2;
            color: var(--color-ink);
        }
        }
    </style>
    @endverbatim
</head>

<body class="font-poppins bg-canvas text-ink-soft antialiased">

    <!-- Sprite ikon -->
    <svg class="absolute size-0 overflow-hidden" aria-hidden="true">
        <symbol id="icon-sparkle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round">
        <path d="M12 2c.7 5.2 4.8 9.3 10 10-5.2.7-9.3 4.8-10 10-.7-5.2-4.8-9.3-10-10 5.2-.7 9.3-4.8 10-10z" />
        </symbol>
        <symbol id="icon-star" viewBox="0 0 24 24" fill="currentColor">
        <path d="M12 2.5l2.9 6.1 6.6.8-4.9 4.6 1.3 6.6L12 17.3 6.1 20.6l1.3-6.6L2.5 9.4l6.6-.8L12 2.5z" />
        </symbol>
        <symbol id="icon-timer" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="13.5" r="7" />
        <path d="M12 10v3.5l2 1.5M9.5 2.5h5" />
        </symbol>
    </svg>

    {{ $slot }}

  <script src="https://cdn.jsdelivr.net/npm/swiper@11.1.15/swiper-bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

  @stack('scripts')

  <script>
    // Inisialisasi AOS (Animate On Scroll)
    AOS.init({
      once: true,            // animasi hanya sekali saat scroll ke bawah
      offset: 80,            // jarak dari tepi viewport sebelum trigger
      easing: 'ease-out-cubic',
    });
  </script>

</body>
</html>
