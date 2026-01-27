<x-layout>

    <x-slot:heading>
        jobs Page
    </x-slot:heading>
        <div class="space-y-4">
            @foreach ($jobs as $job)

                    <a href="/jobs/{{ $job['id'] }}" class="block p-2 border border-gray-500 rounded-lg">
                        <div class="font-bold text-blue-600 text-lg">{{ $job->employer->name }}</div>
                        <h2>Title : {{ $job['title'] }}</h2>
                        <p><strong>Location:</strong> {{ $job['location'] }}</p>
                        <p><strong>Type:</strong> {{ $job['type'] }}</p>
                        <p><strong>Salary:</strong> {{ $job['salary'] }}</p>
                    </a>

                <br>
            @endforeach
            <div class="mt-4">
                {{ $jobs->links() }}
            </div>

        </div>

</x-layout>
