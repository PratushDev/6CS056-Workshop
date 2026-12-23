@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">Students</h1>
            <p class="mt-1 text-gray-600">Search and manage student records.</p>
        </div>
        <a class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 font-medium text-white hover:bg-blue-700" href="{{ route('students.create') }}">Create Student</a>
    </div>
    <div class="mb-6">
        <label class="mb-2 block text-sm font-medium text-gray-700" for="student-search">Search Students</label>
        <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 sm:max-w-md" type="search" id="student-search" placeholder="Search students...">
    </div>
    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
    <table class="w-full min-w-[650px]">
        <thead class="bg-gray-100"><tr><th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">ID</th><th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Name</th><th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Email</th><th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Phone</th><th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Actions</th></tr></thead>
        <tbody id="student-table-body" class="divide-y divide-gray-200"></tbody>
    </table>
    </div>
    <div class="mt-4 flex flex-wrap items-center gap-3" id="student-pagination">
        <button class="cursor-pointer rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50" type="button" id="student-previous" disabled>Previous</button>
        <span class="text-sm text-gray-600" id="student-page">Page 1</span>
        <button class="cursor-pointer rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50" type="button" id="student-next" disabled>Next</button>
    </div>

    <script>
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentSearchTimeout;

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        })[character]);
    }

    async function loadStudents(page = 1) {
        if (studentController) {
            studentController.abort();
        }
        studentController = new AbortController();

        const search = document.querySelector('#student-search').value;
        const params = new URLSearchParams({ page: String(page) });
        if (search) {
            params.set('search', search);
        }

        try {
            const response = await fetch(`{{ route('students.data') }}?${params}`, {
                headers: { 'Accept': 'application/json' },
                signal: studentController.signal,
            });

            if (!response.ok) {
                throw new Error(`Request failed (${response.status})`);
            }

            const data = await response.json();
            document.querySelector('#student-table-body').innerHTML = renderStudents(data);
            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;
            updateStudentPagination(currentStudentPage, lastStudentPage);
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            document.querySelector('#student-table-body').innerHTML =
                '<tr><td class="px-4 py-6 text-center text-sm text-red-600" colspan="5">Unable to load students. Please try again.</td></tr>';
        }
    }

    function renderStudents(data) {
        if (data.students.length === 0) {
            return '<tr><td class="px-4 py-6 text-center text-sm text-gray-500" colspan="5">No students found.</td></tr>';
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        return data.students.map(student => `
            <tr class="hover:bg-gray-50">
                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${escapeHtml(student.id)}</td>
                <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900">${escapeHtml(student.name)}</td>
                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${escapeHtml(student.email)}</td>
                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${escapeHtml(student.phone)}</td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-3 whitespace-nowrap">
                    <a class="text-sm font-medium text-blue-600 hover:text-blue-800" href="/students/${student.id}">View</a>
                    <a class="text-sm font-medium text-blue-600 hover:text-blue-800" href="/students/${student.id}/edit">Edit</a>
                    <form action="/students/${student.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                        <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                        <input type="hidden" name="_method" value="DELETE">
                        <button class="cursor-pointer text-sm font-medium text-red-600 hover:text-red-800" type="submit">Delete</button>
                    </form>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    function updateStudentPagination(currentPage, lastPage) {
        document.querySelector('#student-previous').disabled = currentPage === 1;
        document.querySelector('#student-next').disabled = currentPage >= lastPage;
        document.querySelector('#student-page').textContent = `Page ${currentPage}`;
    }

    document.addEventListener('DOMContentLoaded', function () {
        loadStudents(1);

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });
    });
    </script>
@endsection
