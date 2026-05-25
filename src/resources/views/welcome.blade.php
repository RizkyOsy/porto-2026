<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $siteSetting?->page_title }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Comfortaa:wght@500;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('front/assets/tooplate-mochi-space.css') }}">
</head>

<body>
    @php
        $setting = $siteSetting ?? null;
        $portfolioSkills = collect($skills ?? []);
        $portfolioProjects = collect($projects ?? []);
        $portfolioContacts = collect($contacts ?? []);
        $portfolioProgresses = collect($projectProgresses ?? []);
        $footerServices = collect($services ?? []);
    @endphp

    <div class="floating-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
        <div class="shape shape-4"></div>
    </div>

    <nav id="navbar">
        <div class="nav-container">
            <a href="#" class="logo">
                @if (filled($setting?->logo_icon))
                    <span class="logo-icon">{{ $setting->logo_icon }}</span>
                @endif

                {{ $setting?->owner_name }}
            </a>

            <ul class="nav-links">
                <li><a href="#about">About</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#project-progress">Progress</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>

            @if (filled($setting?->hire_button_text) && filled($setting?->hire_button_url))
                <a
                    href="{{ $setting->hire_button_url }}"
                    class="nav-cta"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    {{ $setting->hire_button_text }}
                </a>
            @endif
        </div>
    </nav>

    <section class="hero" id="about">
        <div class="hero-content">

            <div class="hero-text">
                @if (filled($setting?->hero_badge))
                    <div class="hero-badge">
                        {{ $setting->hero_badge }}
                    </div>
                @endif

                <h1>
                    {{ $setting?->hero_title_prefix }}

                    @if (filled($setting?->hero_highlight))
                        <span>{{ $setting->hero_highlight }}</span>
                    @endif
                </h1>

                @if (filled($setting?->hero_description))
                    <p>
                        {{ $setting->hero_description }}
                    </p>
                @endif

                <div class="hero-buttons">
                    @if (filled($setting?->primary_button_text) && filled($setting?->primary_button_url))
                        <a href="{{ $setting->primary_button_url }}" class="btn btn-primary">
                            {{ $setting->primary_button_text }}
                        </a>
                    @endif

                    @if (filled($setting?->secondary_button_text) && filled($setting?->secondary_button_url))
                        <a href="{{ $setting->secondary_button_url }}" class="btn btn-secondary">
                            {{ $setting->secondary_button_text }}
                        </a>
                    @endif
                </div>
            </div>

            <div class="hero-visual">
                <div class="code-mockup">
                    <div class="code-header">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>

                    <div class="code-body">
<pre><code>@if (filled($setting?->terminal_command))
{{ $setting->terminal_command }}
@endif

@if (filled($setting?->code_name))
Name    : {{ $setting->code_name }}
@endif
@if (filled($setting?->code_role))
Role    : {{ $setting->code_role }}
@endif
@if (filled($setting?->code_stack))
Stack   : {{ $setting->code_stack }}
@endif
@if (filled($setting?->code_focus))
Focus   : {{ $setting->code_focus }}
@endif
@if (filled($setting?->code_status))

