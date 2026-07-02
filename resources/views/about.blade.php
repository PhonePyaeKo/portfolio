@extends('layouts.portfolio')

@section('title', 'About | Phone Pyae Ko')

@section('content')
@php
    $capabilities = ['HTML', 'CSS', 'Javascript', 'Jquery', 'Accessibility', 'Figma', 'Tailwind CSS'];
    $experiences = [
        [
            'role' => 'Freelance Developer',
            'period' => 'Nov 2023 - Present',
            'company' => null,
            'description' => 'Ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
        ],
        [
            'role' => 'Front-End Intern',
            'period' => 'Sep 2023 - Nov 2023',
            'company' => 'Roos Tech',
            'description' => 'Ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.',
        ],
    ];
@endphp

<div id="about-page">
    {{-- Navigation --}}
    <header class="sticky top-0 z-50 border-b border-portfolio-border/40 bg-portfolio-bg/95 backdrop-blur-md">
        <div class="mx-auto flex max-w-[1224px] items-center justify-between px-6 py-6 lg:px-[60px]">
            <a href="{{ url('/') }}" class="font-display text-[28px] tracking-[-0.32px] text-portfolio-muted uppercase sm:text-[32px]">
                phone pyae ko
            </a>

            <button
                type="button"
                id="mobile-menu-toggle"
                class="inline-flex items-center justify-center rounded-md p-2 text-portfolio-muted hover:text-white lg:hidden"
                aria-expanded="false"
                aria-controls="mobile-menu"
                aria-label="Toggle navigation"
            >
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path id="menu-icon-open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 17h16"/>
                    <path id="menu-icon-close" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <nav class="hidden items-center gap-8 font-nav text-base font-medium tracking-[-0.48px] text-portfolio-muted lg:flex">
                <a href="{{ url('/#projects') }}" class="transition hover:text-white">Work</a>
                <a href="{{ url('/about') }}" class="text-white transition hover:text-white">About</a>
                <a href="#contact" class="transition hover:text-white">Contact</a>
            </nav>
        </div>

        <nav id="mobile-menu" class="hidden border-t border-portfolio-border/40 px-6 py-4 lg:hidden">
            <div class="flex flex-col gap-4 font-nav text-base font-medium tracking-[-0.48px] text-portfolio-muted">
                <a href="{{ url('/#projects') }}" class="mobile-nav-link transition hover:text-white">Work</a>
                <a href="{{ url('/about') }}" class="mobile-nav-link text-white transition hover:text-white">About</a>
                <a href="#contact" class="mobile-nav-link transition hover:text-white">Contact</a>
            </div>
        </nav>
    </header>

    <main>
        {{-- About hero --}}
        <section class="mx-auto max-w-[1224px] px-6 pt-20 pb-16 lg:px-[108px] lg:pt-40 lg:pb-[120px]">
            <div class="grid gap-12 lg:grid-cols-[minmax(0,1fr)_minmax(0,704px)] lg:gap-24">
                <h1 class="font-display text-[clamp(3.5rem,10vw,6.3rem)] leading-[0.9] text-white uppercase">
                    About me
                </h1>

                <div class="flex flex-col gap-12">
                    <div class="flex flex-col gap-4">
                        <p class="text-[clamp(1.5rem,4vw,2rem)] font-medium leading-snug text-white">
                            I am a front-end developer based in Sydney. Has Mechanical Engineering background.
                        </p>
                        <p class="text-lg leading-normal text-portfolio-muted">
                            I am a front-end developer based in Sydney looking for exciting opportunities. Has Mechanical Engineering background. Likes to focus on accessibility when developing. Passionate and curious about solving problems. Currently, I'm exploring Reactjs, Webflow and a bit of Designing. While I am not programming, I enjoy playing football, photography and playing Valorant. Learning more to improve skill.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-4">
                        <a
                            href="#"
                            class="inline-flex h-[54px] items-center gap-3 rounded-full bg-portfolio-primary pl-6 pr-1.5 text-base font-bold text-portfolio-bg uppercase transition hover:brightness-105"
                        >
                            Download Resume
                            <span class="flex size-[42px] items-center justify-center rounded-full bg-portfolio-bg">
                                <svg class="size-5 text-portfolio-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v12m0 0l-4-4m4 4l4-4M4 21h16"/>
                                </svg>
                            </span>
                        </a>
                        <a href="#" class="flex size-[54px] items-center justify-center rounded-full bg-portfolio-social transition hover:bg-portfolio-border" aria-label="LinkedIn">
                            <svg class="size-[26px] text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        </a>
                        <a href="#" class="flex size-[54px] items-center justify-center rounded-full bg-portfolio-social transition hover:bg-portfolio-border" aria-label="GitHub">
                            <svg class="size-[26px] text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.374 0 0 5.373 0 12c0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23A11.509 11.509 0 0112 5.803c1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576C20.566 21.797 24 17.3 24 12c0-6.627-5.373-12-12-12z"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-16 overflow-hidden rounded-2xl bg-portfolio-muted lg:mt-[120px]">
                <div class="relative mx-auto aspect-square max-w-[343px] lg:aspect-[1224/700] lg:max-w-none">
                    <img
                        src="{{ asset('images/portfolio/about-portrait.jpg') }}"
                        onerror="this.onerror=null;this.src='{{ asset('images/portfolio/portrait.jpg') }}';"
                        alt="Phone Pyae Ko portrait"
                        class="absolute inset-x-0 bottom-0 mx-auto h-full w-full object-cover object-top lg:h-[93%] lg:w-auto"
                    >
                </div>
            </div>
        </section>

        {{-- Capabilities --}}
        <section class="border-t border-portfolio-border">
            <div class="mx-auto grid max-w-[1224px] gap-8 px-6 py-16 lg:grid-cols-2 lg:gap-6 lg:px-[108px] lg:py-20">
                <h2 class="font-display text-[clamp(2.75rem,7vw,4.75rem)] leading-none text-white uppercase">
                    My Capabilities
                </h2>

                <div class="flex flex-col gap-8">
                    <p class="text-lg leading-normal text-portfolio-muted">
                        I am always looking to add more skills. Morbi egestas neque eu blandit fermentum. Nulla ac lobortis ligula. Pellentesque ac ex at purus faucibus tristique ut et dolor.
                    </p>

                    <div class="flex flex-wrap gap-4">
                        @foreach ($capabilities as $capability)
                            <span class="rounded-full border border-portfolio-border px-8 py-4 text-base font-bold text-white uppercase lg:px-10 lg:py-5">
                                {{ $capability }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- Experience --}}
        <section class="border-t border-portfolio-border">
            <div class="mx-auto grid max-w-[1224px] gap-8 px-6 py-16 lg:grid-cols-2 lg:gap-6 lg:px-[108px] lg:py-20">
                <h2 class="font-display text-[clamp(2.75rem,7vw,4.75rem)] leading-none text-white uppercase">
                    My Experience
                </h2>

                <div class="flex flex-col gap-16 lg:gap-20">
                    @foreach ($experiences as $experience)
                        <article class="flex flex-col gap-4">
                            <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                                <div class="flex flex-col gap-2">
                                    <h3 class="text-2xl font-medium leading-tight tracking-[-0.24px] text-white">
                                        {{ $experience['role'] }}
                                    </h3>
                                    @if ($experience['company'])
                                        <p class="text-lg font-semibold leading-normal text-portfolio-primary">
                                            {{ $experience['company'] }}
                                        </p>
                                    @endif
                                </div>
                                <p class="text-lg leading-normal text-portfolio-muted sm:whitespace-nowrap">
                                    {{ $experience['period'] }}
                                </p>
                            </div>
                            <p class="text-lg leading-normal text-portfolio-muted">
                                {{ $experience['description'] }}
                            </p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Contact --}}
        <section id="contact" class="border-t border-portfolio-border">
            <div class="mx-auto grid max-w-[1224px] gap-16 px-6 py-16 lg:grid-cols-2 lg:gap-6 lg:px-[108px] lg:py-20">
                <div class="flex flex-col justify-between gap-12">
                    <div class="flex flex-col gap-10">
                        <div class="flex flex-col gap-4">
                            <h2 class="font-display text-[clamp(3rem,8vw,4.75rem)] leading-none text-white">Let's connect</h2>

                            <div class="flex flex-col gap-2">
                                <p class="text-lg text-portfolio-muted">
                                    Say hello at
                                    <a href="mailto:robertgarcia@gmail.com" class="text-white underline decoration-portfolio-primary underline-offset-4 transition hover:text-portfolio-primary">
                                        robertgarcia@gmail.com
                                    </a>
                                </p>
                                <p class="text-lg text-portfolio-muted">
                                    For more info, here's my
                                    <a href="#" class="text-white underline decoration-portfolio-primary underline-offset-4 transition hover:text-portfolio-primary">resume</a>.
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-6">
                            <a href="#" class="text-portfolio-primary transition hover:text-white" aria-label="LinkedIn">
                                <svg class="size-8" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                            </a>
                            <a href="#" class="text-portfolio-primary transition hover:text-white" aria-label="GitHub">
                                <svg class="size-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.374 0 0 5.373 0 12c0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23A11.509 11.509 0 0112 5.803c1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576C20.566 21.797 24 17.3 24 12c0-6.627-5.373-12-12-12z"/></svg>
                            </a>
                            <a href="#" class="text-portfolio-primary transition hover:text-white" aria-label="Twitter">
                                <svg class="size-8" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            </a>
                            <a href="#" class="text-portfolio-primary transition hover:text-white" aria-label="Instagram">
                                <svg class="size-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                            </a>
                        </div>
                    </div>

                    <p class="text-base font-medium text-portfolio-muted">
                        &copy; {{ date('Y') }} Phone Pyae Ko
                    </p>
                </div>

                <form action="#" method="POST" class="flex flex-col gap-6">
                    @csrf
                    <div class="flex flex-col gap-2">
                        <label for="about-name" class="text-base font-medium text-portfolio-muted">Name</label>
                        <input
                            type="text"
                            id="about-name"
                            name="name"
                            placeholder="John Doe"
                            class="rounded bg-portfolio-card px-4 py-3 text-lg text-white outline-none ring-0 transition focus:ring-2 focus:ring-portfolio-primary/40"
                        >
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="about-email" class="text-base font-medium text-portfolio-muted">Email</label>
                        <input
                            type="email"
                            id="about-email"
                            name="email"
                            class="rounded bg-portfolio-card px-4 py-3 text-lg text-white outline-none transition focus:ring-2 focus:ring-portfolio-primary/40"
                        >
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="about-subject" class="text-base font-medium text-portfolio-muted">Subject</label>
                        <input
                            type="text"
                            id="about-subject"
                            name="subject"
                            class="rounded bg-portfolio-card px-4 py-3 text-lg text-white outline-none transition focus:ring-2 focus:ring-portfolio-primary/40"
                        >
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="about-message" class="text-base font-medium text-portfolio-muted">Message</label>
                        <textarea
                            id="about-message"
                            name="message"
                            rows="6"
                            class="resize-none rounded bg-portfolio-card px-4 py-3 text-lg text-white outline-none transition focus:ring-2 focus:ring-portfolio-primary/40"
                        ></textarea>
                    </div>
                    <button
                        type="submit"
                        class="inline-flex h-[54px] w-fit items-center justify-center rounded-full bg-portfolio-primary px-10 text-base font-bold text-portfolio-bg uppercase transition hover:brightness-105"
                    >
                        Submit
                    </button>
                </form>
            </div>
        </section>
    </main>
</div>
@endsection
