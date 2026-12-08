
@extends('layouts.app')

@section('title', 'Jonash Valencia | Full-Stack Developer')

@section('content')

{{-- ==========================================
     HERO SECTION
========================================== --}}
<section id="home"
    class="relative isolate flex min-h-screen items-center overflow-hidden px-6 pb-20 pt-36">

    {{-- Background Elements --}}
    <div class="pointer-events-none absolute inset-0 -z-10 grid-background opacity-70"></div>
    <div class="pointer-events-none absolute -right-40 top-20 -z-10 h-[500px] w-[500px] rounded-full bg-accent/5 blur-[120px]"></div>
    <div class="pointer-events-none absolute -bottom-40 left-0 -z-10 h-[400px] w-[400px] rounded-full bg-accent/5 blur-[120px]"></div>

    <div class="page-shell relative">

        <div class="grid items-center gap-16 lg:grid-cols-[1.15fr_0.85fr] lg:gap-12">

            {{-- LEFT: INTRODUCTION --}}
            <div class="relative z-10">

                {{-- Availability / Identity Label --}}
                <div class="mb-9 flex animate-fade-up items-center gap-3"
                    style="animation-delay: 100ms">

                    <span class="relative flex h-2.5 w-2.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-accent opacity-30"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-accent"></span>
                    </span>

                    <span class="text-[10px] font-bold uppercase tracking-[0.24em] text-muted">
                        Personal Portfolio / 2026
                    </span>

                </div>

                {{-- Main Heading --}}
                <div class="animate-fade-up" style="animation-delay: 200ms">

                    <p class="mb-3 text-lg font-medium tracking-tight text-muted sm:text-xl">
                        Hello, I'm
                    </p>

                    <h1 class="display-title max-w-4xl">
                        Jonash
                        <span class="block">Valencia<span class="text-accent">.</span></span>
                    </h1>

                </div>

                {{-- Role --}}
                <div class="mt-8 animate-fade-up" style="animation-delay: 300ms">

                    <div class="flex flex-wrap items-center gap-x-4 gap-y-2">

                        <span class="h-px w-10 bg-accent"></span>

                        <h2 class="text-sm font-bold uppercase tracking-[0.2em] sm:text-base">
                            Full-Stack Developer
                        </h2>

                    </div>

                    <p class="mt-6 max-w-xl text-base leading-8 text-muted sm:text-lg">
                        I build practical digital solutions through
                        <span class="font-semibold text-foreground">web development, backend workflows,</span>
                        and <span class="font-semibold text-foreground">database design.</span>
                        Always exploring, learning, and turning ideas into working systems.
                    </p>

                </div>

                {{-- Actions --}}
                <div class="mt-10 flex animate-fade-up flex-wrap items-center gap-4"
                    style="animation-delay: 400ms">

                    <a href="#projects" class="button-primary group">
                        EXPLORE MY WORK

                        <span class="transition-transform duration-300 group-hover:translate-x-1 group-hover:-translate-y-1">
                            ↗
                        </span>
                    </a>

                    <a href="#contact" class="button-outline group">
                        LET'S CONNECT

                        <span class="transition-transform duration-300 group-hover:translate-x-1">
                            →
                        </span>
                    </a>

                </div>

                {{-- Social Links --}}
                <div class="mt-12 flex animate-fade-up items-center gap-6"
                    style="animation-delay: 500ms">

                    <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-muted">
                        Find me on
                    </span>

                    <a href="https://github.com/jonash18"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="text-xs font-semibold transition-colors hover:text-accent">
                        GITHUB ↗
                    </a>

                    <span class="h-4 w-px bg-border"></span>

                    <a href="#contact"
                        class="text-xs font-semibold transition-colors hover:text-accent">
                        CONTACT ↗
                    </a>

                </div>

            </div>

            {{-- RIGHT: CREATIVE DEVELOPER VISUAL --}}
            <div class="relative mx-auto w-full max-w-[540px] animate-fade-in lg:ml-auto"
                style="animation-delay: 300ms">

                {{-- Main Visual Frame --}}
                <div class="relative aspect-[0.92] overflow-hidden border border-border bg-surface">

                    {{-- Grid --}}
                    <div class="absolute inset-0 grid-background opacity-80"></div>

                    {{-- Decorative Circle --}}
                    <div class="absolute -right-20 -top-20 h-80 w-80 rounded-full border border-accent/20"></div>
                    <div class="absolute -right-10 -top-10 h-60 w-60 rounded-full border border-accent/20"></div>

                    {{-- Main Initial Composition --}}
                    <div class="absolute inset-0 flex items-center justify-center">

                        <div class="relative">

                            <div class="select-none text-[clamp(170px,25vw,300px)] font-bold leading-none tracking-[-0.12em] text-accent/10">
                                JV
                            </div>

                            <div class="absolute inset-0 flex items-center justify-center">

                                <div class="flex h-36 w-36 items-center justify-center border border-accent/40 bg-background/90 shadow-2xl backdrop-blur-sm sm:h-44 sm:w-44">

                                    <span class="text-6xl font-bold tracking-[-0.1em] text-accent sm:text-7xl">
                                        JV<span class="text-muted">.</span>
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- Top Label --}}
                    <div class="absolute left-6 top-6 flex items-center gap-2">

                        <span class="h-2 w-2 bg-accent"></span>

                        <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-muted">
                            Developer / Philippines
                        </span>

                    </div>

                    {{-- Bottom Label --}}
                    <div class="absolute bottom-6 left-6 right-6 flex items-end justify-between">

                        <div>
                            <p class="text-[9px] font-semibold uppercase tracking-[0.2em] text-muted">
                                Focus
                            </p>

                            <p class="mt-2 text-xs font-bold tracking-wide">
                                DEVELOPMENT & TECHNOLOGY
                            </p>
                        </div>

                        <span class="text-xs font-semibold text-muted">
                            01 / 08
                        </span>

                    </div>

                </div>

                {{-- Floating Technical Card --}}
                <div class="animate-float absolute -bottom-8 -left-5 w-[190px] border border-border bg-background p-4 shadow-xl sm:-left-10 sm:w-[220px]">

                    <div class="mb-4 flex items-center justify-between">
                        <span class="text-[9px] font-bold uppercase tracking-[0.2em] text-muted">
                            Currently exploring
                        </span>

                        <span class="text-xs text-accent">✳</span>
                    </div>

                    <div class="space-y-3 font-mono text-[10px]">

                        <div class="flex items-center gap-3">
                            <span class="text-muted">01</span>
                            <span class="font-semibold">Backend Development</span>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="text-muted">02</span>
                            <span class="font-semibold">Database Design</span>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="text-muted">03</span>
                            <span class="font-semibold">Web Applications</span>
                        </div>

                    </div>

                </div>

                {{-- Floating Number --}}
                <div class="absolute -right-3 -top-7 hidden text-right sm:block">

                    <p class="text-4xl font-bold tracking-tighter text-accent">
                        01<span class="text-muted">.</span>
                    </p>

                    <p class="mt-1 text-[9px] font-semibold uppercase tracking-[0.2em] text-muted">
                        Introduction
                    </p>

                </div>

            </div>

        </div>

        {{-- Bottom Scroll Indicator --}}
        <div class="mt-28 hidden items-center justify-between border-t border-border pt-6 md:flex">

            <p class="text-[9px] font-bold uppercase tracking-[0.22em] text-muted">
                Scroll to explore
            </p>

            <div class="flex items-center gap-3">
                <span class="h-px w-12 bg-border"></span>

                <a href="#about"
                    class="text-[10px] font-bold uppercase tracking-[0.18em] transition-colors hover:text-accent">
                    Discover more ↓
                </a>
            </div>

            <p class="text-[9px] font-semibold uppercase tracking-[0.2em] text-muted">
                Based in the Philippines
            </p>

        </div>

    </div>

