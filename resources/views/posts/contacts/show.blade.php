<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Detail Pesan</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto px-6">
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-sm text-gray-500">{{ $contact->created_at->format('d-m-Y H:i') }}</p>
                <h1 class="text-xl font-bold mt-1">{{ $contact->subject ?? '(Tanpa subjek)' }}</h1>
                <p class="mt-2 text-sm">Dari: <strong>{{ $contact->name }}</strong> &lt;{{ $contact->email }}&gt;</p>
                <p class="mt-4 whitespace-pre-line">{{ $contact->message }}</p>
                <a href="{{ route('post.contacts.index') }}" class="inline-block mt-6 text-sm text-indigo-600 hover:underline">&larr; Kembali</a>
            </div>
        </div>
    </div>
</x-app-layout>