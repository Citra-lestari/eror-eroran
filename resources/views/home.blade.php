@php
    $imageUrl = fn (string $fileName): string => asset("storage/image/{$fileName}");

    $navLinks = collect([
        ['label' => 'Home', 'href' => '#'],
        ['label' => 'About Us', 'href' => '#about'],
        ['label' => 'Services', 'href' => '#services'],
        ['label' => 'Our Team', 'href' => '#team'],
        ['label' => 'FAQ', 'href' => '#faq'],
        ['label' => 'Contact', 'href' => '#contact'],
    ])->map(fn ($item) => (object) $item);

    $treatments = collect([
        [
            'image' => $imageUrl('service1.png'),
            'imageAlt' => 'Woman receiving a skin brightening vitamin drip',
            'duration' => '45–60 Minutes',
            'title' => 'Skin Brightening Drip',
            'audience' => 'For: Women seeking radiant, even-toned skin',
            'features' => [
                'High-dose Vitamin C & Glutathione',
                'Boosts collagen production',
                'Targets dullness & dark spots',
            ],
            'buttonLabel' => 'See Detail',
            'buttonHref' => '#booking',
        ],
        [
            'image' => $imageUrl('service2.png'),
            'imageAlt' => 'Woman receiving an immunity boosting treatment',
            'duration' => '45–60 Minutes',
            'title' => 'Immunity Shield',
            'audience' => 'For: Anyone prone to fatigue, stress & frequent illness',
            'features' => [
                'Zinc, Vitamin D & antioxidant blend',
                'Strengthens body’s natural defense system',
                'Reduces inflammation',
            ],
            'buttonLabel' => 'See Detail',
            'buttonHref' => '#booking',
        ],
        [
            'image' => $imageUrl('service3.png'),
            'imageAlt' => 'Woman receiving a stamina boosting infusion',
            'duration' => '30–45 Minutes',
            'title' => 'Stamina Boost',
            'audience' => 'For: Professionals, athletes & busy individuals',
            'features' => [
                'B-complex & amino acid infusion',
                'Restores natural energy levels',
                'Improves focus & mental clarity',
            ],
            'buttonLabel' => 'See Detail',
            'buttonHref' => '#booking',
        ],
        [
            'image' => $imageUrl('service4.png'),
            'imageAlt' => 'Woman receiving an anti fatigue treatment',
            'duration' => '45–60 Minutes',
            'title' => 'Anti Fatigue Formula',
            'audience' => 'For: Those experiencing burnout & chronic exhaustion',
            'features' => [
                'Electrolytes, magnesium & essential vitamins',
                'Flushes out toxins & resets your system',
                'Feel human again within hours',
            ],
            'buttonLabel' => 'See Detail',
            'buttonHref' => '#booking',
        ],
    ])->map(fn ($item) => (object) $item);

    $trustStats = collect([
        ['value' => '5+', 'label' => 'Years Experience', 'delay' => 0],
        ['value' => '500+', 'label' => 'Happy Clients', 'delay' => 150],
        ['value' => '98%', 'label' => 'Satisfaction Rate', 'delay' => 300],
    ])->map(fn ($item) => (object) $item);

    $testimonials = collect([
        ['name' => 'Sarah M.', 'quote' => 'After just 2 sessions, my skin looked visibly more glowing. Nothing worked this fast.', 'avatar' => 'avatar-1.jpg', 'initials' => null],
        ['name' => 'Rina D.', 'quote' => 'The Energy Boost drip changed my entire week. More focused, more energized!', 'avatar' => 'avatar-2.jpg', 'initials' => null],
        ['name' => 'Kevin A.', 'quote' => 'Recovery after heavy training is so much faster now. Muscle soreness gone quicker!', 'avatar' => 'avatar-3.jpg', 'initials' => null],
        ['name' => 'Dita R.', 'quote' => 'Professional team, clean space, painless process. I booked my second session!', 'avatar' => 'avatar-4.jpg', 'initials' => null],
        ['name' => 'Maya P.', 'quote' => 'Every step was explained clearly and the session felt calm. My skin looks brighter already.', 'avatar' => null, 'initials' => 'MP'],
        ['name' => 'Andre K.', 'quote' => 'Booked before a busy trip and felt the difference within days. Easy to schedule!', 'avatar' => null, 'initials' => 'AK'],
    ])->map(fn ($item) => (object) $item);

    $faqsLeft = collect([
        [
            'question' => 'Is the treatment safe?',
            'answer' => 'Absolutely. Every session is administered by licensed medical professionals using sterile, single-use equipment. Your safety is our non-negotiable standard.',
            'open' => true,
        ],
        [
            'question' => 'Does it hurt?',
            'answer' => 'You may feel a brief pinch when the IV is placed. After that, most clients relax comfortably through the rest of the session.',
            'open' => false,
        ],
        [
            'question' => 'How long does one session take?',
            'answer' => 'Each session takes 30–60 minutes depending on the formula, including a short check-in before you start.',
            'open' => false,
        ],
    ])->map(fn ($item) => (object) $item);

    $faqsRight = collect([
        [
            'question' => 'Are there any side effects?',
            'answer' => 'Most clients feel nothing more than a light pinch. Mild bruising or tenderness at the injection site can happen and usually fades within a day or two.',
            'open' => false,
        ],
        [
            'question' => 'How many sessions do I need to see results?',
            'answer' => 'Many clients notice a difference after the first session. For lasting results, our team recommends a plan based on your goals and health history.',
            'open' => false,
        ],
        [
            'question' => 'Who is this treatment suitable for?',
            'answer' => 'Our treatments are suitable for healthy adults looking to improve their energy, skin, or immunity. A brief consultation with our medical team will determine the best formula for you.',
            'open' => true,
        ],
    ])->map(fn ($item) => (object) $item);

    $galleryItems = collect([
        ['image' => $imageUrl('gallery1.png'), 'alt' => 'Kondisi kulit berjerawat sebelum perawatan', 'caption' => 'Before Treatment', 'order' => 1, 'aos' => 'fade-up', 'delay' => 0, 'animationDelay' => null],
        ['image' => $imageUrl('gallery5.png'), 'alt' => 'Proses suntik vitamin pada wajah pasien', 'caption' => 'During Treatment', 'order' => 3, 'aos' => 'zoom-in', 'delay' => 100, 'animationDelay' => '60ms'],
        ['image' => $imageUrl('gallery2.png'), 'alt' => 'Kulit wajah tampak cerah setelah perawatan', 'caption' => 'After Treatment', 'order' => 2, 'aos' => 'fade-up', 'delay' => 200, 'animationDelay' => '120ms'],
        ['image' => $imageUrl('gallery3.png'), 'alt' => 'Kondisi kulit berjerawat sebelum perawatan', 'caption' => 'Before Treatment', 'order' => 4, 'aos' => 'fade-up', 'delay' => 300, 'animationDelay' => '180ms'],
        ['image' => $imageUrl('gallery6.png'), 'alt' => 'Tenaga medis melakukan suntik vitamin', 'caption' => 'During Treatment', 'order' => 6, 'aos' => 'zoom-in', 'delay' => 400, 'animationDelay' => '240ms'],
        ['image' => $imageUrl('gallery4.png'), 'alt' => 'Kulit wajah tampak cerah dan sehat setelah perawatan', 'caption' => 'After Treatment', 'order' => 5, 'aos' => 'fade-up', 'delay' => 500, 'animationDelay' => '300ms'],
    ])->map(fn ($item) => (object) $item);

    $footerLinkGroups = collect([
        [
            'title' => 'Link',
            'links' => [
                ['label' => 'Home', 'href' => '#home'],
                ['label' => 'Services', 'href' => '#services'],
                ['label' => 'Our Team', 'href' => '#team'],
                ['label' => 'FAQ', 'href' => '#faq'],
                ['label' => 'Contact', 'href' => '#contact'],
            ],
        ],
        [
            'title' => 'Social Media',
            'links' => [
                ['label' => 'Instagram', 'href' => '#'],
                ['label' => 'Facebook', 'href' => '#'],
                ['label' => 'Tiktok', 'href' => '#'],
                ['label' => 'Twitter', 'href' => '#'],
            ],
        ],
    ])->map(fn ($group) => (object) [
        'title' => $group['title'],
        'links' => collect($group['links'])->map(fn ($link) => (object) $link),
    ]);

    $footerContactLinks = collect([
        ['label' => '4beauty@gmail.com', 'href' => 'mailto:4beauty@gmail.com', 'wrap' => true],
        ['label' => '4beauty.support@gmail.com', 'href' => 'mailto:4beauty.support@gmail.com', 'wrap' => true],
        ['label' => '+1 632 791 7352', 'href' => 'tel:+526327917352', 'wrap' => false],
        ['label' => '@4beauty_', 'href' => '#', 'wrap' => false],
    ])->map(fn ($item) => (object) $item);

    $footerLegalLinks = collect([
        ['label' => 'Privacy Policy', 'href' => '#'],
        ['label' => 'Term of use', 'href' => '#'],
        ['label' => 'Legal', 'href' => '#'],
    ])->map(fn ($item) => (object) $item);