</section>

{{-- ==========================================
     ABOUT SECTION
========================================== --}}
<section id="about" class="relative overflow-hidden px-6 py-32">

    <div class="page-shell">

        {{-- Section Header --}}
        <div class="mb-20 grid gap-8 lg:grid-cols-[0.7fr_1.3fr]">

            <div>
                <span class="section-kicker">02 / About me</span>

                <p class="mt-6 text-xs font-semibold uppercase tracking-[0.18em] text-muted">
                    A little about my journey
                </p>
            </div>

            <div>
                <h2 class="section-title max-w-4xl">
                    Curious by nature.
                    <span class="text-accent">Driven to build.</span>
                </h2>
            </div>

        </div>

        {{-- Main About Composition --}}
        <div class="grid items-start gap-14 lg:grid-cols-[1fr_0.8fr] lg:gap-24">

            {{-- Left: Personal Introduction --}}
            <div>

                <div class="border-l-2 border-accent pl-6 sm:pl-8">

                    <p class="text-xl font-medium leading-relaxed tracking-tight sm:text-2xl">
                        I'm Jonash Valencia, an aspiring software developer
                        interested in building useful digital systems and
                        understanding how technology works behind the scenes.
                    </p>

                </div>

                <div class="mt-10 space-y-6 text-sm leading-8 text-muted sm:text-base">

                    <p>
                        My programming journey started with exploring Python
                        and C++, eventually leading me into web development,
                        database management, and application development.
                    </p>

                    <p>
                        Through academic and personal projects, I've worked
                        with different technologies to build web applications,
                        management systems, and software prototypes.
                    </p>

                    <p>
                        I'm particularly interested in backend workflows,
                        database design, and connecting different parts of
                        an application into a working system.
                    </p>

                    <p>
                        Currently pursuing a Bachelor of Science in
                        Information Technology at the Polytechnic University
                        of the Philippines, Sto. Tomas Campus, I continue
                        to strengthen my technical foundation through
                        hands-on development and continuous learning.
                    </p>

                </div>

                {{-- Signature / Closing --}}
                <div class="mt-12 flex items-center gap-4">

                    <div class="flex h-12 w-12 items-center justify-center bg-accent text-accent-foreground">
                        <span class="text-lg font-bold">JV.</span>
                    </div>

                    <div>
                        <p class="text-sm font-bold">Jonash Valencia</p>
                        <p class="mt-1 text-[10px] uppercase tracking-[0.17em] text-muted">
                            Full-Stack Developer
                        </p>
                    </div>

                </div>

            </div>

            {{-- Right: Technical Profile --}}
            <div class="relative">

                <div class="absolute -right-6 -top-6 -z-10 h-40 w-40 border border-accent/20"></div>

                <div class="border border-border bg-surface p-7 sm:p-9">

                    <div class="flex items-center justify-between border-b border-border pb-6">

                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-muted">
                            Developer Profile
                        </p>

                        <span class="text-xs font-semibold text-accent">
                            JV / 2026
                        </span>

                    </div>

                    {{-- Profile Rows --}}
                    <div class="divide-y divide-border">

                        <div class="grid grid-cols-[100px_1fr] gap-4 py-6">
                            <p class="text-xs text-muted">Education</p>
                            <p class="text-sm font-semibold">
                                BS Information Technology
                            </p>
                        </div>

                        <div class="grid grid-cols-[100px_1fr] gap-4 py-6">
                            <p class="text-xs text-muted">University</p>
                            <p class="text-sm font-semibold">
                                PUP Sto. Tomas
                            </p>
                        </div>

                        <div class="grid grid-cols-[100px_1fr] gap-4 py-6">
                            <p class="text-xs text-muted">Primary Focus</p>
                            <p class="text-sm font-semibold">
                                Full-Stack Development
                            </p>
                        </div>

                        <div class="grid grid-cols-[100px_1fr] gap-4 py-6">
                            <p class="text-xs text-muted">Interests</p>
                            <p class="text-sm font-semibold leading-6">
                                Backend Systems, Databases, Web Applications
                            </p>
                        </div>

                    </div>

                    {{-- Technical Interests --}}
                    <div class="border-t border-border pt-7">

                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-muted">
                            What drives me
                        </p>

                        <div class="mt-5 flex flex-wrap gap-2">

                            @foreach (['Problem Solving', 'Continuous Learning', 'System Design', 'Building Solutions'] as $interest)
                                <span class="border border-border px-3 py-2 text-[10px] font-semibold">
                                    {{ $interest }}
                                </span>
                            @endforeach

                        </div>

                    </div>

                </div>

                {{-- Bottom Decorative Label --}}
                <div class="mt-5 flex items-center justify-between">
                    <span class="text-[9px] font-semibold uppercase tracking-[0.2em] text-muted">
                        Learning through building
                    </span>

                    <span class="text-xs text-accent">✳</span>
                </div>

            </div>

        </div>

    </div>

