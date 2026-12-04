@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <h1>Students</h1>
    <p><a class="button" href="{{ route('students.create') }}">Create Student</a></p>
    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students...">
    </div>
    <table>
        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr></thead>
        <tbody id="student-table-body"></tbody>
    </table>
    <div id="student-pagination">
        <button type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" disabled>Next</button>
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
                '<tr><td colspan="5" class="error">Unable to load students. Please try again.</td></tr>';
        }
    }

    function renderStudents(data) {
        if (data.students.length === 0) {
            return '<tr><td colspan="5">No students found.</td></tr>';
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        return data.students.map(student => `
            <tr>
                <td>${escapeHtml(student.id)}</td>
                <td>${escapeHtml(student.name)}</td>
                <td>${escapeHtml(student.email)}</td>
                <td>${escapeHtml(student.phone)}</td>
                <td class="actions">
                    <a href="/students/${student.id}">View</a>
                    <a href="/students/${student.id}/edit">Edit</a>
                    <form action="/students/${student.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                        <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit">Delete</button>
                    </form>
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