@endphp

<x-layout.app title="VI Beauty — Premium IV Vitamin Therapy">

    <x-layout.navbar
        brand="VI Beauty."
        brand-label="VI Beauty — home"
        :links="$navLinks"
        cta-label="Booking Now"
        cta-href="#booking"
    />

    <main>

        {{-- ===================== HERO ===================== --}}
        <x-section.hero
            :image="$imageUrl('heroSection.png')"
            image-alt="Woman gently touching her cheeks after a skin treatment"
            description="Premium IV vitamin therapy clinically formulated for radiant skin. Safe, fast, and beautifully effective."
            primary-label="Book Now"
            primary-href="#booking"
            secondary-label="Learn More"
            secondary-href="#services"
        >
            <x-slot:title>
                You Deserve to <br class="hidden lg:block" />Feel as Good as <br class="hidden lg:block" />You Look.
            </x-slot:title>

            <x-slot:stats>
                <x-card.hero-stat value="10+" label="Certified Medical Professionals" delay="0" tone="dark">
                    <x-slot:icon>
                        <svg class="size-6 lg:size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 10V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h6" />
                            <path d="m3 8 9 6 9-6" />
                            <circle cx="18" cy="17" r="3" />
                            <path d="m16.5 19.5-.8 2.5 2.3-1 2.3 1-.8-2.5" />
                        </svg>
                    </x-slot:icon>
                </x-card.hero-stat>

                <x-card.hero-stat value="500+" label="Satisfied Clients" delay="150" tone="light">
                    <x-slot:icon>
                        <svg class="size-6 lg:size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="9" cy="7" r="4" />
                            <path d="M3 21v-1a6 6 0 0 1 9-5.2" />
                            <path d="M17.5 21s-3.5-2-3.5-4.5a2 2 0 0 1 3.5-1.3 2 2 0 0 1 3.5 1.3c0 2.5-3.5 4.5-3.5 4.5z" />
                        </svg>
                    </x-slot:icon>
                </x-card.hero-stat>

                <x-card.hero-stat value="45" label="Minute Session" delay="300" tone="light">
                    <x-slot:icon>
                        <svg class="size-6 lg:size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg>
                    </x-slot:icon>
                </x-card.hero-stat>
            </x-slot:stats>
        </x-section.hero>

        {{-- ===================== TREATMENTS ===================== --}}
        <x-section.treatments description="Every drip is clinically formulated and personalized to what your body actually needs.">
            <x-slot:title>
                Treatments Designed <br class="hidden md:block" />for Real Results
            </x-slot:title>

            @foreach ($treatments as $treatment)
                <div class="swiper-slide h-auto!">
                    <x-card.treatment-card
                        :image="$treatment->image"
                        :image-alt="$treatment->imageAlt"
                        :duration="$treatment->duration"
                        :title="$treatment->title"
                        :audience="$treatment->audience"
                        :features="$treatment->features"
                        :button-label="$treatment->buttonLabel"
                        :button-href="$treatment->buttonHref"
                    />
                </div>
            @endforeach
        </x-section.treatments>

        {{-- ===================== WHY TRUST US ===================== --}}
        <x-section.trust description="Every drip is clinically formulated and personalized to what your body actually needs.">
            <x-slot:title>
                Why Thousands Trust <br class="hidden sm:block" />Us for Their Wellness
            </x-slot:title>

            <x-slot:stats>
                @foreach ($trustStats as $stat)
                    <x-card.trust-stat
                        :value="$stat->value"
                        :label="$stat->label"
                        :delay="$stat->delay"
                    />
                @endforeach
            </x-slot:stats>

            <x-slot:features>
                <x-card.feature-card
                    title="Certified Medical Team"
                    description="Every session is handled by licensed doctors and trained medical professionals. Your safety is never compromised."
                    delay="0"
                    variant="highlight"
                >
                    <x-slot:icon>
                        <svg class="size-9 text-primary-600 md:size-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2.5 4 5.5v6c0 5 3.4 8.6 8 10 4.6-1.4 8-5 8-10v-6l-8-3z" /><path d="m8.5 12 2.5 2.5 4.5-5" /></svg>
                    </x-slot:icon>
                </x-card.feature-card>

                <x-card.feature-card
                    title="Clinically Proven Formula"
                    description="Our vitamin blends are evidence-based and tailored to your body’s specific needs — not a one-size-fits-all solution."
                    delay="150"
                >
                    <x-slot:icon>
                        <svg class="size-9 text-primary-600 md:size-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 3h6M10 3v6.5L4.5 19a1.8 1.8 0 0 0 1.6 2.5h11.8a1.8 1.8 0 0 0 1.6-2.5L14 9.5V3" /><path d="M7.5 15h9" /><circle cx="11" cy="18" r=".6" /><circle cx="14" cy="17.5" r=".6" /></svg>
                    </x-slot:icon>
                </x-card.feature-card>

                <x-card.feature-card
                    title="Sterile & Safe Process"
                    description="We follow strict medical-grade hygiene standards in every session. Clean equipment, clean process, every single time."
                    delay="300"
                >
                    <x-slot:icon>
                        <svg class="size-9 text-primary-600 md:size-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="13.5" r="8" /><path d="M12 9.5v4l2.5 2M9.5 2.5h5M12 2.5v3" /></svg>
                    </x-slot:icon>
                </x-card.feature-card>
            </x-slot:features>
        </x-section.trust>

        {{-- ===================== REAL RESULTS (BEFORE / AFTER) ===================== --}}
        <x-section.results
            :image="$imageUrl('realResult.png')"
            image-alt="Smiling woman with glowing skin"
            description="Every transformation you see here started with a single decision to stop settling and start investing in what actually works."
            primary-label="Book Now"
            primary-href="#booking"
            secondary-label="Learn More"
            secondary-href="#services"
            :before-image="$imageUrl('beforeTreatment.png')"
            before-alt="Skin before treatment"
            before-label="Before Treatment"
            :after-image="$imageUrl('afterTreatment.png')"
            after-alt="Skin after treatment"
            after-label="After Treatment"
        >
            <x-slot:title>
                Real Results. Real <br class="hidden lg:block" />Skin. No Filter.
            </x-slot:title>
        </x-section.results>

        {{-- ===================== TESTIMONIALS ===================== --}}
        <x-section.testimonials description="We let our results do the talking. These are stories from real clients who came in looking for a change — and left feeling like the best version of themselves.">
            <x-slot:title>
                Real People. Not Just Skincare, <br class="hidden md:block" />But a Lifestyle Upgrade.
            </x-slot:title>

            @foreach ($testimonials as $testimonial)
                <div class="swiper-slide h-auto!">
                    <x-card.testimonial-card
                        :name="$testimonial->name"
                        :quote="$testimonial->quote"
                        :avatar="$testimonial->avatar"
                        :initials="$testimonial->initials"
                    />
                </div>
            @endforeach
        </x-section.testimonials>

        {{-- ===================== FAQ ===================== --}}
        <x-section.faq description="We get it — trying something new, especially when it involves needles, comes with a lot of questions.">
            <x-slot:title>
                Everything You Want to Know <br class="hidden md:block" />Before Your First Session.
            </x-slot:title>

            <x-slot:left>
                @foreach ($faqsLeft as $faq)
                    <x-card.faq-item
                        :question="$faq->question"
                        :answer="$faq->answer"
                        :open="$faq->open"
                    />
                @endforeach
            </x-slot:left>

            <x-slot:right>
                @foreach ($faqsRight as $faq)
                    <x-card.faq-item
                        :question="$faq->question"
                        :answer="$faq->answer"
                        :open="$faq->open"
                    />
                @endforeach
            </x-slot:right>
        </x-section.faq>

        {{-- ===================== GALLERY ===================== --}}
        <x-section.gallery description="From our clinic to your confidence — take a look at the environment we've built, the care we deliver.">
            <x-slot:title>
                A Glimpse Into Your <br class="hidden sm:block" />Future Self.
            </x-slot:title>

            @foreach ($galleryItems as $item)
                <x-card.gallery-item
                    :image="$item->image"
                    :alt="$item->alt"
                    :caption="$item->caption"
                    :order="$item->order"
                    :aos="$item->aos"
                    :delay="$item->delay"
                    :animation-delay="$item->animationDelay"
                />
            @endforeach
        </x-section.gallery>

        {{-- ===================== CTA ===================== --}}
        <x-section.cta
            :image="$imageUrl('cta.png')"
            image-alt="Pasien menjalani suntik vitamin oleh tenaga medis"
            description="Stop waiting for the right time — this is it. Whether you're chasing glowing skin, recovering from burnout, or simply ready to invest in how you feel."
            primary-label="Booking Now"
            primary-href="#booking"
            secondary-label="Contact Us"
            secondary-href="#contact"
        >
            <x-slot:title>
                Your Best Self Is One <br class="hidden sm:block" />Session Away.
            </x-slot:title>
        </x-section.cta>

        {{-- ===================== FOOTER ===================== --}}
        <x-layout.footer
            brand="VI Beauty."
            brand-label="VI Beauty — beranda"
            description="We believe true wellness starts from within. Our medically supervised vitamin infusion treatments are designed to help you look better, feel stronger, and live fuller — one session at a time."
            :link-groups="$footerLinkGroups"
            contact-title="Contact Us"
            :contact-links="$footerContactLinks"
            copyright="© Copyright by Atrem Project. All right reserved"
            :legal-links="$footerLegalLinks"
        />
    </main>

</x-layout.app>
