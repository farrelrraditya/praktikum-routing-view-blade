<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Pesan Masuk</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Subjek</th>
                            <th class="px-4 py-3">Waktu</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($contacts as $contact)
                            <tr class="border-t">
                                <td class="px-4 py-3">{{ $contact->name }}</td>
                                <td class="px-4 py-3">{{ $contact->email }}</td>
                                <td class="px-4 py-3">{{ $contact->subject ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $contact->created_at->format('d-m-Y H:i') }}</td>
                                <td class="px-4 py-3">
                                    @if ($contact->is_read)
                                        <span class="px-2 py-1 rounded text-xs bg-green-100 text-green-700">Sudah dibaca</span>
                                    @else
                                        <span class="px-2 py-1 rounded text-xs bg-yellow-100 text-yellow-700">Belum dibaca</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('post.contacts.show', $contact) }}" class="text-indigo-600 hover:underline">Buka</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada pesan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $contacts->links() }}</div>
        </div>
    </div>
</x-app-layout>