</section>

{{-- =========================================
     SKILLS & TECHNOLOGIES
========================================= --}}
<section id="skills" class="relative overflow-hidden py-20 md:py-24">
    <div class="page-shell">

        <div class="flex flex-col gap-8 md:flex-row md:items-end md:justify-between">
            <div>
                <span class="section-kicker">03 / Skills & Technologies</span>
                <h2 class="section-title mt-6 max-w-3xl">
                    My tools.<br>
                    <span>My technologies.</span>
                </h2>
            </div>

            <p class="muted-copy max-w-sm text-sm">
                Technologies and tools I've explored and applied through
                academic projects, independent development, and continuous learning.
            </p>
        </div>

        <div class="mt-16 grid grid-cols-1 gap-5 lg:grid-cols-2">

            {{-- Backend --}}
            <div class="interactive-card p-7 md:p-9">
                <div class="flex items-start justify-between">
                    <div>
                        <span class="text-xs font-semibold tracking-[0.2em] text-muted">01</span>
                        <h3 class="mt-5 text-2xl font-bold tracking-tight">Backend Development</h3>
                    </div>
                    <span class="text-3xl font-light text-accent">⌘</span>
                </div>

                <p class="muted-copy mt-4 text-sm">
                    Developing application logic, server-side functionality,
                    APIs, and backend workflows.
                </p>

                <div class="mt-8 flex flex-wrap gap-2">
                    @foreach (['PHP', 'Python', 'Laravel', 'Django', 'Django REST Framework', 'Flask', 'REST APIs'] as $skill)
                        <span class="border border-border px-4 py-2 text-xs font-medium">{{ $skill }}</span>
                    @endforeach
                </div>
            </div>

            {{-- Frontend --}}
            <div class="interactive-card p-7 md:p-9">
                <div class="flex items-start justify-between">
                    <div>
                        <span class="text-xs font-semibold tracking-[0.2em] text-muted">02</span>
                        <h3 class="mt-5 text-2xl font-bold tracking-tight">Frontend Development</h3>
                    </div>
                    <span class="text-3xl font-light text-accent">✳</span>
                </div>

                <p class="muted-copy mt-4 text-sm">
                    Building responsive web interfaces and interactive
                    user experiences using modern frontend technologies.
                </p>

                <div class="mt-8 flex flex-wrap gap-2">
                    @foreach (['HTML', 'CSS', 'JavaScript', 'React', 'TypeScript', 'Tailwind CSS', 'Bootstrap', 'Vite'] as $skill)
                        <span class="border border-border px-4 py-2 text-xs font-medium">{{ $skill }}</span>
                    @endforeach
                </div>
            </div>

            {{-- Database --}}
            <div class="interactive-card p-7 md:p-9">
                <div class="flex items-start justify-between">
                    <div>
                        <span class="text-xs font-semibold tracking-[0.2em] text-muted">03</span>
                        <h3 class="mt-5 text-2xl font-bold tracking-tight">Database Management</h3>
                    </div>
                    <span class="text-3xl font-light text-accent">◫</span>
                </div>

                <p class="muted-copy mt-4 text-sm">
                    Designing relational databases, managing application data,
                    and working with database-driven systems.
                </p>

                <div class="mt-8 flex flex-wrap gap-2">
                    @foreach (['PostgreSQL', 'MySQL', 'SQLite', 'Database Design', 'PDO'] as $skill)
                        <span class="border border-border px-4 py-2 text-xs font-medium">{{ $skill }}</span>
                    @endforeach
                </div>
            </div>

            {{-- Business Intelligence --}}
            <div class="interactive-card p-7 md:p-9">
                <div class="flex items-start justify-between">
                    <div>
                        <span class="text-xs font-semibold tracking-[0.2em] text-muted">04</span>
                        <h3 class="mt-5 text-2xl font-bold tracking-tight">Business Intelligence & Analytics</h3>
                    </div>
                    <span class="text-3xl font-light text-accent">◒</span>
                </div>

                <p class="muted-copy mt-4 text-sm">
                    Working with structured data, analytical measures,
                    performance indicators, and interactive dashboards.
                </p>

                <div class="mt-8 flex flex-wrap gap-2">
                    @foreach (['Power BI', 'DAX', 'Data Modeling', 'KPI Development', 'Data Visualization'] as $skill)
                        <span class="border border-border px-4 py-2 text-xs font-medium">{{ $skill }}</span>
                    @endforeach
                </div>
            </div>

            {{-- Development Tools --}}
            <div class="interactive-card p-7 md:p-9 lg:col-span-2">
                <div class="flex flex-col gap-6 md:flex-row md:items-start md:justify-between">
                    <div class="max-w-sm">
                        <span class="text-xs font-semibold tracking-[0.2em] text-muted">05</span>
                        <h3 class="mt-5 text-2xl font-bold tracking-tight">Development Tools & Other Technologies</h3>
                        <p class="muted-copy mt-4 text-sm">
                            Tools and technologies used across programming,
                            version control, and software development projects.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2 md:max-w-xl">
                        @foreach (['Git', 'GitHub', 'VS Code', 'Python Tkinter', 'Pygame', 'Unity', 'JSON', 'Responsive Design', 'Web Accessibility'] as $skill)
                            <span class="border border-border px-4 py-2 text-xs font-medium">{{ $skill }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>

        <div class="mt-8 flex flex-col gap-4 border-t border-border pt-6 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-muted">
                Continuously learning. Constantly improving.
            </p>
            <span class="text-xs font-semibold uppercase tracking-[0.2em] text-accent">
                Technology Stack · 2026
            </span>
        </div>

    </div>
</section>

{{-- =========================================
     FEATURED PROJECTS
========================================= --}}
<section id="projects" class="section-spacing relative overflow-hidden">
    <div class="page-shell">

        {{-- Section heading --}}
        <div class="flex flex-col gap-8 md:flex-row md:items-end md:justify-between">
            <div>
                <span class="section-kicker">04 / Selected Projects</span>
                <h2 class="section-title mt-6">
                    Things I've<br>
                    <span>worked on.</span>
                </h2>
            </div>

            <p class="muted-copy max-w-sm text-sm">
                A selection of academic and personal projects that reflect
                my journey in software development, system design, and problem solving.
            </p>
        </div>

        {{-- Featured project --}}
        <div class="mt-16 overflow-hidden border border-border bg-surface">

            <div class="grid grid-cols-1 lg:grid-cols-2">

                {{-- Project visual --}}
                <div class="relative flex min-h-[360px] flex-col justify-between overflow-hidden bg-[#171717] p-8 text-white md:p-12">

                    <div class="absolute -right-20 -top-20 h-80 w-80 rounded-full border border-white/10"></div>
                    <div class="absolute -right-8 -top-8 h-56 w-56 rounded-full border border-white/10"></div>
                    <div class="absolute bottom-10 left-10 h-40 w-40 rounded-full border border-white/10"></div>

                    <div class="relative z-10 flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-[0.25em] text-white/60">
                            Featured Project / 01
                        </span>
                        <span class="border border-white/20 px-3 py-1 text-[10px] uppercase tracking-widest">
                            Individual
                        </span>
                    </div>

                    <div class="relative z-10 py-16">
                        <div class="mb-5 text-xs uppercase tracking-[0.3em] text-white/50">
                            Energy · Operations · Analytics
                        </div>
                        <h3 class="text-5xl font-bold leading-[0.9] tracking-[-0.07em] md:text-7xl">
                            SOLAR<br>
                            <span class="text-white/40">ENERGY</span><br>
                            ANALYTICS.
                        </h3>
                    </div>

                    <div class="relative z-10 flex items-end justify-between">
                        <span class="text-xs tracking-widest text-white/50">
                            REACT / DJANGO / POWER BI
                        </span>
                        <span class="text-4xl font-light">01</span>
                    </div>
                </div>

                {{-- Project information --}}
                <div class="flex flex-col justify-between p-8 md:p-12">

                    <div>
                        <span class="text-xs font-semibold uppercase tracking-[0.2em] text-muted">
                            Full-Stack Development · Business Intelligence
                        </span>

                        <h3 class="mt-6 text-3xl font-bold tracking-tight md:text-4xl">
                            Solar Energy Operations and Performance Analytics System
                        </h3>

                        <p class="muted-copy mt-6 text-sm">
                            An integrated web-based system designed to manage solar
                            energy operations and monitor project performance.
                            It combines operational records with business intelligence
                            reporting for energy production, maintenance, equipment,
                            customers, projects, and payments.
                        </p>

                        <div class="mt-8">
                            <p class="text-xs font-bold uppercase tracking-[0.2em]">
                                Technologies
                            </p>
                            <div class="mt-4 flex flex-wrap gap-2">
                                @foreach (['React', 'TypeScript', 'Django', 'Django REST Framework', 'PostgreSQL', 'Power BI', 'DAX'] as $tech)
                                    <span class="border border-border px-3 py-2 text-xs">{{ $tech }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 flex items-center justify-between border-t border-border pt-6">
                        <span class="text-xs text-muted">Academic / Individual Project</span>
                        <a href="https://github.com/jonash18" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-3 text-sm font-bold transition-opacity hover:opacity-60">
                            GitHub Profile <span class="text-xl">↗</span>
                        </a>
                    </div>

                </div>
            </div>
        </div>

        {{-- Other projects --}}
        <div class="mt-20 flex items-end justify-between">
            <div>
                <span class="section-kicker">More Work</span>
                <h3 class="mt-5 text-3xl font-bold tracking-tight md:text-4xl">
                    Other projects<span class="text-accent">.</span>
                </h3>
            </div>
            <span class="hidden text-xs uppercase tracking-[0.2em] text-muted sm:block">
                02 — 08
            </span>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-5 md:grid-cols-2">

            {{-- IskolArchive --}}
            <article class="interactive-card group flex flex-col p-7 md:p-9">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold tracking-[0.2em] text-muted">02 / DOCUMENT MANAGEMENT</span>
                    <span class="text-2xl transition-transform group-hover:-translate-y-1 group-hover:translate-x-1">↗</span>
                </div>
                <div class="my-12 border-y border-border py-9">
                    <p class="text-xs uppercase tracking-[0.3em] text-muted">ARCHIVE / ORGANIZE / ACCESS</p>
                    <h3 class="mt-4 text-5xl font-bold tracking-[-0.07em]">Iskol<span class="text-accent">Archive.</span></h3>
                </div>
                <p class="muted-copy text-sm">
                    A document archiving system designed to organize, manage,
                    and retrieve institutional documents through a web-based platform.
                </p>
                <div class="mt-7 flex flex-wrap gap-2">
                    @foreach (['PHP', 'MySQL', 'Bootstrap', 'Document Management'] as $tech)
                        <span class="border border-border px-3 py-2 text-xs">{{ $tech }}</span>
                    @endforeach
                </div>
                <div class="mt-8 border-t border-border pt-5 text-xs text-muted">
                    Academic Project · Full-Stack Development
                </div>
            </article>

            {{-- VENTO Corp --}}
            <article class="interactive-card group flex flex-col p-7 md:p-9">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold tracking-[0.2em] text-muted">03 / BUSINESS SYSTEM</span>
                    <span class="text-2xl transition-transform group-hover:-translate-y-1 group-hover:translate-x-1">↗</span>
                </div>
                <div class="my-12 border-y border-border py-9">
                    <p class="text-xs uppercase tracking-[0.3em] text-muted">CORPORATE / DIGITAL / MANAGEMENT</p>
                    <h3 class="mt-4 text-5xl font-bold tracking-[-0.07em]">VENTO<span class="text-accent">.</span></h3>
                </div>
                <p class="muted-copy text-sm">
                    A corporate web-based project focused on presenting business
                    information and delivering a structured user interface.
                </p>
                <div class="mt-7 flex flex-wrap gap-2">
                    @foreach (['PHP', 'MySQL', 'JavaScript', 'CSS'] as $tech)
                        <span class="border border-border px-3 py-2 text-xs">{{ $tech }}</span>
                    @endforeach
                </div>
                <div class="mt-8 border-t border-border pt-5 text-xs text-muted">
                    Collaborative Project · Co-Front-End Developer
                </div>
            </article>

            {{-- Customer Assistance --}}
            <article class="interactive-card group flex flex-col p-7 md:p-9">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold tracking-[0.2em] text-muted">04 / CUSTOMER SERVICE</span>
                    <span class="text-2xl transition-transform group-hover:-translate-y-1 group-hover:translate-x-1">↗</span>
                </div>
                <div class="my-12 border-y border-border py-9">
                    <p class="text-xs uppercase tracking-[0.3em] text-muted">SUPPORT / REQUESTS / TRACKING</p>
                    <h3 class="mt-4 text-4xl font-bold tracking-[-0.07em]">Customer Assistance.</h3>
                </div>
                <p class="muted-copy text-sm">
                    A web-based system developed to support customer assistance
                    workflows and organize customer-related records.
                </p>
                <div class="mt-7 flex flex-wrap gap-2">
                    @foreach (['PHP', 'MySQL', 'JavaScript', 'Bootstrap'] as $tech)
                        <span class="border border-border px-3 py-2 text-xs">{{ $tech }}</span>
                    @endforeach
                </div>
                <div class="mt-8 border-t border-border pt-5 text-xs text-muted">
                    Academic Project · Full-Stack Development
                </div>
            </article>

            {{-- Student Portal --}}
            <article class="interactive-card group flex flex-col p-7 md:p-9">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold tracking-[0.2em] text-muted">05 / EDUCATION SYSTEM</span>
                    <span class="text-2xl transition-transform group-hover:-translate-y-1 group-hover:translate-x-1">↗</span>
                </div>
                <div class="my-12 border-y border-border py-9">
                    <p class="text-xs uppercase tracking-[0.3em] text-muted">STUDENTS / ENROLLMENT / DOCUMENTS</p>
                    <h3 class="mt-4 text-4xl font-bold tracking-[-0.07em]">Student Portal.</h3>
                </div>
                <p class="muted-copy text-sm">
                    A student enrollment and document portal designed to support
                    student information and document-related processes.
                </p>
                <div class="mt-7 flex flex-wrap gap-2">
                    @foreach (['PHP', 'MySQL', 'JavaScript'] as $tech)
                        <span class="border border-border px-3 py-2 text-xs">{{ $tech }}</span>
                    @endforeach
                </div>
                <div class="mt-8 border-t border-border pt-5 text-xs text-muted">
                    Academic Project · Backend Development
                </div>
            </article>

            {{-- DBTK --}}
            <article class="interactive-card group flex flex-col p-7 md:p-9">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold tracking-[0.2em] text-muted">06 / E-COMMERCE</span>
                    <span class="text-2xl transition-transform group-hover:-translate-y-1 group-hover:translate-x-1">↗</span>
                </div>
                <div class="my-12 border-y border-border py-9">
                    <p class="text-xs uppercase tracking-[0.3em] text-muted">SHOP / PRODUCTS / ONLINE STORE</p>
                    <h3 class="mt-4 text-5xl font-bold tracking-[-0.07em]">DBTK<span class="text-accent">.</span></h3>
                </div>
                <p class="muted-copy text-sm">
                    An online store project built with Python and Flask,
                    exploring backend functionality and database integration.
                </p>
                <div class="mt-7 flex flex-wrap gap-2">
                    @foreach (['Python', 'Flask', 'SQLite'] as $tech)
                        <span class="border border-border px-3 py-2 text-xs">{{ $tech }}</span>
                    @endforeach
                </div>
                <div class="mt-8 border-t border-border pt-5 text-xs text-muted">
                    Collaborative Project · Co-Backend Developer
                </div>
            </article>

            {{-- MLFQ --}}
            <article class="interactive-card group flex flex-col p-7 md:p-9">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold tracking-[0.2em] text-muted">07 / COMPUTER SCIENCE</span>
                    <span class="text-2xl transition-transform group-hover:-translate-y-1 group-hover:translate-x-1">↗</span>
                </div>
                <div class="my-12 border-y border-border py-9">
                    <p class="text-xs uppercase tracking-[0.3em] text-muted">PROCESS / SCHEDULING / SIMULATION</p>
                    <h3 class="mt-4 text-5xl font-bold tracking-[-0.07em]">MLFQ<span class="text-accent">.</span></h3>
                </div>
                <p class="muted-copy text-sm">
                    A Multi-Level Feedback Queue CPU scheduling simulator
                    developed to explore operating system scheduling concepts.
                </p>
                <div class="mt-7 flex flex-wrap gap-2">
                    @foreach (['Python', 'Tkinter', 'CPU Scheduling'] as $tech)
                        <span class="border border-border px-3 py-2 text-xs">{{ $tech }}</span>
                    @endforeach
                </div>
                <div class="mt-8 border-t border-border pt-5 text-xs text-muted">
                    Academic Project · Software Development
                </div>
            </article>

            {{-- Flappy Bat --}}
            <article class="interactive-card group flex flex-col p-7 md:p-9">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold tracking-[0.2em] text-muted">08 / GAME DEVELOPMENT</span>
                    <span class="text-2xl transition-transform group-hover:-translate-y-1 group-hover:translate-x-1">↗</span>
                </div>
                <div class="my-12 border-y border-border py-9">
                    <p class="text-xs uppercase tracking-[0.3em] text-muted">GAMEPLAY / UNITY / ANDROID</p>
                    <h3 class="mt-4 text-5xl font-bold tracking-[-0.07em]">Flappy Bat<span class="text-accent">.</span></h3>
                </div>
                <p class="muted-copy text-sm">
                    A mobile game project developed with Unity, exploring
                    game mechanics and Android deployment.
                </p>
                <div class="mt-7 flex flex-wrap gap-2">
                    @foreach (['Unity', 'Android', 'Game Development'] as $tech)
                        <span class="border border-border px-3 py-2 text-xs">{{ $tech }}</span>
                    @endforeach
                </div>
                <div class="mt-8 border-t border-border pt-5 text-xs text-muted">
                    Academic Project · Game Development
                </div>
            </article>

        </div>

        {{-- GitHub CTA --}}
        <div class="mt-16 flex flex-col items-start justify-between gap-6 border-t border-border pt-10 md:flex-row md:items-center">
            <div>
                <p class="text-2xl font-bold tracking-tight">Want to explore more?</p>
                <p class="mt-2 text-sm text-muted">Find my code and development work on GitHub.</p>
            </div>
            <a href="https://github.com/jonash18" target="_blank" rel="noopener noreferrer"
               class="button-outline">
                Explore GitHub <span class="text-lg">↗</span>
            </a>
        </div>

    </div>
</section>


{{-- =========================================
     EXPERIENCE SECTION
========================================= --}}

<section id="experience" class="relative overflow-hidden py-24 md:py-32">

    <div class="page-shell">

        {{-- Section Heading --}}
        <div class="mb-16 grid gap-8 md:grid-cols-2 md:items-end">

            <div>
                <span class="section-kicker">
                    05 / Professional Background
                </span>

                <h2 class="section-title mt-6">
                    Beyond the
                    <span class="text-[var(--accent)]">code.</span>
                </h2>
            </div>

            <div class="md:justify-self-end md:max-w-md">
                <p class="muted-copy">
                    Every experience contributes to how I approach
                    challenges, collaborate with others, and continue
                    developing as a professional.
                </p>
            </div>

        </div>

        {{-- Experience Content --}}
        <div class="grid gap-8 border-t border-[var(--border)] pt-10 md:grid-cols-[1fr_2fr]">

            {{-- Left Information --}}
            <div>

                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-[var(--muted)]">
                    Work Experience
                </span>

                <div class="mt-8">
                    <span class="text-6xl font-bold tracking-[-0.08em] text-[var(--accent)]">
                        01
                    </span>

                    <p class="mt-3 text-sm text-[var(--muted)]">
                        Professional role
                    </p>
                </div>

            </div>

            {{-- Experience Card --}}
            <article class="interactive-card p-7 md:p-10">

                <div class="flex flex-wrap items-start justify-between gap-4">

                    <div>
                        <span class="text-xs font-semibold uppercase tracking-[0.18em] text-[var(--muted)]">
                            Employment
                        </span>

                        <h3 class="mt-4 text-3xl font-bold tracking-tight md:text-4xl">
                            Service Crew
                        </h3>

                        <p class="mt-2 text-lg font-medium text-[var(--accent)]">
                            Jollibee
                        </p>
                    </div>

                    <span class="border border-[var(--border)] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-[var(--muted)]">
                        Work Experience
                    </span>

                </div>

                <div class="my-8 h-px bg-[var(--border)]"></div>

                <p class="muted-copy max-w-2xl">
                    My professional experience outside software development
                    gives me an opportunity to grow in a real-world work
                    environment while continuing to pursue my interests
                    in technology and application development.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">

                    <span class="border border-[var(--border)] px-4 py-2 text-xs text-[var(--muted)]">
                        Professional Growth
                    </span>

                    <span class="border border-[var(--border)] px-4 py-2 text-xs text-[var(--muted)]">
                        Workplace Experience
                    </span>

                    <span class="border border-[var(--border)] px-4 py-2 text-xs text-[var(--muted)]">
                        Continuous Learning
                    </span>

                </div>

            </article>

        </div>

    </div>

</section>



{{-- =========================================
     EDUCATION SECTION
========================================= --}}

<section id="education" class="relative overflow-hidden py-24 md:py-32">

    <div class="page-shell">

        {{-- Section Heading --}}
        <div class="mb-16">

            <span class="section-kicker">
                06 / Academic Background
            </span>

            <h2 class="section-title mt-6 max-w-4xl">
                Learning how
                <span class="text-[var(--accent)]">technology works.</span>
            </h2>

            <p class="muted-copy mt-6 max-w-2xl">
                My academic journey is centered on understanding
                information technology, how systems support organizations,
                and how technology can be used to solve practical problems.
            </p>

        </div>

        {{-- Education Content --}}
        <div class="grid gap-10 border-t border-[var(--border)] pt-10 md:grid-cols-[1fr_2fr]">

            {{-- Left Column --}}
            <div>
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-[var(--muted)]">
                    Education
                </span>

                <div class="mt-8">
                    <span class="text-6xl font-bold tracking-[-0.08em] text-[var(--accent)]">
                        01
                    </span>

                    <p class="mt-3 text-sm text-[var(--muted)]">
                        Academic journey
                    </p>
                </div>
            </div>

            {{-- Main Education Details --}}
            <article class="interactive-card p-7 md:p-12">

                <div class="flex flex-wrap items-start justify-between gap-6">

                    <div>
                        <span class="text-xs font-semibold uppercase tracking-[0.18em] text-[var(--muted)]">
                            Undergraduate Degree
                        </span>

                        <h3 class="mt-5 text-3xl font-bold leading-tight tracking-tight md:text-5xl">
                            Bachelor of Science in
                            <span class="text-[var(--accent)]">
                                Information Technology
                            </span>
                        </h3>
                    </div>

                    <span class="border border-[var(--border)] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-[var(--muted)]">
                        2023 — Present
                    </span>

                </div>

                <div class="my-10 h-px bg-[var(--border)]"></div>

                <div class="grid gap-8 sm:grid-cols-2">

                    <div>
                        <span class="text-xs font-semibold uppercase tracking-[0.18em] text-[var(--muted)]">
                            Institution
                        </span>

                        <h4 class="mt-3 text-xl font-semibold">
                            Polytechnic University of the Philippines
                        </h4>

                        <p class="mt-2 text-sm text-[var(--muted)]">
                            Sto. Tomas Campus
                        </p>
                    </div>

                    <div>
                        <span class="text-xs font-semibold uppercase tracking-[0.18em] text-[var(--muted)]">
                            Areas of Interest
                        </span>

                        <p class="mt-3 leading-relaxed text-[var(--muted)]">
                            Information systems, database management,
                            data organization, business intelligence,
                            and the practical application of technology.
                        </p>
                    </div>

                </div>

                <div class="mt-10 flex flex-wrap gap-3">

                    <span class="border border-[var(--border)] px-4 py-2 text-xs text-[var(--muted)]">
                        Information Systems
                    </span>

                    <span class="border border-[var(--border)] px-4 py-2 text-xs text-[var(--muted)]">
                        Database Management
                    </span>

                    <span class="border border-[var(--border)] px-4 py-2 text-xs text-[var(--muted)]">
                        Data Analytics
                    </span>

                    <span class="border border-[var(--border)] px-4 py-2 text-xs text-[var(--muted)]">
                        Technology
                    </span>

                </div>

            </article>

        </div>

    </div>

</section>

{{-- =========================================
     CERTIFICATES & ACHIEVEMENTS SECTION
========================================= --}}

<section id="certificates" class="relative overflow-hidden py-24 md:py-32">

    <div class="page-shell">

        {{-- Section Heading --}}
        <div class="mb-16 grid gap-8 md:grid-cols-2 md:items-end">

            <div>
                <span class="section-kicker">
                    07 / Learning & Recognition
                </span>

                <h2 class="section-title mt-6">
                    Proof of
                    <span class="text-[var(--accent)]">progress.</span>
                </h2>
            </div>

            <div class="md:justify-self-end md:max-w-md">
                <p class="muted-copy">
                    A collection of learning experiences, completed
                    training, and achievements that reflect my
                    commitment to continuous growth.
                </p>
            </div>

        </div>

        {{-- Certificate Gallery Introduction --}}
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4 border-t border-[var(--border)] pt-8">

            <div>
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-[var(--muted)]">
                    Certificate Gallery
                </span>

                <p class="mt-2 text-sm text-[var(--muted)]">
                    Selected credentials and learning milestones
                </p>
            </div>

            <span class="border border-[var(--border)] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-[var(--muted)]">
                Learning Archive
            </span>

        </div>

        {{-- Empty Gallery State --}}
        <div class="interactive-card relative overflow-hidden p-8 md:p-14">

            <div class="grid gap-10 md:grid-cols-[1fr_1.2fr] md:items-center">

                {{-- Visual Placeholder --}}
                <div class="relative flex min-h-[260px] items-center justify-center overflow-hidden bg-[var(--surface-muted)] p-8">

                    <div class="absolute inset-0 grid-background opacity-70"></div>

                    <div class="relative w-full max-w-[260px] rotate-[-5deg] border border-[var(--border)] bg-[var(--surface)] p-6 shadow-2xl transition-transform duration-500 hover:rotate-0">

                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[var(--muted)]">
                                Achievement
                            </span>

                            <span class="text-xl text-[var(--accent)]">
                                ✦
                            </span>
                        </div>

                        <div class="my-8 h-px bg-[var(--border)]"></div>

                        <div class="space-y-3">
                            <div class="h-2 w-3/4 bg-[var(--border)]"></div>
                            <div class="h-2 w-full bg-[var(--border)]"></div>
                            <div class="h-2 w-2/3 bg-[var(--border)]"></div>
                        </div>

                        <div class="mt-10 flex items-end justify-between">
                            <div>
                                <div class="h-1.5 w-20 bg-[var(--border)]"></div>
                                <div class="mt-2 text-[9px] uppercase tracking-wider text-[var(--muted)]">
                                    Certificate
                                </div>
                            </div>

                            <div class="flex h-10 w-10 items-center justify-center rounded-full border border-[var(--border)] text-sm font-bold text-[var(--accent)]">
                                JV
                            </div>
                        </div>

                    </div>

                </div>

                {{-- Text Content --}}
                <div>

                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-[var(--accent)]">
                        Always learning
                    </span>

                    <h3 class="mt-5 text-3xl font-bold leading-tight tracking-tight md:text-4xl">
                        Every milestone
                        starts with
                        <span class="text-[var(--accent)]">curiosity.</span>
                    </h3>

                    <p class="muted-copy mt-5">
                        This space is dedicated to showcasing certificates,
                        completed courses, workshops, seminars, and other
                        achievements throughout my academic and professional
                        journey.
                    </p>

                    <p class="mt-5 text-sm leading-relaxed text-[var(--muted)]">
                        Actual certificate images and details will be added
                        here as they become available.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>



<section id="contact" class="relative overflow-hidden py-24 md:py-32">
    <div class="page-shell">
        <div class="grid gap-12 lg:grid-cols-2 lg:items-end">

            <div>
                <p class="section-kicker mb-5">08 / Get in touch</p>

                <h2 class="display-title max-w-3xl text-5xl font-semibold leading-[1.05] tracking-tight md:text-7xl">
                    Have an idea?
                    <span class="text-[var(--color-accent)]">Let's connect.</span>
                </h2>

                <p class="muted-copy mt-7 max-w-xl text-base leading-relaxed md:text-lg">
                    Whether it's an opportunity, a project, or simply a conversation,
                    I'd be glad to hear from you. Feel free to reach out through email
                    or connect with me on GitHub.
                </p>

                <div class="mt-9 flex flex-wrap gap-4">
                    <a
                        href="mailto:valencianash1018@gmail.com"
                        class="button-primary"
                    >
                        Email Me
                        <span aria-hidden="true">↗</span>
                    </a>

                    <a
                        href="https://github.com/jonash18"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="button-outline"
                    >
                        GitHub Profile
                        <span aria-hidden="true">↗</span>
                    </a>
                </div>
            </div>

            <div class="interactive-card rounded-2xl border border-[var(--color-border)] bg-[var(--color-surface)] p-7 md:p-9">
                <p class="section-kicker mb-7">Contact information</p>

                <div class="border-b border-[var(--color-border)] pb-6">
                    <p class="mb-2 text-sm text-[var(--color-muted)]">Email address</p>
                    <a
                        href="mailto:valencianash1018@gmail.com"
                        class="break-all text-lg font-medium transition-colors hover:text-[var(--color-accent)] md:text-xl"
                    >
                        valencianash1018@gmail.com
                    </a>
                </div>

                <div class="border-b border-[var(--color-border)] py-6">
                    <p class="mb-2 text-sm text-[var(--color-muted)]">GitHub</p>
                    <a
                        href="https://github.com/jonash18"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="text-lg font-medium transition-colors hover:text-[var(--color-accent)]"
                    >
                        github.com/jonash18 ↗
                    </a>
                </div>

                <div class="pt-6">
                    <p class="mb-2 text-sm text-[var(--color-muted)]">Location</p>
                    <p class="text-lg font-medium">Philippines</p>
                </div>
            </div>

        </div>

        <div class="mt-20 border-t border-[var(--color-border)] pt-7">
            <p class="section-kicker">Let's build something useful</p>
            <p class="mt-3 text-sm text-[var(--color-muted)]">
                Open to opportunities, collaborations, and meaningful conversations.
            </p>
        </div>
    </div>
</section>




{{-- =========================================
     SCROLL REVEAL SCRIPT
========================================= --}}

<script>
document.addEventListener('DOMContentLoaded', () => {

    const revealSelectors = [
        '#about .section-kicker',
        '#about .section-title',
        '#about .interactive-card',

        '#skills .section-kicker',
        '#skills .section-title',
        '#skills .interactive-card',

        '#projects .section-kicker',
        '#projects .section-title',
        '#projects > .page-shell > div',
        '#projects article',

        '#experience .section-kicker',
        '#experience .section-title',
        '#experience .page-shell > div',
        '#experience article',

        '#education .section-kicker',
'#education .section-title',
'#education .page-shell > div',
'#education article',

'#certificates .section-kicker',
'#certificates .section-title',
'#certificates .page-shell > div',
'#certificates .interactive-card',

'#contact .section-kicker',
'#contact h2',
'#contact .page-shell > div'

    ];

    const revealElements = document.querySelectorAll(
        revealSelectors.join(', ')
    );

    // Respect reduced-motion preferences.
    const prefersReducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        revealElements.forEach(element => {
            element.classList.add('is-visible');
        });

        return;
    }

    // Add reveal classes and stagger delays.
    revealElements.forEach(element => {

        element.classList.add('reveal-on-scroll');

        const siblings = Array.from(
            element.parentElement.children
        );

        const siblingIndex = siblings.indexOf(element);

        if (siblingIndex >= 1 && siblingIndex <= 4) {
            element.classList.add(
                `reveal-delay-${siblingIndex}`
            );
        }

    });

    // Observe elements entering the viewport.
    const observer = new IntersectionObserver((entries, observer) => {

        entries.forEach(entry => {

            if (entry.isIntersecting) {

                entry.target.classList.add('is-visible');

                observer.unobserve(entry.target);

            }

        });

    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -40px 0px'
    });

    revealElements.forEach(element => {
        observer.observe(element);
    });

});
</script>
@endsection