@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Courses</h1>
            <p class="mt-1 text-gray-600">Browse and manage training courses.</p>
        </div>
        <a class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 font-medium text-white hover:bg-blue-700" href="{{ route('courses.create') }}">Create Course</a>
    </div>
    <div class="mb-6">
        <label class="mb-2 block text-sm font-medium text-gray-700" for="course-search">Search Courses</label>
        <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 sm:max-w-md" type="search" id="course-search" placeholder="Search by course name...">
    </div>
    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
    <table class="w-full min-w-[700px]">
        <thead class="bg-gray-100"><tr><th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">ID</th><th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Name</th><th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Duration</th><th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Fee</th><th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Difficulty</th><th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Actions</th></tr></thead>
        <tbody id="course-results" class="divide-y divide-gray-200">
            @forelse($courses as $course)
                <tr class="hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $course->id }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900">{{ $course->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $course->duration }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">Rs. {{ number_format((float) $course->fee, 2) }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $course->difficulty }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3 whitespace-nowrap">
                        <a class="text-sm font-medium text-blue-600 hover:text-blue-800" href="{{ route('courses.show', $course) }}">View</a>
                        <a class="text-sm font-medium text-blue-600 hover:text-blue-800" href="{{ route('courses.edit', $course) }}">Edit</a>
                        <form class="inline" action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            @csrf
                            @method('DELETE')
                            <button class="cursor-pointer text-sm font-medium text-red-600 hover:text-red-800" type="submit">Delete</button>
                        </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td class="px-4 py-6 text-center text-sm text-gray-500" colspan="6">No courses found.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>

    <script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');
    let searchTimeout;
    let courseController = null;

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        })[character]);
    }

    async function searchCourses(search) {
        if (courseController) {
            courseController.abort();
        }
        courseController = new AbortController();

        const params = new URLSearchParams({ search });

        try {
            const response = await fetch(`{{ route('courses.search') }}?${params}`, {
                headers: { 'Accept': 'application/json' },
                signal: courseController.signal,
            });

            if (!response.ok) {
                throw new Error(`Search failed (${response.status})`);
            }

            const courses = await response.json();
            courseResults.innerHTML = courses.length
                ? courses.map(buildTableRow).join('')
                : '<tr><td class="px-4 py-6 text-center text-sm text-gray-500" colspan="6">No courses found.</td></tr>';
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            courseResults.innerHTML = '<tr><td class="px-4 py-6 text-center text-sm text-red-600" colspan="6">Unable to search courses. Please try again.</td></tr>';
        }
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => searchCourses(this.value), 300);
    });

    function buildTableRow(course) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        return `
            <tr class="hover:bg-gray-50">
                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${escapeHtml(course.id)}</td>
                <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900">${escapeHtml(course.name)}</td>
                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${escapeHtml(course.duration)}</td>
                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">Rs. ${Number(course.fee).toFixed(2)}</td>
                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${escapeHtml(course.difficulty)}</td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-3 whitespace-nowrap">
                    <a class="text-sm font-medium text-blue-600 hover:text-blue-800" href="/courses/${course.id}">View</a>
                    <a class="text-sm font-medium text-blue-600 hover:text-blue-800" href="/courses/${course.id}/edit">Edit</a>
                    <form action="/courses/${course.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                        <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                        <input type="hidden" name="_method" value="DELETE">
                        <button class="cursor-pointer text-sm font-medium text-red-600 hover:text-red-800" type="submit">Delete</button>
                    </form>
                    </div>
                </td>
            </tr>`;
    }
    </script>
@endsection
