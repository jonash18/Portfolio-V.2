
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#FAF7F8">
    <meta name="description" content="Jonash Valencia — Full-Stack Developer portfolio, projects, skills, and experience.">

    <title>@yield('title', 'Jonash Valencia | Developer Portfolio')</title>

    {{-- Apply saved theme before page rendering --}}
    <script>
        (() => {
            try {
                const savedTheme = localStorage.getItem('portfolio-theme');
                const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                document.documentElement.dataset.theme =
                    savedTheme || (systemDark ? 'dark' : 'light');
            } catch (error) {
                document.documentElement.dataset.theme = 'light';
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="overflow-x-hidden">

    {{-- Scroll Progress --}}
    <div class="scroll-progress" id="scrollProgress"></div>

    {{-- ==========================================
         NAVIGATION
    ========================================== --}}
    <header class="fixed inset-x-0 top-0 z-50 px-4 pt-4 sm:px-6">

        <nav class="page-shell flex min-h-[72px] items-center justify-between rounded-2xl border border-border bg-background/85 px-5 shadow-sm backdrop-blur-xl md:px-7">

            {{-- Brand --}}
            <a href="#home" class="group flex items-center gap-3" aria-label="Jonash Valencia home">

                <div class="flex h-10 w-10 items-center justify-center bg-accent text-accent-foreground transition-transform duration-300 group-hover:rotate-6">
                    <span class="text-lg font-bold tracking-tighter">JV.</span>
                </div>

                <div class="hidden sm:block">
                    <p class="text-sm font-bold tracking-tight">JONASH VALENCIA</p>
                    <p class="mt-0.5 text-[9px] font-medium uppercase tracking-[0.2em] text-muted">
                        Developer Portfolio
                    </p>
                </div>

            </a>

            {{-- Desktop Navigation --}}
            <div class="hidden items-center gap-7 lg:flex">

                @foreach ([
                    'About' => '#about',
                    'Skills' => '#skills',
                    'Projects' => '#projects',
                    'Experience' => '#experience',
                    'Education' => '#education',
                    'Certificates' => '#certificates',
                    'Contact' => '#contact',
                ] as $label => $link)

                    <a href="{{ $link }}"
                        class="desktop-nav-link text-[11px] font-semibold tracking-wide text-muted transition-colors duration-200 hover:text-accent">
                        {{ $label }}
                    </a>

                @endforeach

            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3">

                {{-- Theme Toggle --}}
                <button
                    id="theme-toggle"
                    type="button"
                    class="flex h-10 w-10 items-center justify-center rounded-full border border-border transition-colors hover:bg-surface-muted"
                    aria-label="Toggle color theme"
                    title="Toggle theme">

                    <svg id="theme-icon-light"
                        class="hidden"
                        xmlns="http://www.w3.org/2000/svg"
                        width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor"
                        stroke-width="1.7" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="12" r="4"/>
                        <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/>
                    </svg>

                    <svg id="theme-icon-dark"
                        xmlns="http://www.w3.org/2000/svg"
                        width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor"
                        stroke-width="1.7" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M20.985 12.486a9 9 0 1 1-9.473-9.472c.405-.022.617.46.402.803a6.5 6.5 0 0 0 8.268 8.268c.344-.215.825-.003.803.401"/>
                    </svg>

                </button>

                {{-- Contact CTA --}}
                <a href="#contact"
                    class="hidden bg-accent px-5 py-3 text-[11px] font-bold text-accent-foreground transition-opacity hover:opacity-80 sm:inline-flex">
                    LET'S TALK
                    <span class="ml-2">↗</span>
                </a>

                {{-- Mobile Menu Toggle --}}
                <button
                    id="mobile-menu-toggle"
                    type="button"
                    class="flex h-10 w-10 items-center justify-center rounded-full border border-border lg:hidden"
                    aria-label="Open navigation menu"
                    aria-expanded="false"
                    aria-controls="mobile-menu">

                    <svg id="menu-open-icon"
                        xmlns="http://www.w3.org/2000/svg"
                        width="20" height="20" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round">
                        <path d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>

                    <svg id="menu-close-icon"
                        class="hidden"
                        xmlns="http://www.w3.org/2000/svg"
                        width="20" height="20" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round">
                        <path d="m18 6-12 12M6 6l12 12"/>
                    </svg>

                </button>

            </div>

        </nav>

        {{-- Mobile Navigation --}}
        <div id="mobile-menu"
            class="page-shell mt-2 hidden overflow-hidden rounded-2xl border border-border bg-background/95 p-3 shadow-xl backdrop-blur-xl lg:hidden">

            @foreach ([
                'About' => '#about',
                'Skills' => '#skills',
                'Projects' => '#projects',
                'Experience' => '#experience',
                'Education' => '#education',
                'Certificates' => '#certificates',
                'Contact' => '#contact',
            ] as $label => $link)

                <a href="{{ $link }}"
                    class="mobile-nav-link block rounded-xl px-4 py-3 text-sm font-medium text-muted transition-colors hover:bg-surface-muted hover:text-accent">
                    {{ $label }}
                </a>

            @endforeach

        </div>

    </header>

    {{-- ==========================================
         PAGE CONTENT
    ========================================== --}}
    <main>
        @yield('content')
    </main>

    {{-- ==========================================
         FOOTER
    ========================================== --}}
<footer class="relative overflow-hidden border-t border-[var(--color-border)] bg-[var(--color-background)]">

    <div class="page-shell">

        <!-- Closing statement -->
        <div class="relative py-24 md:py-32">

            <p class="section-kicker mb-8">
                HAVE A PROJECT IN MIND?
            </p>

            <h2 class="max-w-5xl text-5xl font-semibold leading-[0.95] tracking-[-0.06em] sm:text-7xl lg:text-8xl">
                Let's make
                <span class="block text-[var(--color-accent)]">
                    something
                </span>
                meaningful.
            </h2>

            <div class="mt-12 flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">

                <a
                    href="mailto:valencianash1018@gmail.com"
                    class="group inline-flex w-fit items-center gap-4 border-b border-[var(--color-accent)] pb-3 text-lg font-medium transition-colors hover:text-[var(--color-accent)] md:text-xl"
                >
                    valencianash1018@gmail.com
                    <span class="transition-transform duration-300 group-hover:translate-x-2 group-hover:-translate-y-1">
                        ↗
                    </span>
                </a>

                <a
                    href="https://github.com/jonash18"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="text-sm text-[var(--color-muted)] transition-colors hover:text-[var(--color-accent)]"
                >
                    Find me on GitHub ↗
                </a>

            </div>

        </div>

        <!-- Large brand -->
        <div class="overflow-hidden border-t border-[var(--color-border)] pt-8">

            <div class="flex items-end justify-between gap-4">

                <span class="select-none text-[clamp(7rem,24vw,22rem)] font-bold leading-[0.72] tracking-[-0.1em] text-[var(--color-foreground)]">
                    JV<span class="text-[var(--color-accent)]">.</span>
                </span>

                <a
                    href="#home"
                    aria-label="Back to top"
                    class="mb-2 flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-[var(--color-border)] text-xl transition-all duration-300 hover:border-[var(--color-accent)] hover:bg-[var(--color-accent)] hover:text-white"
                >
                    ↑
                </a>

            </div>

        </div>

        <!-- Footer bottom -->
        <div class="mt-12 flex flex-col gap-6 border-t border-[var(--color-border)] py-7 md:flex-row md:items-center md:justify-between">

            <p class="text-xs text-[var(--color-muted)]">
                © {{ date('Y') }} Jonash Valencia. All rights reserved.
            </p>

            <nav class="flex flex-wrap gap-x-6 gap-y-3 text-xs text-[var(--color-muted)]">
                <a href="#about" class="transition-colors hover:text-[var(--color-accent)]">About</a>
                <a href="#projects" class="transition-colors hover:text-[var(--color-accent)]">Projects</a>
                <a href="#education" class="transition-colors hover:text-[var(--color-accent)]">Education</a>
                <a href="#contact" class="transition-colors hover:text-[var(--color-accent)]">Contact</a>
            </nav>

            <p class="text-xs text-[var(--color-muted)]">
                Designed & built with purpose.
            </p>

        </div>

    </div>

</footer>



    {{-- ==========================================
         THEME, NAVIGATION & SCROLL INTERACTIONS
    ========================================== --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {

            const html = document.documentElement;

            // =====================================
            // THEME TOGGLE
            // =====================================

            const themeToggle = document.getElementById('theme-toggle');
            const lightIcon = document.getElementById('theme-icon-light');
            const darkIcon = document.getElementById('theme-icon-dark');

            function updateThemeIcon() {
                const isDark = html.dataset.theme === 'dark';

                lightIcon?.classList.toggle('hidden', !isDark);
                darkIcon?.classList.toggle('hidden', isDark);

                document.querySelector('meta[name="theme-color"]')
                    ?.setAttribute('content', isDark ? '#050505' : '#FAF7F8');
            }

            updateThemeIcon();

            themeToggle?.addEventListener('click', () => {
                const nextTheme =
                    html.dataset.theme === 'dark' ? 'light' : 'dark';

                html.dataset.theme = nextTheme;

                try {
                    localStorage.setItem('portfolio-theme', nextTheme);
                } catch (error) {
                    // Theme still works for the current page.
                }

                updateThemeIcon();
            });

            // =====================================
            // MOBILE NAVIGATION
            // =====================================

            const menuToggle = document.getElementById('mobile-menu-toggle');
            const mobileMenu = document.getElementById('mobile-menu');

            const openIcon = document.getElementById('menu-open-icon');
            const closeIcon = document.getElementById('menu-close-icon');

            function closeMobileMenu() {
                mobileMenu?.classList.add('hidden');
                openIcon?.classList.remove('hidden');
                closeIcon?.classList.add('hidden');

                menuToggle?.setAttribute('aria-expanded', 'false');
                menuToggle?.setAttribute('aria-label', 'Open navigation menu');
            }

            menuToggle?.addEventListener('click', () => {
                const isOpen = !mobileMenu.classList.contains('hidden');

                mobileMenu.classList.toggle('hidden', isOpen);
                openIcon?.classList.toggle('hidden', !isOpen);
                closeIcon?.classList.toggle('hidden', isOpen);

                menuToggle.setAttribute('aria-expanded', String(!isOpen));
                menuToggle.setAttribute(
                    'aria-label',
                    isOpen ? 'Open navigation menu' : 'Close navigation menu'
                );
            });

            document.querySelectorAll('.mobile-nav-link').forEach(link => {
                link.addEventListener('click', closeMobileMenu);
            });

            document.addEventListener('keydown', event => {
                if (event.key === 'Escape') {
                    closeMobileMenu();
                }
            });

            // =====================================
            // SCROLL PROGRESS
            // =====================================

            const progressBar = document.getElementById('scrollProgress');

            function updateScrollProgress() {
                const scrollableHeight =
                    document.documentElement.scrollHeight - window.innerHeight;

                const progress = scrollableHeight > 0
                    ? (window.scrollY / scrollableHeight) * 100
                    : 0;

                if (progressBar) {
                    progressBar.style.width = `${progress}%`;
                }
            }

            let scrollTicking = false;

            window.addEventListener('scroll', () => {
                if (!scrollTicking) {
                    window.requestAnimationFrame(() => {
                        updateScrollProgress();
                        scrollTicking = false;
                    });

                    scrollTicking = true;
                }
            }, { passive: true });

            window.addEventListener('resize', updateScrollProgress);

            updateScrollProgress();

            // =====================================
            // ACTIVE NAVIGATION
            // =====================================

            const desktopLinks = document.querySelectorAll('.desktop-nav-link');
            const mobileLinks = document.querySelectorAll('.mobile-nav-link');

            const allSectionLinks = [
                ...desktopLinks,
                ...mobileLinks
            ];

            const sections = [
                ...new Set(
                    allSectionLinks
                        .map(link => {
                            const href = link.getAttribute('href');

                            return href?.startsWith('#')
                                ? document.querySelector(href)
                                : null;
                        })
                        .filter(Boolean)
                )
            ];

            function setActiveSection(sectionId) {
                allSectionLinks.forEach(link => {
                    const isActive =
                        link.getAttribute('href') === `#${sectionId}`;

                    link.classList.toggle('is-active', isActive);

                    if (isActive) {
                        link.setAttribute('aria-current', 'location');
                    } else {
                        link.removeAttribute('aria-current');
                    }
                });
            }

            if ('IntersectionObserver' in window && sections.length) {
                const sectionObserver = new IntersectionObserver(entries => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            setActiveSection(entry.target.id);
                        }
                    });
                }, {
                    rootMargin: '-25% 0px -60% 0px',
                    threshold: 0
                });

                sections.forEach(section => {
                    sectionObserver.observe(section);
                });
            }

            // Update active state immediately when a mobile link is clicked.
            mobileLinks.forEach(link => {
                link.addEventListener('click', () => {
                    const targetId = link.getAttribute('href').substring(1);
                    setActiveSection(targetId);
                });
            });

        });
    </script>

</body>
</html>