Status  : {{ $setting->code_status }}
@endif</code></pre>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section class="features" id="skills">
        <div class="section-header">
            @if (filled($setting?->skills_badge))
                <div class="section-badge">
                    {{ $setting->skills_badge }}
                </div>
            @endif

            @if (filled($setting?->skills_title))
                <h2>{{ $setting->skills_title }}</h2>
            @endif

            @if (filled($setting?->skills_subtitle))
                <p>{{ $setting->skills_subtitle }}</p>
            @endif
        </div>

        <div class="features-grid">
            @forelse ($portfolioSkills as $skill)
                <div class="feature-card">
                    <div class="feature-content">
                        <h3>
                            @if (filled($skill->icon))
                                {{ $skill->icon }}
                            @endif

                            {{ $skill->title }}
                        </h3>

                        @if ($skill->description)
                            <p>{{ $skill->description }}</p>
                        @endif

                        @if ($skill->level)
                            <div class="feature-tag">
                                {{ $skill->level }}
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="feature-card">
                    <div class="feature-content">
                        @if (filled($setting?->empty_skill_title))
                            <h3>{{ $setting->empty_skill_title }}</h3>
                        @endif

                        @if (filled($setting?->empty_skill_description))
                            <p>{{ $setting->empty_skill_description }}</p>
                        @endif
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    <section class="projects" id="projects">
        <div class="projects-container">

            <div class="projects-title">
                @if (filled($setting?->projects_title))
                    <h2>{{ $setting->projects_title }}</h2>
                @endif

                @if (filled($setting?->projects_subtitle))
                    <p>{{ $setting->projects_subtitle }}</p>
                @endif
            </div>

            <div class="projects-grid">
                @forelse ($portfolioProjects as $project)
                    @php
                        $techStacks = is_array($project->tech_stack)
                            ? $project->tech_stack
                            : (! empty($project->tech_stack) ? explode(',', $project->tech_stack) : []);
                    @endphp

                    <div class="project-card">
                        <div class="project-number">
                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </div>

                        <div class="project-content">
                            <h3>{{ $project->title }}</h3>

                            @if ($project->description)
                                <p>{{ $project->description }}</p>
                            @endif

                            @if (! empty($techStacks))
                                <div class="project-tags">
                                    @foreach ($techStacks as $tech)
                                        <span>{{ trim($tech) }}</span>
                                    @endforeach
                                </div>
                            @endif

                            @if ($project->preview_url || $project->github_url)
                                <div class="project-buttons">
                                    @if ($project->preview_url)
                                        <a
                                            href="{{ $project->preview_url }}"
                                            class="project-btn primary"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                        >
                                            Preview
                                        </a>
                                    @endif

                                    @if ($project->github_url)
                                        <a
                                            href="{{ $project->github_url }}"
                                            class="project-btn secondary"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                        >
                                            GitHub
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="project-card">
                        <div class="project-number">00</div>

                        <div class="project-content">
                            @if (filled($setting?->empty_project_title))
                                <h3>{{ $setting->empty_project_title }}</h3>
                            @endif

                            @if (filled($setting?->empty_project_description))
                                <p>{{ $setting->empty_project_description }}</p>
                            @endif
                        </div>
                    </div>
                @endforelse
            </div>

        </div>
    </section>

    <section class="features" id="project-progress">
        <div class="section-header">
            @if (filled($setting?->progress_badge))
                <div class="section-badge">
                    {{ $setting->progress_badge }}
                </div>
            @endif

            @if (filled($setting?->progress_title))
                <h2>{{ $setting->progress_title }}</h2>
            @endif

            @if (filled($setting?->progress_subtitle))
                <p>{{ $setting->progress_subtitle }}</p>
            @endif
        </div>

        <div class="features-grid">
            @forelse ($portfolioProgresses as $projectProgress)
                <div class="feature-card">
                    <div class="feature-content">
                        <h3>
                            @if (filled($projectProgress->icon))
                                {{ $projectProgress->icon }}
                            @endif

                            {{ $projectProgress->title }}
                        </h3>

                        @if ($projectProgress->description)
                            <p>{{ $projectProgress->description }}</p>
                        @endif

                        <div style="margin-top: 20px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                <span>
                                    {{ ucfirst(str_replace('_', ' ', $projectProgress->status)) }}
                                </span>

                                <strong>
                                    {{ $projectProgress->progress }}%
                                </strong>
                            </div>

                            <div style="width: 100%; height: 10px; border-radius: 999px; background: rgba(255, 255, 255, 0.14); overflow: hidden;">
                                <div style="width: {{ $projectProgress->progress }}%; height: 100%; border-radius: 999px; background: linear-gradient(90deg, #3b82f6, #38bdf8);"></div>
                            </div>
                        </div>

                        <div class="feature-tag">
                            {{ ucfirst(str_replace('_', ' ', $projectProgress->status)) }}
                        </div>
                    </div>
                </div>
            @empty
                <div class="feature-card">
                    <div class="feature-content">
                        @if (filled($setting?->empty_progress_title))
                            <h3>{{ $setting->empty_progress_title }}</h3>
                        @endif

                        @if (filled($setting?->empty_progress_description))
                            <p>{{ $setting->empty_progress_description }}</p>
                        @endif
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    <section class="contact" id="contact">
        <div class="contact-container">

            <div class="contact-title">
                @if (filled($setting?->contact_title))
                    <h2>{{ $setting->contact_title }}</h2>
                @endif

                @if (filled($setting?->contact_subtitle))
                    <p>{{ $setting->contact_subtitle }}</p>
                @endif
            </div>

            <div class="contact-box">
                @forelse ($portfolioContacts as $contact)
                    <a
                        href="{{ $contact->url ?: '#' }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="contact-item"
                    >
                        @if (filled($contact->icon))
                            <div class="contact-icon">
                                {{ $contact->icon }}
                            </div>
                        @endif

                        <div class="contact-text">
                            <h4>{{ $contact->name }}</h4>
                        </div>
                    </a>
                @empty
                    <div class="contact-item">
                        <div class="contact-text">
                            @if (filled($setting?->empty_contact_title))
                                <h4>{{ $setting->empty_contact_title }}</h4>
                            @endif

                            @if (filled($setting?->empty_contact_description))
                                <p>{{ $setting->empty_contact_description }}</p>
                            @endif
                        </div>
                    </div>
                @endforelse
            </div>

        </div>
    </section>

    <footer>
        <div class="footer-wrapper">

            <div class="footer-content">
                <div class="footer-brand">
                    <a href="#" class="logo">
                        <div class="logo-blob"></div>
                        {{ $setting?->footer_brand }}
                    </a>

                    <p>
                        {{ $setting?->footer_description }}
                    </p>
                </div>

                <div class="footer-column">
                    <h4>Projects</h4>

                    <ul>
                        @forelse ($portfolioProjects as $project)
                            <li><a href="#projects">{{ $project->title }}</a></li>
                        @empty
                            <li><a href="#projects">{{ $setting?->empty_project_title }}</a></li>
                        @endforelse
                    </ul>
                </div>

                <div class="footer-column">
                    <h4>Services</h4>

                    <ul>
                        @forelse ($footerServices as $service)
                            <li>
                                <a href="{{ $service->url ?: '#' }}">
                                    {{ $service->title }}
                                </a>
                            </li>
                        @empty
                            <li><a href="#">{{ $setting?->empty_service_title }}</a></li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>
                    {{ $setting?->copyright_text }}
                </p>
            </div>

        </div>
    </footer>

    <script src="{{ asset('front/assets/js/tooplate-mochi-script.js') }}"></script>
</body>
</html>