<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rizky Portfolio - Fullstack Web Developer</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Comfortaa:wght@500;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('front/assets/tooplate-mochi-space.css') }}">
</head>

<body>
    @php
        $portfolioProjects = collect($projects ?? []);
        $portfolioContacts = collect($contacts ?? []);
        $portfolioProgresses = collect($projectProgresses ?? []);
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
                <span class="logo-icon">&lt;/&gt;</span>
                Muhamad Rizky Khairussalam
            </a>

            <ul class="nav-links">
                <li><a href="#about">About</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#project-progress">Progress</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>

            <a href="https://wa.me/6289509452079" class="nav-cta" target="_blank" rel="noopener noreferrer">
                Hire Me
            </a>

            <div class="mobile-menu-btn" id="mobileMenuBtn">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <div class="mobile-menu-overlay" id="mobileOverlay"></div>

    <div class="mobile-menu" id="mobileMenu">
        <ul class="mobile-menu-links">
            <li><a href="#about">About</a></li>
            <li><a href="#skills">Skills</a></li>
            <li><a href="#projects">Projects</a></li>
            <li><a href="#project-progress">Progress</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </div>

    <section class="hero" id="about">
        <div class="hero-content">
            <div class="hero-text">
                <div class="hero-badge">💻 Fullstack Web Developer</div>

                <h1>Hi, I'm <span>Rizky</span></h1>

                <p>
                    Saya adalah Fullstack Web Developer yang fokus membangun
                    website modern, responsive, dan user friendly menggunakan
                    Laravel, MySQL, dan JavaScript.
                </p>

                <div class="hero-buttons">
                    <a href="#projects" class="btn btn-primary">View Projects</a>
                    <a href="#contact" class="btn btn-secondary">Contact Me</a>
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
<pre><code>$ developer --info

Name    : Muhamad Rizky
Role    : Fullstack Developer
Stack   : Laravel | MySQL | JavaScript
Focus   : Modern Web Development

Status  : Available for Hire 🚀
</code></pre>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="features" id="skills">
        <div class="section-header">
            <div class="section-badge">🚀 Tech Stack</div>
            <h2>Skills & Technologies</h2>
            <p>Teknologi yang saya gunakan untuk membangun aplikasi web modern.</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-content">
                    <h3>💻 Laravel Development</h3>
                    <p>Membangun aplikasi web modern menggunakan Laravel, CRUD, authentication, dan REST API.</p>
                    <div class="feature-tag">Advanced</div>
                </div>
            </div>

            <div class="feature-card">
                <div class="feature-content">
                    <h3>🎨 Frontend UI</h3>
                    <p>HTML, CSS, JavaScript untuk desain website modern, clean, dan responsive.</p>
                    <div class="feature-tag">Creative</div>
                </div>
            </div>
        </div>
    </section>

    <section class="projects" id="projects">
        <div class="projects-container">
            <div class="projects-title">
                <h2>My Projects</h2>
                <p>Beberapa project yang pernah saya buat.</p>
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
                                        <a href="{{ $project->preview_url }}" class="project-btn primary" target="_blank" rel="noopener noreferrer">
                                            Preview
                                        </a>
                                    @endif

                                    @if ($project->github_url)
                                        <a href="{{ $project->github_url }}" class="project-btn secondary" target="_blank" rel="noopener noreferrer">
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
                            <h3>Belum ada project</h3>
                            <p>Project belum tersedia. Silakan tambah data project melalui halaman admin.</p>

                            <div class="project-tags">
                                <span>Laravel</span>
                                <span>Filament</span>
                                <span>Portfolio</span>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="features" id="project-progress">
        <div class="section-header">
            <div class="section-badge">📊 Project Progress</div>
            <h2>Current Progress</h2>
            <p>Progress project yang sedang atau pernah saya kerjakan.</p>
        </div>

        <div class="features-grid">
            @forelse ($portfolioProgresses as $projectProgress)
                <div class="feature-card">
                    <div class="feature-content">
                        <h3>
                            {{ $projectProgress->icon ?: '🚀' }}
                            {{ $projectProgress->title }}
                        </h3>

                        @if ($projectProgress->description)
                            <p>{{ $projectProgress->description }}</p>
                        @endif

                        <div style="margin-top: 20px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                <span>{{ ucfirst(str_replace('_', ' ', $projectProgress->status)) }}</span>
                                <strong>{{ $projectProgress->progress }}%</strong>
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
                        <h3>📌 Belum ada progress</h3>
                        <p>Data progress belum tersedia. Silakan tambah melalui halaman admin.</p>
                        <div class="feature-tag">Empty</div>
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    <section class="contact" id="contact">
        <div class="contact-container">
            <div class="contact-title">
                <h2>Contact Me</h2>
                <p>Hubungi saya melalui platform berikut.</p>
            </div>

            <div class="contact-box">
                @forelse ($portfolioContacts as $contact)
                    <a href="{{ $contact->url ?: '#' }}" target="_blank" rel="noopener noreferrer" class="contact-item">
                        <div class="contact-icon">
                            {{ $contact->icon ?: '🔗' }}
                        </div>

                        <div class="contact-text">
                            <h4>{{ $contact->name }}</h4>
                        </div>
                    </a>
                @empty
                    <div class="contact-item">
                        <div class="contact-icon">📌</div>

                        <div class="contact-text">
                            <h4>Belum ada contact</h4>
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
                        Rizky Portfolio
                    </a>

                    <p>
                        Fullstack Web Developer yang fokus membangun website modern dan responsive.
                    </p>
                </div>

                <div class="footer-column">
                    <h4>Navigation</h4>

                    <ul>
                        <li><a href="#about">About</a></li>
                        <li><a href="#skills">Skills</a></li>
                        <li><a href="#projects">Projects</a></li>
                        <li><a href="#project-progress">Progress</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h4>Projects</h4>

                    <ul>
                        @forelse ($portfolioProjects as $project)
                            <li><a href="#projects">{{ $project->title }}</a></li>
                        @empty
                            <li><a href="#projects">Belum ada project</a></li>
                        @endforelse
                    </ul>
                </div>

                <div class="footer-column">
                    <h4>Services</h4>

                    <ul>
                        <li><a href="#">Web Development</a></li>
                        <li><a href="#">UI/UX Design</a></li>
                        <li><a href="#">Database Design</a></li>
                        <li><a href="#">API Integration</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2026 Rizky Portfolio. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="{{ asset('front/assets/js/tooplate-mochi-script.js') }}"></script>
</body>
</html>