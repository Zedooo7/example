<x-layout>

    <x-slot:heading>
        Jobs Page
    </x-slot:heading>

    <!-- زر Add Job -->
    <x-slot name="addButton">
        <a href="/jobs/create"
        class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 text-sm rounded-md shadow">
            + Add Job
        </a>
    </x-slot>

    <!-- Search Form -->
    <x-slot name="search">
        <form method="GET" action="/jobs" class="flex gap-2 items-center">

        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search jobs..." class="border px-2 py-1 text-sm rounded"/>
        <button class="bg-blue-500 text-white px-3 py-1 text-sm rounded">Search</button>

        </form>
    </x-slot>


    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

        @foreach ($jobs as $job)

        <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm hover:shadow-xl transition duration-300 hover:-translate-y-1">

            <!-- Employer -->
            <div class="text-sm text-gray-500">
                {{ $job->employer->name }}
            </div>

            <!-- Title -->
            <h2 class="text-xl font-bold text-gray-800 mt-1">
                {{ $job->title }}
            </h2>

            <!-- Info -->
            <div class="mt-3 space-y-1 text-gray-600 text-sm">

                <p>📍 <strong>Location:</strong> {{ $job->location }}</p>

                <p>💼 <strong>Type:</strong> {{ $job->type }}</p>

                <p class="text-green-600 font-semibold">
                    💰 {{ $job->salary }} $
                </p>

            </div>

            <!-- Buttons -->
            <div class="mt-5 flex gap-2">

                <!-- View -->
                <a href="/jobs/{{ $job->id }}"
                   class="flex-1 text-center bg-blue-500 hover:bg-blue-600 text-white py-2 rounded-lg text-sm transition">
                   View
                </a>

                <!-- Edit -->
                <a href="/jobs/{{ $job->id }}/edit"
                   class="flex-1 text-center bg-yellow-500 hover:bg-yellow-600 text-white py-2 rounded-lg text-sm transition">
                   Edit
                </a>

                <!-- Delete -->
                <form method="POST" action="/jobs/{{ $job->id }}" class="flex-1">
                    @csrf
                    @method('DELETE')

                    <button
                        class="w-full bg-red-500 hover:bg-red-600 text-white py-2 rounded-lg text-sm transition">
                        Delete
                    </button>
                </form>

            </div>

        </div>

        @endforeach

    </div>

    <!-- Pagination -->
    <div class="mt-10">
        {{ $jobs->links() }}
    </div>

</x-layout>
