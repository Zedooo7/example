<x-layout>

    <x-slot:heading>
        Job Details
    </x-slot:heading>

    <div class="max-w-3xl mx-auto bg-white p-6 rounded-xl shadow-md mt-6">

        <div class="text-sm text-gray-500 mb-2">
            {{ $job->employer->name }}
        </div>

        <h1 class="text-2xl font-bold text-gray-800 mb-4">{{ $job->title }}</h1>

        <div class="space-y-2 text-gray-700">

            <p>📍 <strong>Location:</strong> {{ $job->location }}</p>
            <p>💼 <strong>Type:</strong> {{ $job->type }}</p>
            <p>💰 <strong>Salary:</strong> <span class="text-green-600">{{ $job->salary }} $</span></p>

        </div>

        <!-- Action Buttons -->
        <div class="mt-6 flex gap-3">

            <a href="/jobs/{{ $job->id }}/edit"
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded shadow transition">
               ✏️ Edit
            </a>

            <form method="POST" action="/jobs/{{ $job->id }}">
                @csrf
                @method('DELETE')
                <button
                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded shadow transition">
                    🗑 Delete
                </button>
            </form>

            <a href="/jobs"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow transition">
               ← Back
            </a>

        </div>

    </div>

</x-layout>
