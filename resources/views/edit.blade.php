<x-layout>

    <x-slot:heading>
        Edit Job
    </x-slot:heading>


    <div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow-md">

        <form method="POST" action="/jobs/{{ $job->id }}">
            @csrf
            @method('PUT')

            <!-- Title -->
            <div class="mb-4">
                <label class="block mb-1 font-semibold">Job Title</label>
                <input type="text" name="title"
                       value="{{ old('title', $job->title) }}"
                       class="w-full border p-2 rounded"
                       placeholder="Enter job title">
                @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Location -->
            <div class="mb-4">
                <label class="block mb-1 font-semibold">Location</label>
                <input type="text" name="location"
                       value="{{ old('location', $job->location) }}"
                       class="w-full border p-2 rounded"
                       placeholder="Enter location">
                @error('location')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Type -->
            <div class="mb-4">
                <label class="block mb-1 font-semibold">Job Type</label>
                <select name="type" class="w-full border p-2 rounded">
                    <option value="">Choose type</option>
                    <option value="full-time" {{ old('type', $job->type) == 'full-time' ? 'selected' : '' }}>Full Time</option>
                    <option value="part-time" {{ old('type', $job->type) == 'part-time' ? 'selected' : '' }}>Part Time</option>
                    <option value="contract" {{ old('type', $job->type) == 'contract' ? 'selected' : '' }}>Contract</option>
                    <option value="internship" {{ old('type', $job->type) == 'internship' ? 'selected' : '' }}>Internship</option>
                </select>
                @error('type')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Salary -->
            <div class="mb-6">
                <label class="block mb-1 font-semibold">Salary</label>
                <input type="number" name="salary"
                       value="{{ old('salary', $job->salary) }}"
                       class="w-full border p-2 rounded"
                       placeholder="Enter salary">
                @error('salary')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex gap-3">
                <button type="submit"
                        class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded shadow transition">
                    Update Job
                </button>

                <a href="/jobs"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow transition">
                    Cancel
                </a>
            </div>

        </form>
    </div>

</x-layout>
