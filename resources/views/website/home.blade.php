@extends('website.layouts.app')

@section('title', 'Home')

@php
    $company = $companyDetails ?? null;
    $companyName = $company?->company_name ?: 'Tech Scales';

    // Statistics come from Setup → Company Details → Website Statistics.
    // A stat left blank in setup is not shown.
    $stats = collect([
        ['value' => $company?->stat_projects_completed, 'suffix' => '+', 'label' => 'Projects Completed', 'icon' => 'bx-briefcase-alt-2'],
        ['value' => $company?->stat_happy_clients,      'suffix' => '+', 'label' => 'Happy Clients',      'icon' => 'bx-happy-heart-eyes'],
        ['value' => $company?->stat_years_experience,   'suffix' => '+', 'label' => 'Years Experience',   'icon' => 'bx-award'],
        ['value' => $company?->stat_support_label,      'suffix' => '',  'label' => 'Support Available',  'icon' => 'bx-support', 'text' => true],
    ])->filter(fn ($s) => filled($s['value']))->values();

    $mission = $aboutContents->firstWhere('section_type', 'mission');
    $whyUs = $aboutContents->firstWhere('section_type', 'why_choose_us');
@endphp

@section('content')
    <!-- ============ HERO ============ -->
    <section class="hm-hero">
        <div class="hm-hero-grid" aria-hidden="true"></div>
        <div class="container position-relative">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-up">
                    <span class="hm-eyebrow">
                        <span class="hm-eyebrow-dot"></span>
                        {{ $heroSection?->subtitle ?: 'Software Development Company' }}
                    </span>

                    <h1 class="hm-hero-title">
                        @if($heroSection?->title)
                            {!! nl2br(e($heroSection->title)) !!}
                        @else
                            Building <span class="text-gradient">digital solutions</span> that scale your business
                        @endif
                    </h1>

                    <p class="hm-hero-lead">
                        {{ $heroSection?->description ?: 'We design, build and support reliable software — web platforms, mobile apps and business systems — that help organisations work smarter and grow faster.' }}
                    </p>

                    <div class="d-flex flex-wrap gap-3 hm-hero-actions">
                        <a href="{{ $heroSection?->button_link ?: url('/contact-us') }}" class="btn-primary-custom">
                            {{ $heroSection?->button_text ?: 'Start a Project' }} <i class="bx bx-right-arrow-alt"></i>
                        </a>
                        <a href="{{ $heroSection?->button2_link ?: url('/services') }}" class="hm-btn-ghost">
                            {{ $heroSection?->button2_text ?: 'Explore Services' }}
                        </a>
                    </div>

                    @if($company?->stat_happy_clients)
                        <div class="hm-hero-trust">
                            <div class="hm-trust-icons" aria-hidden="true">
                                <span><i class="bx bxs-star"></i></span>
                                <span><i class="bx bxs-badge-check"></i></span>
                                <span><i class="bx bxs-heart"></i></span>
                            </div>
                            <p class="mb-0">Trusted by <strong>{{ number_format($company->stat_happy_clients) }}+</strong> happy clients</p>
                        </div>
                    @endif
                </div>

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="150">
                    <div class="hm-hero-visual">
                        @if($heroSection?->image)
                            <img src="{{ asset('storage/' . $heroSection->image) }}" alt="{{ $companyName }}" class="hm-hero-img">
                        @else
                            <div class="hm-window" aria-hidden="true">
                                <div class="hm-window-bar">
                                    <span></span><span></span><span></span>
                                    <div class="hm-window-url">{{ parse_url($company?->website ?: 'https://techscales.co.tz', PHP_URL_HOST) ?: 'techscales.co.tz' }}</div>
                                </div>
                                <div class="hm-window-body">
                                    <div class="hm-code">
                                        <div><span class="c-k">const</span> <span class="c-f">project</span> = <span class="c-k">await</span> team.<span class="c-f">build</span>({</div>
                                        <div>&nbsp;&nbsp;design: <span class="c-s">'user-centred'</span>,</div>
                                        <div>&nbsp;&nbsp;stack: <span class="c-s">'modern'</span>,</div>
                                        <div>&nbsp;&nbsp;security: <span class="c-s">'built-in'</span>,</div>
                                        <div>});</div>
                                        <div class="c-c">// ✓ Deployed successfully</div>
                                    </div>
                                    <div class="hm-bars">
                                        <span style="height:40%"></span><span style="height:65%"></span><span style="height:50%"></span>
                                        <span style="height:80%"></span><span style="height:60%"></span><span style="height:95%"></span>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="hm-float hm-float-1">
                            <i class="bx bx-shield-quarter"></i>
                            <div><strong>Secured</strong><span>Systems</span></div>
                        </div>
                        <div class="hm-float hm-float-2">
                            <i class="bx bx-cloud-upload"></i>
                            <div><strong>Tech Scales ready</strong><span>scalable systems</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ STATS (from setup) ============ -->
    @if($stats->isNotEmpty())
    <section class="hm-stats-wrap">
        <div class="container">
            <div class="hm-stats" data-aos="fade-up">
                @foreach($stats as $stat)
                    <div class="hm-stat">
                        <div class="hm-stat-icon"><i class="bx {{ $stat['icon'] }}"></i></div>
                        <div>
                            @if(!empty($stat['text']))
                                <div class="hm-stat-number">{{ $stat['value'] }}</div>
                            @else
                                <div class="hm-stat-number">
                                    <span class="hm-count" data-target="{{ $stat['value'] }}">{{ number_format($stat['value']) }}</span>{{ $stat['suffix'] }}
                                </div>
                            @endif
                            <div class="hm-stat-label">{{ $stat['label'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- ============ SERVICES ============ -->
    <section class="section" id="services">
        <div class="container">
            <div class="hm-heading text-center mx-auto">
                <span class="hm-tag" data-aos="fade-up">Our Services</span>
                <h2 class="section-title" data-aos="fade-up" data-aos-delay="100">Technology services built around your goals</h2>
                <p class="section-subtitle mx-auto" data-aos="fade-up" data-aos-delay="200">
                    From idea to launch and beyond, we deliver end-to-end solutions tailored to how your business works.
                </p>
            </div>

            <div class="row g-4">
                @php
                    $serviceItems = $services->count()
                        ? $services->map(fn ($s) => [
                            'icon' => $s->icon ?: 'bx-code-alt',
                            'name' => $s->name,
                            'text' => $s->short_description ?: Str::limit($s->description, 120),
                            'link' => url('/services#' . $s->slug),
                        ])
                        : collect([
                            ['icon' => 'bx-code-alt',   'name' => 'Custom Software Development', 'text' => 'Tailored systems designed around your specific business processes and workflows.', 'link' => url('/services')],
                            ['icon' => 'bx-globe',      'name' => 'Web Application Development', 'text' => 'Fast, secure and responsive web platforms built with modern technologies.',          'link' => url('/services')],
                            ['icon' => 'bx-mobile-alt', 'name' => 'Mobile App Development',      'text' => 'Native and cross-platform apps for Android and iOS that users love.',              'link' => url('/services')],
                        ]);
                @endphp

                @foreach($serviceItems as $item)
                    <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                        <a href="{{ $item['link'] }}" class="hm-service">
                            <div class="hm-service-icon"><i class="bx {{ $item['icon'] }}"></i></div>
                            <h4>{{ $item['name'] }}</h4>
                            <p>{{ $item['text'] }}</p>
                            <span class="hm-service-link">Learn more <i class="bx bx-right-arrow-alt"></i></span>
                        </a>
                    </div>
                @endforeach
            </div>

            @if($services->count() > 0)
                <div class="text-center mt-5" data-aos="fade-up">
                    <a href="{{ url('/services') }}" class="btn-outline-custom">
                        View All Services <i class="bx bx-right-arrow-alt"></i>
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- ============ ABOUT ============ -->
    <section class="section section-gray" id="about">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-up">
                    <div class="hm-about-media">
                        <img src="{{ $mission?->image ? asset('storage/' . $mission->image) : 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800&h=640&fit=crop' }}"
                             alt="About {{ $companyName }}" class="img-fluid" loading="lazy">
                        @if($company?->stat_years_experience)
                            <div class="hm-about-badge">
                                <strong>{{ $company->stat_years_experience }}+</strong>
                                <span>Years of<br>Excellence</span>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <span class="hm-tag">About {{ $companyName }}</span>
                    <h2 class="section-title">{{ $mission?->title ?: 'We build technology that empowers businesses' }}</h2>
                    <p class="text-muted mb-4">
                        {{ $mission?->content ?: 'Our team of developers, designers and consultants works closely with every client to understand their needs and deliver software that makes a real, measurable difference.' }}
                    </p>
                    <div class="row g-3 mb-4">
                        @foreach([
                            ['bx-group', 'Expert team', 'Skilled engineers and designers'],
                            ['bx-git-branch', 'Agile process', 'Frequent, visible progress'],
                            ['bx-support', 'Reliable support', 'We stay with you after launch'],
                            ['bx-message-dots', 'Clear communication', 'No surprises, ever'],
                        ] as [$icon, $title, $text])
                            <div class="col-sm-6">
                                <div class="hm-feature">
                                    <i class="bx {{ $icon }}"></i>
                                    <div>
                                        <h6>{{ $title }}</h6>
                                        <p>{{ $text }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <a href="{{ url('/about-us') }}" class="btn-primary-custom">
                        More About Us <i class="bx bx-right-arrow-alt"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ PROCESS ============ -->
    <section class="section" id="process">
        <div class="container">
            <div class="hm-heading text-center mx-auto">
                <span class="hm-tag" data-aos="fade-up">How We Work</span>
                <h2 class="section-title" data-aos="fade-up" data-aos-delay="100">A proven process from idea to launch</h2>
                <p class="section-subtitle mx-auto" data-aos="fade-up" data-aos-delay="200">
                    A clear, collaborative approach that keeps your project on time, on budget and on target.
                </p>
            </div>
            <div class="row g-4 hm-process">
                @foreach([
                    ['bx-search-alt', 'Discover', 'We learn your business, users and goals to define the right solution.'],
                    ['bx-palette', 'Design', 'We plan the architecture and craft intuitive, user-centred interfaces.'],
                    ['bx-code-block', 'Develop', 'We build in short iterations with regular demos and quality checks.'],
                    ['bx-rocket', 'Launch & Support', 'We deploy, train your team and keep everything running smoothly.'],
                ] as [$icon, $title, $text])
                    <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="hm-step">
                            <div class="hm-step-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                            <div class="hm-step-icon"><i class="bx {{ $icon }}"></i></div>
                            <h5>{{ $title }}</h5>
                            <p>{{ $text }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ============ WHY CHOOSE US ============ -->
    <section class="section section-dark hm-why">
        <div class="container position-relative">
            <div class="hm-heading text-center mx-auto">
                <span class="hm-tag hm-tag-dark" data-aos="fade-up">Why Choose Us</span>
                <h2 class="section-title text-white" data-aos="fade-up" data-aos-delay="100">
                    {{ $whyUs?->title ?: 'What makes us different' }}
                </h2>
                <p class="section-subtitle mx-auto" data-aos="fade-up" data-aos-delay="200">
                    {{ $whyUs ? Str::limit($whyUs->content, 160) : 'We combine technical expertise with real business understanding to deliver results that last.' }}
                </p>
            </div>
            <div class="row g-4">
                @foreach([
                    ['bx-rocket', 'Fast Delivery', 'Quick turnaround without compromising on quality.'],
                    ['bx-shield-quarter', 'Secure Solutions', 'A security-first approach in everything we build.'],
                    ['bx-trending-up', 'Scalable Systems', 'Architecture that grows together with your business.'],
                    ['bx-headphone', 'Dedicated Support', 'A responsive team ready whenever you need us.'],
                ] as [$icon, $title, $text])
                    <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="hm-why-card">
                            <div class="hm-why-icon"><i class="bx {{ $icon }}"></i></div>
                            <h5>{{ $title }}</h5>
                            <p>{{ $text }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ============ PORTFOLIO ============ -->
    @if($galleries->count() > 0)
    <section class="section section-gray" id="portfolio">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
                <div>
                    <span class="hm-tag" data-aos="fade-up">Our Work</span>
                    <h2 class="section-title mb-0" data-aos="fade-up" data-aos-delay="100">Featured projects</h2>
                </div>
                <a href="{{ url('/portfolio') }}" class="btn-outline-custom" data-aos="fade-up">
                    View All Projects <i class="bx bx-right-arrow-alt"></i>
                </a>
            </div>
            <div class="row g-4">
                @foreach($galleries->take(6) as $gallery)
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                    <div class="portfolio-item">
                        <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" loading="lazy">
                        <div class="portfolio-overlay">
                            <div class="portfolio-content">
                                <h4>{{ $gallery->title }}</h4>
                                <span>{{ $gallery->category ?? 'Project' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- ============ TESTIMONIALS ============ -->
    @if($testimonials->count() > 0)
    <section class="section" id="testimonials">
        <div class="container">
            <div class="hm-heading text-center mx-auto">
                <span class="hm-tag" data-aos="fade-up">Testimonials</span>
                <h2 class="section-title" data-aos="fade-up" data-aos-delay="100">What our clients say</h2>
            </div>
            <div class="row g-4">
                @foreach($testimonials->take(3) as $testimonial)
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="hm-quote">
                        <i class="bx bxs-quote-alt-left hm-quote-mark"></i>
                        <div class="testimonial-rating mb-3">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bx {{ $i <= $testimonial->rating ? 'bxs-star' : 'bx-star' }}"></i>
                            @endfor
                        </div>
                        <p class="hm-quote-text">{{ Str::limit($testimonial->testimonial, 220) }}</p>
                        <div class="testimonial-author">
                            @if($testimonial->client_image)
                                <img src="{{ asset('storage/' . $testimonial->client_image) }}" alt="{{ $testimonial->client_name }}">
                            @else
                                <div class="testimonial-author-placeholder">{{ strtoupper(substr($testimonial->client_name, 0, 2)) }}</div>
                            @endif
                            <div>
                                <h5>{{ $testimonial->client_name }}</h5>
                                <span>{{ $testimonial->client_position }}{{ $testimonial->client_company ? ' · ' . $testimonial->client_company : '' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- ============ PARTNERS ============ -->
    @if($partners->count() > 0)
    <section class="hm-partners">
        <div class="container">
            <p class="hm-partners-title">Trusted by leading organisations</p>
            <div class="row align-items-center justify-content-center g-4">
                @foreach($partners->take(6) as $partner)
                <div class="col-6 col-md-4 col-lg-2 text-center" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                    <img src="{{ asset('storage/' . $partner->logo) }}" alt="{{ $partner->name }}" class="partner-logo" loading="lazy">
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- ============ CTA ============ -->
    <section class="cta-section">
        <div class="container text-center position-relative" style="z-index: 10;">
            <h2 data-aos="fade-up">Ready to start your project?</h2>
            <p class="mx-auto" style="max-width: 600px;" data-aos="fade-up" data-aos-delay="100">
                Tell us about your idea and we'll show you how {{ $companyName }} can bring it to life.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-3" data-aos="fade-up" data-aos-delay="200">
                <a href="#contact" class="btn-white">Get in Touch <i class="bx bx-right-arrow-alt"></i></a>
                @if($company?->phone)
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $company->phone) }}" class="hm-btn-outline-light">
                        <i class="bx bx-phone"></i> {{ $company->phone }}
                    </a>
                @endif
            </div>
        </div>
    </section>

    <!-- ============ CONTACT ============ -->
    <section class="section" id="contact">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-7" data-aos="fade-up">
                    <span class="hm-tag">Contact Us</span>
                    <h2 class="section-title">Let's work together</h2>
                    <p class="text-muted mb-4">Have a project in mind? Send us a message and we'll get back to you within 24 hours.</p>

                    @if(session('success'))
                        <div class="alert alert-success d-flex align-items-center gap-2 rounded-4">
                            <i class="bx bx-check-circle fs-5"></i> {{ session('success') }}
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger d-flex align-items-center gap-2 rounded-4">
                            <i class="bx bx-error-circle fs-5"></i> {{ $errors->first() }}
                        </div>
                    @endif

                    <form class="contact-form" method="POST" action="{{ route('contact-submit') }}">
                        @csrf
                        <x-spam-guard />
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Your name *" required>
                            </div>
                            <div class="col-md-6">
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="Your email *" required>
                            </div>
                            <div class="col-md-6">
                                <input type="tel" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="Phone number">
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="company" value="{{ old('company') }}" class="form-control @error('company') is-invalid @enderror" placeholder="Company">
                            </div>
                            <div class="col-12">
                                <input type="text" name="subject" value="{{ old('subject') }}" class="form-control @error('subject') is-invalid @enderror" placeholder="Subject *" required>
                            </div>
                            <div class="col-12">
                                <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="5" placeholder="Tell us about your project *" required>{{ old('message') }}</textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn-primary-custom">Send Message <i class="bx bx-send"></i></button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="col-lg-5" data-aos="fade-up" data-aos-delay="100">
                    <div class="hm-contact-card">
                        <h4>Contact information</h4>
                        <p class="hm-contact-intro">Reach out directly — we're happy to help.</p>

                        @if($company?->address)
                            <div class="hm-contact-item">
                                <i class="bx bx-map"></i>
                                <div><h6>Our location</h6><p>{{ $company->address }}</p></div>
                            </div>
                        @endif
                        @if($company?->phone)
                            <div class="hm-contact-item">
                                <i class="bx bx-phone"></i>
                                <div><h6>Phone</h6><p><a href="tel:{{ preg_replace('/[^0-9+]/', '', $company->phone) }}">{{ $company->phone }}</a></p></div>
                            </div>
                        @endif
                        @if($company?->email)
                            <div class="hm-contact-item">
                                <i class="bx bx-envelope"></i>
                                <div><h6>Email</h6><p><a href="mailto:{{ $company->email }}">{{ $company->email }}</a></p></div>
                            </div>
                        @endif
                        @if($company?->working_hours_weekdays || $company?->working_hours_saturday || $company?->working_hours_sunday)
                            <div class="hm-contact-item">
                                <i class="bx bx-time-five"></i>
                                <div>
                                    <h6>Working hours</h6>
                                    @if($company->working_hours_weekdays)<p>Mon – Fri: {{ $company->working_hours_weekdays }}</p>@endif
                                    @if($company->working_hours_saturday)<p>Saturday: {{ $company->working_hours_saturday }}</p>@endif
                                    @if($company->working_hours_sunday)<p>Sunday: {{ $company->working_hours_sunday }}</p>@endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
<style>
    /* ---------- Shared ---------- */
    .hm-tag {
        display: inline-block;
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--primary);
        background: rgba(99, 102, 241, 0.08);
        border: 1px solid rgba(99, 102, 241, 0.18);
        padding: 6px 14px;
        border-radius: 999px;
        margin-bottom: 1rem;
    }
    .hm-tag-dark { color: #c7d2fe; background: rgba(99, 102, 241, 0.15); border-color: rgba(129, 140, 248, 0.3); }
    .hm-heading { max-width: 720px; margin-bottom: 3.5rem; }
    .section-title { letter-spacing: -0.02em; }

    /* ---------- Hero ---------- */
    .hm-hero {
        position: relative;
        overflow: hidden;
        padding: 160px 0 120px;
        background:
            radial-gradient(800px 400px at 85% 10%, rgba(14, 165, 233, 0.14), transparent 60%),
            radial-gradient(700px 400px at 10% 90%, rgba(99, 102, 241, 0.12), transparent 60%),
            #f8fafc;
    }
    .hm-hero-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(15, 23, 42, 0.05) 1px, transparent 1px),
            linear-gradient(90deg, rgba(15, 23, 42, 0.05) 1px, transparent 1px);
        background-size: 48px 48px;
        mask-image: radial-gradient(ellipse at center, #000 30%, transparent 75%);
        -webkit-mask-image: radial-gradient(ellipse at center, #000 30%, transparent 75%);
    }
    .hm-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #fff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
        padding: 8px 16px;
        border-radius: 999px;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--dark-light);
        margin-bottom: 1.5rem;
    }
    .hm-eyebrow-dot {
        width: 8px; height: 8px; border-radius: 50%;
        background: #22c55e;
        box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.2);
    }
    .hm-hero-title {
        font-size: clamp(2.4rem, 5vw, 3.8rem);
        font-weight: 800;
        line-height: 1.08;
        letter-spacing: -0.03em;
        margin-bottom: 1.5rem;
    }
    .hm-hero-lead {
        font-size: 1.15rem;
        color: var(--gray);
        max-width: 540px;
        margin-bottom: 2rem;
    }
    .hm-btn-ghost {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 14px 28px;
        border-radius: 50px;
        font-weight: 600;
        color: var(--dark);
        background: #fff;
        border: 1px solid #e2e8f0;
        text-decoration: none;
        transition: all 0.25s ease;
    }
    .hm-btn-ghost:hover { border-color: var(--primary); color: var(--primary); transform: translateY(-2px); }
    .hm-hero-trust {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-top: 2.25rem;
        color: var(--gray);
        font-size: 0.95rem;
    }
    .hm-hero-trust strong { color: var(--dark); }
    .hm-trust-icons { display: flex; }
    .hm-trust-icons span {
        width: 36px; height: 36px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        color: #fff;
        border: 3px solid #f8fafc;
        margin-left: -10px;
        font-size: 1rem;
    }
    .hm-trust-icons span:first-child { margin-left: 0; background: #f59e0b; }
    .hm-trust-icons span:nth-child(2) { background: var(--primary); }
    .hm-trust-icons span:nth-child(3) { background: #ec4899; }

    .hm-hero-visual { position: relative; padding: 20px; }
    .hm-hero-img { width: 100%; border-radius: 24px; box-shadow: 0 40px 80px rgba(15, 23, 42, 0.18); }
    .hm-window {
        background: var(--dark);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 40px 80px rgba(15, 23, 42, 0.25);
        border: 1px solid rgba(255, 255, 255, 0.06);
    }
    .hm-window-bar {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 14px 18px;
        background: var(--dark-light);
    }
    .hm-window-bar > span { width: 12px; height: 12px; border-radius: 50%; background: #ef4444; }
    .hm-window-bar > span:nth-child(2) { background: #f59e0b; }
    .hm-window-bar > span:nth-child(3) { background: #22c55e; }
    .hm-window-url {
        margin-left: 12px;
        flex: 1;
        background: rgba(255, 255, 255, 0.06);
        color: #94a3b8;
        font-size: 0.8rem;
        padding: 4px 12px;
        border-radius: 8px;
        font-family: 'JetBrains Mono', monospace;
    }
    .hm-window-body { padding: 28px; display: flex; gap: 24px; align-items: flex-end; }
    .hm-code {
        flex: 1;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.9rem;
        line-height: 1.9;
        color: #e2e8f0;
    }
    .hm-code .c-k { color: #c084fc; }
    .hm-code .c-f { color: #38bdf8; }
    .hm-code .c-s { color: #4ade80; }
    .hm-code .c-c { color: #64748b; margin-top: 6px; }
    .hm-bars { display: flex; gap: 6px; align-items: flex-end; height: 120px; }
    .hm-bars span { width: 12px; border-radius: 4px; background: var(--gradient); opacity: 0.85; }
    .hm-float {
        position: absolute;
        display: flex;
        align-items: center;
        gap: 12px;
        background: #fff;
        padding: 12px 18px;
        border-radius: 14px;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.12);
        animation: hmFloat 6s ease-in-out infinite;
    }
    .hm-float i {
        width: 40px; height: 40px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        background: rgba(99, 102, 241, 0.1);
        color: var(--primary);
        font-size: 1.3rem;
    }
    .hm-float strong { display: block; font-size: 0.9rem; line-height: 1.2; }
    .hm-float span { font-size: 0.78rem; color: var(--gray); }
    .hm-float-1 { top: -6px; left: -10px; }
    .hm-float-2 { bottom: -6px; right: -6px; animation-delay: -3s; }
    .hm-float-2 i { background: rgba(14, 165, 233, 0.1); color: var(--secondary); }
    @keyframes hmFloat { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }

    /* ---------- Stats ---------- */
    .hm-stats-wrap { position: relative; margin-top: -60px; z-index: 5; }
    .hm-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        box-shadow: 0 30px 60px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }
    .hm-stat {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 30px 28px;
        border-right: 1px solid #f1f5f9;
    }
    .hm-stat:last-child { border-right: none; }
    .hm-stat-icon {
        width: 54px; height: 54px;
        flex-shrink: 0;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        background: var(--gradient);
        color: #fff;
        font-size: 1.5rem;
    }
    .hm-stat-number {
        font-size: 2.1rem;
        font-weight: 800;
        line-height: 1;
        color: var(--dark);
        letter-spacing: -0.02em;
        font-variant-numeric: tabular-nums;
    }
    .hm-stat-label { color: var(--gray); font-size: 0.9rem; font-weight: 500; margin-top: 4px; }

    /* ---------- Services ---------- */
    .hm-service {
        display: block;
        height: 100%;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 34px 30px;
        color: inherit;
        text-decoration: none;
        position: relative;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    }
    .hm-service::before {
        content: '';
        position: absolute;
        inset: 0 0 auto 0;
        height: 3px;
        background: var(--gradient);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.35s ease;
    }
    .hm-service:hover { transform: translateY(-6px); box-shadow: 0 24px 50px rgba(99, 102, 241, 0.12); border-color: transparent; color: inherit; }
    .hm-service:hover::before { transform: scaleX(1); }
    .hm-service-icon {
        width: 58px; height: 58px;
        border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        background: rgba(99, 102, 241, 0.08);
        color: var(--primary);
        font-size: 1.6rem;
        margin-bottom: 22px;
        transition: all 0.3s ease;
    }
    .hm-service:hover .hm-service-icon { background: var(--gradient); color: #fff; }
    .hm-service h4 { font-size: 1.2rem; margin-bottom: 10px; }
    .hm-service p { color: var(--gray); margin-bottom: 18px; font-size: 0.95rem; }
    .hm-service-link { color: var(--primary); font-weight: 600; display: inline-flex; align-items: center; gap: 6px; transition: gap 0.25s ease; }
    .hm-service:hover .hm-service-link { gap: 10px; }

    /* ---------- About ---------- */
    .hm-about-media { position: relative; }
    .hm-about-media img { border-radius: 24px; box-shadow: 0 30px 60px rgba(15, 23, 42, 0.15); width: 100%; object-fit: cover; }
    .hm-about-badge {
        position: absolute;
        right: -16px;
        bottom: -20px;
        display: flex;
        align-items: center;
        gap: 12px;
        background: var(--gradient);
        color: #fff;
        padding: 18px 24px;
        border-radius: 18px;
        box-shadow: 0 20px 40px rgba(99, 102, 241, 0.35);
    }
    .hm-about-badge strong { font-size: 2.4rem; line-height: 1; font-weight: 800; }
    .hm-about-badge span { font-size: 0.85rem; line-height: 1.3; opacity: 0.9; }
    .hm-feature { display: flex; gap: 12px; align-items: flex-start; }
    .hm-feature i {
        width: 40px; height: 40px; flex-shrink: 0;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        background: #fff;
        border: 1px solid #e2e8f0;
        color: var(--primary);
        font-size: 1.2rem;
    }
    .hm-feature h6 { margin: 0 0 2px; font-size: 0.95rem; }
    .hm-feature p { margin: 0; font-size: 0.85rem; color: var(--gray); }

    /* ---------- Process ---------- */
    .hm-step {
        position: relative;
        height: 100%;
        padding: 32px 26px;
        border-radius: 20px;
        background: #fff;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    .hm-step:hover { border-color: rgba(99, 102, 241, 0.35); box-shadow: 0 20px 40px rgba(15, 23, 42, 0.06); }
    .hm-step-num {
        position: absolute;
        top: 22px;
        right: 24px;
        font-size: 2.4rem;
        font-weight: 800;
        color: #eef2ff;
        line-height: 1;
    }
    .hm-step-icon {
        width: 52px; height: 52px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        background: var(--dark);
        color: #fff;
        font-size: 1.4rem;
        margin-bottom: 20px;
    }
    .hm-step h5 { font-size: 1.1rem; margin-bottom: 8px; }
    .hm-step p { color: var(--gray); font-size: 0.92rem; margin: 0; }

    /* ---------- Why us ---------- */
    .hm-why { position: relative; overflow: hidden; }
    .hm-why::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(600px 300px at 15% 0%, rgba(99, 102, 241, 0.25), transparent 60%),
            radial-gradient(600px 300px at 85% 100%, rgba(14, 165, 233, 0.18), transparent 60%);
    }
    .hm-why-card {
        height: 100%;
        padding: 32px 26px;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.08);
        transition: all 0.3s ease;
    }
    .hm-why-card:hover { background: rgba(255, 255, 255, 0.07); transform: translateY(-4px); }
    .hm-why-icon {
        width: 52px; height: 52px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        background: var(--gradient);
        color: #fff;
        font-size: 1.4rem;
        margin-bottom: 20px;
    }
    .hm-why-card h5 { color: #fff; font-size: 1.1rem; margin-bottom: 8px; }
    .hm-why-card p { color: #94a3b8; font-size: 0.92rem; margin: 0; }

    /* ---------- Testimonials ---------- */
    .hm-quote {
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
        padding: 32px 28px;
        border-radius: 20px;
        background: #fff;
        border: 1px solid #e2e8f0;
    }
    .hm-quote-mark { position: absolute; top: 22px; right: 24px; font-size: 2.6rem; color: #eef2ff; }
    .hm-quote-text { color: #334155; flex: 1; margin-bottom: 24px; }

    /* ---------- Partners ---------- */
    .hm-partners { padding: 60px 0; background: #fff; border-top: 1px solid #f1f5f9; }
    .hm-partners-title {
        text-align: center;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        font-size: 0.8rem;
        font-weight: 600;
        color: #94a3b8;
        margin-bottom: 2rem;
    }

    /* ---------- CTA ---------- */
    .hm-btn-outline-light {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 14px 28px;
        border-radius: 50px;
        font-weight: 600;
        color: #fff;
        border: 2px solid rgba(255, 255, 255, 0.5);
        text-decoration: none;
        transition: all 0.25s ease;
    }
    .hm-btn-outline-light:hover { background: rgba(255, 255, 255, 0.12); border-color: #fff; color: #fff; }

    /* ---------- Contact ---------- */
    .hm-contact-card {
        height: 100%;
        padding: 36px 32px;
        border-radius: 24px;
        background: var(--dark);
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .hm-contact-card::after {
        content: '';
        position: absolute;
        width: 260px; height: 260px;
        right: -80px; bottom: -80px;
        border-radius: 50%;
        background: var(--gradient);
        opacity: 0.25;
        filter: blur(10px);
    }
    .hm-contact-card h4 { color: #fff; margin-bottom: 4px; }
    .hm-contact-intro { color: #94a3b8; margin-bottom: 28px; }
    .hm-contact-item { display: flex; gap: 16px; margin-bottom: 22px; position: relative; z-index: 1; }
    .hm-contact-item:last-child { margin-bottom: 0; }
    .hm-contact-item i {
        width: 46px; height: 46px; flex-shrink: 0;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        background: rgba(255, 255, 255, 0.08);
        color: #a5b4fc;
        font-size: 1.3rem;
    }
    .hm-contact-item h6 { color: #fff; margin: 0 0 4px; font-size: 0.95rem; }
    .hm-contact-item p { color: #cbd5e1; margin: 0; font-size: 0.92rem; }
    .hm-contact-item a { color: #cbd5e1; text-decoration: none; }
    .hm-contact-item a:hover { color: #fff; }

    /* ---------- Responsive ---------- */
    @media (max-width: 991px) {
        .hm-hero { padding: 130px 0 110px; }
        .hm-stat { border-right: none; border-bottom: 1px solid #f1f5f9; }
        .hm-about-badge { right: 12px; }
    }
    @media (max-width: 767px) {
        .hm-hero { text-align: center; }
        .hm-hero-lead { margin-left: auto; margin-right: auto; }
        .hm-hero-actions, .hm-hero-trust { justify-content: center; }
        .hm-window-body { padding: 20px; }
        .hm-bars { display: none; }
        .hm-float { display: none; }
        .hm-stat { padding: 22px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .hm-float { animation: none; }
    }
</style>
@endpush

@push('scripts')
<script>
    // Count-up animation for the statistics band
    (function () {
        const counters = document.querySelectorAll('.hm-count');
        if (!counters.length) return;
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        const animate = (el) => {
            const target = parseInt(el.dataset.target, 10) || 0;
            if (reduce || target === 0) { el.textContent = target.toLocaleString(); return; }
            const duration = 1600;
            const start = performance.now();
            const step = (now) => {
                const p = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - p, 3);
                el.textContent = Math.round(target * eased).toLocaleString();
                if (p < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        };

        if (!('IntersectionObserver' in window)) { counters.forEach(animate); return; }
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) { animate(entry.target); io.unobserve(entry.target); }
            });
        }, { threshold: 0.4 });
        counters.forEach((el) => io.observe(el));
    })();

    // After submitting the contact form the page reloads at the top — jump back to the form.
    @if(session('success') || $errors->any())
        document.getElementById('contact')?.scrollIntoView({ behavior: 'smooth' });
    @endif
</script>
@endpush
