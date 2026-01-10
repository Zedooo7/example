<x-layout>

    <x-slot:heading>
        jobs Page
    </x-slot:heading>

    @foreach ($jobs as $job)
        <li>
            <a href="/jobs/{{ $job['id'] }}">
                <h2>{{ $job['title'] }} : </h2>
                <p><strong>Location:</strong> {{ $job['location'] }}</p>
                <p><strong>Type:</strong> {{ $job['type'] }}</p>
                <p><strong>Salary:</strong> {{ $job['salary'] }}</p>
            </a>
        </li>
        <br>
    @endforeach

</x-layout>
