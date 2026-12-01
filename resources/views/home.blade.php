<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Home</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-6 space-y-10">

            <section>
                <h3 class="text-lg font-bold text-gray-900">Project Unggulan</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">
                    @forelse ($featured as $project)
                        <div class="bg-white rounded-lg shadow overflow-hidden">
                            @if ($project->thumbnail)
                                <img src="{{ asset('storage/' . $project->thumbnail) }}"
                                     alt="{{ $project->title }}"
                                     class="w-full h-48 object-cover">
                            @endif

                            <div class="p-5">
                                <h4 class="font-bold text-lg text-gray-900">{{ $project->title }}</h4>
                                <p class="text-sm text-gray-500">
                                    {{ $project->category?->name ?? 'Tanpa kategori' }}
                                </p>
                                <a href="{{ route('portfolio.projects.show', $project) }}"
                                   class="inline-block mt-4 text-sm text-indigo-600 hover:underline">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="md:col-span-3 text-center text-gray-500 py-10">
                            Belum ada project unggulan.
                        </p>
                    @endforelse
                </div>
            </section>

            <section>
                <h3 class="text-lg font-bold text-gray-900">Skill</h3>

                <div class="flex flex-wrap gap-2 mt-4">
                    @forelse ($skills as $skill)
                        <span class="text-sm bg-white text-gray-700 px-3 py-1 rounded shadow">
                            {{ $skill->name }}
                        </span>
                    @empty
                        <p class="text-gray-500">Belum ada skill.</p>
                    @endforelse
                </div>
            </section>

        </div>
    </div>
</x-app-layout>