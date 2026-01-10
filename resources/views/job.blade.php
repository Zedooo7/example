<x-layout>

    <x-slot:heading>
        job Page
    </x-slot:heading>

    <h1>{{ $job['title'] }}</h1>
    <p>Location: {{ $job['location'] }}</p>
    <p>Type: {{ $job['type'] }}</p>
    <p>Salary: {{ $job['salary'] }}</p>


</x-layout>
