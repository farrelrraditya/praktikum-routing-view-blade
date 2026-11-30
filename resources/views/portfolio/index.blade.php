<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Portfolio</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-6">

            <form action="{{ route('portfolio.index') }}" method="GET"
                  class="bg-white p-4 rounded-lg shadow grid grid-cols-1 md:grid-cols-4 gap-3">
                <div>
                    <x-input-label for="search" value="Cari Project" />
                    <x-text-input id="search" name="search" type="text" class="mt-1 block w-full"
                        placeholder="Judul atau deskripsi..." :value="request('search')" />
                </div>

                <div>
                    <x-input-label for="category" value="Kategori" />
                    <select name="category" id="category"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-input-label for="technology" value="Technology" />
                    <select name="technology" id="technology"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Semua Technology</option>
                        @foreach ($technologies as $technology)
                            <option value="{{ $technology->id }}" {{ request('technology') == $technology->id ? 'selected' : '' }}>
                                {{ $technology->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-input-label for="sort" value="Urutkan" />
                    <select name="sort" id="sort"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Terlama</option>
                        <option value="title_asc" {{ $sort === 'title_asc' ? 'selected' : '' }}>Judul A-Z</option>
                        <option value="title_desc" {{ $sort === 'title_desc' ? 'selected' : '' }}>Judul Z-A</option>
                        <option value="project_date_desc" {{ $sort === 'project_date_desc' ? 'selected' : '' }}>Tanggal Project Terbaru</option>
                        <option value="project_date_asc" {{ $sort === 'project_date_asc' ? 'selected' : '' }}>Tanggal Project Terlama</option>
                    </select>
                </div>

                <div class="md:col-span-4 flex items-center gap-3">
                    <x-primary-button>Terapkan</x-primary-button>
                    <a href="{{ route('portfolio.index') }}" class="text-sm text-gray-600 hover:underline">Reset</a>
                </div>
            </form>

            <p class="mt-4 text-sm text-gray-600">{{ $projects->total() }} hasil ditemukan.</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">
                @forelse ($projects as $project)
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        @if ($project->thumbnail)
                            <img src="{{ asset('storage/' . $project->thumbnail) }}"
                                 alt="{{ $project->title }}" class="w-full h-48 object-cover">
                        @endif
                        <div class="p-5">
                            <h3 class="font-bold text-lg text-gray-900">{{ $project->title }}</h3>
                            <p class="text-sm text-gray-500">
                                {{ $project->category?->name ?? 'Tanpa kategori' }}
                                &middot; {{ $project->project_date?->format('d-m-Y') ?? 'Belum ditentukan' }}
                            </p>
                            <p class="mt-2 text-sm text-gray-700">
                                {{ \Illuminate\Support\Str::limit($project->description, 100) }}
                            </p>
                            <div class="mt-3 flex flex-wrap gap-1">
                                @foreach ($project->technologies as $technology)
                                    <span class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded">{{ $technology->name }}</span>
                                @endforeach
                            </div>
                            <a href="{{ route('portfolio.projects.show', $project) }}"
                               class="inline-block mt-4 text-sm text-indigo-600 hover:underline">Lihat Detail</a>
                        </div>
                    </div>
                @empty
                    <p class="md:col-span-3 text-center text-gray-500 py-10">Project tidak ditemukan.</p>
                @endforelse
            </div>

            <div class="mt-6">{{ $projects->links() }}</div>
        </div>
    </div>
</x-app-layout>