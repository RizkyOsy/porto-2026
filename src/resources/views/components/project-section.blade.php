<section id="projects" class="py-24">
    <div class="mx-auto max-w-6xl px-6">
        <div class="mb-16 text-center">
            <h2 class="text-4xl font-bold text-white">
                My Projects
            </h2>

            <p class="mt-4 text-slate-400">
                Beberapa project yang pernah saya buat.
            </p>
        </div>

        <div class="space-y-6">
            @forelse ($projects as $index => $project)
                <div class="relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-900/60 p-8">
                    <span class="absolute right-8 top-8 text-6xl font-bold text-slate-800/70">
                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                    </span>

                    @if ($project->image)
                        <div class="mb-6 overflow-hidden rounded-xl border border-slate-800">
                            <img
                                src="{{ asset('storage/' . $project->image) }}"
                                alt="{{ $project->title }}"
                                class="h-64 w-full object-cover"
                            >
                        </div>
                    @endif

                    <div class="relative z-10">
                        <h3 class="max-w-3xl text-2xl font-bold text-white">
                            {{ $project->title }}
                        </h3>

                        @if ($project->description)
                            <p class="mt-5 max-w-3xl text-slate-400">
                                {{ $project->description }}
                            </p>
                        @endif

                        @if (! empty($project->tech_stack))
                            <div class="mt-6 flex flex-wrap gap-3">
                                @foreach ($project->tech_stack as $tech)
                                    <span class="rounded-full border border-slate-700 bg-slate-800/60 px-4 py-2 text-sm text-slate-300">
                                        {{ $tech }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        <div class="mt-8 flex flex-wrap gap-4">
                            @if ($project->preview_url)
                                <a
                                    href="{{ $project->preview_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="rounded-xl bg-blue-500 px-5 py-3 font-semibold text-white transition hover:bg-blue-600"
                                >
                                    Preview
                                </a>
                            @endif

                            @if ($project->github_url)
                                <a
                                    href="{{ $project->github_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="rounded-xl border border-slate-700 px-5 py-3 font-semibold text-white transition hover:border-blue-500 hover:text-blue-400"
                                >
                                    GitHub
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-8 text-center">
                    <p class="text-slate-400">
                        Belum ada project yang ditampilkan.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</section>