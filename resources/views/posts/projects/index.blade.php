<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">Kelola Project</h2>
            <a href="{{ route('post.projects.create') }}"
               class="px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase rounded-md hover:bg-gray-700">
                Tambah Project
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-6">

            @if (session('success'))
                <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
            @endif

            <form action="{{ route('post.projects.index') }}" method="GET"
                  class="bg-white p-4 rounded-lg shadow flex flex-wrap items-end gap-3">
                <div class="flex-1 min-w-[200px]">
                    <x-input-label for="search" value="Cari Project" />
                    <x-text-input id="search" name="search" type="text" class="mt-1 block w-full"
                        placeholder="Judul atau deskripsi..." :value="request('search')" />
                </div>
                <div>
                    <x-input-label for="status" value="Status" />
                    <select name="status" id="status"
                        class="mt-1 block border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Semua Status</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                </div>
                <x-primary-button>Terapkan</x-primary-button>
                <a href="{{ route('post.projects.index') }}" class="text-sm text-gray-600 hover:underline pb-2">Reset</a>
            </form>

            <p class="mt-4 text-sm text-gray-600">{{ $projects->total() }} project ditemukan.</p>

            <div class="bg-white rounded-lg shadow mt-4 overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Thumbnail</th>
                            <th class="px-4 py-3">Judul</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($projects as $project)
                            <tr class="border-t">
                                <td class="px-4 py-3">
                                    @if ($project->thumbnail)
                                        <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}"
                                             class="h-12 w-16 object-cover rounded">
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-semibold">{{ $project->title }}</td>
                                <td class="px-4 py-3">{{ $project->category?->name ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded text-xs {{ $project->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                        {{ ucfirst($project->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('post.projects.show', $project) }}" class="text-indigo-600 hover:underline">Detail</a>
                                        <a href="{{ route('post.projects.edit', $project) }}" class="text-blue-600 hover:underline">Edit</a>
                                        <form action="{{ route('post.projects.destroy', $project) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus project ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Project tidak ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $projects->links() }}</div>
        </div>
    </div>
</x-app-layout>