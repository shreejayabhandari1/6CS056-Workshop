
@extends('layouts.app')

@section('title', 'Students')

@section('content')

<div class="flex flex-col gap-4 mb-6 sm:flex-row
            sm:items-center sm:justify-between">

    <div>
        <h1 class="text-3xl font-bold">Students</h1>
        <p class="text-sm text-gray-500 mt-1">
            Manage and search registered students.
        </p>
    </div>

    <a href="{{ route('students.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white
              px-4 py-2 rounded-md text-center">
        + Add Student
    </a>

</div>

<div class="bg-white rounded-xl border border-gray-200
            shadow-sm p-4 sm:p-6">

    <div class="mb-5">

        <label for="student-search"
               class="block text-sm font-medium mb-2">
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
            class="w-full rounded-md border border-gray-300
                   px-4 py-2 focus:outline-none
                   focus:ring-2 focus:ring-blue-200"
        >

    </div>

    <div id="student-error"
         class="mb-4 bg-red-50 text-red-700 border
                border-red-200 rounded-md p-3"
         hidden>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full min-w-[850px] text-left text-sm">

            <thead class="bg-gray-100 text-gray-600">

                <tr>
                    <th class="p-3">#</th>
                    <th class="p-3">Name</th>
                    <th class="p-3">Email</th>
                    <th class="p-3">Phone</th>
                    <th class="p-3">Date of birth</th>
                    <th class="p-3">Actions</th>
                </tr>

            </thead>

            <tbody id="student-table-body"
                   class="divide-y divide-gray-200">

                <tr>
                    <td colspan="6"
                        class="p-6 text-center text-gray-500">
                        Loading students...
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

    <div id="student-pagination"
         class="flex flex-wrap justify-between
                items-center gap-3 mt-6">

        <button
            type="button"
            id="student-previous"
            class="border border-gray-300 rounded-md px-4 py-2
                   hover:bg-gray-100 cursor-pointer
                   disabled:opacity-40 disabled:cursor-not-allowed"
            disabled>
            Previous
        </button>

        <span id="student-page"
              class="text-sm text-gray-600">
            Page 1
        </span>

        <button
            type="button"
            id="student-next"
            class="border border-gray-300 rounded-md px-4 py-2
                   hover:bg-gray-100 cursor-pointer
                   disabled:opacity-40 disabled:cursor-not-allowed"
            disabled>
            Next
        </button>

    </div>

</div>

<script>

    const studentSearch = document.querySelector('#student-search');
    const studentTableBody = document.querySelector('#student-table-body');
    const studentError = document.querySelector('#student-error');

    const previousButton = document.querySelector('#student-previous');
    const nextButton = document.querySelector('#student-next');
    const pageLabel = document.querySelector('#student-page');

    const dataUrl = @json(route('students.data'));
    const studentsUrl = @json(url('/students'));
    const csrfToken = @json(csrf_token());

    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentSearchTimeout;

    function escapeHtml(value) {

        const element = document.createElement('div');

        element.textContent = String(value ?? '');

        return element.innerHTML;
    }

    function renderStudents(data) {

        if (data.students.length === 0) {

            return `
                <tr>
                    <td colspan="6"
                        class="p-6 text-center text-gray-500">
                        No students found.
                    </td>
                </tr>
            `;
        }

        return data.students.map(student => {

            const id = encodeURIComponent(student.id);

            return `
                <tr class="hover:bg-gray-50">

                    <td class="p-3">${escapeHtml(student.id)}</td>

                    <td class="p-3 font-medium">
                        ${escapeHtml(student.name)}
                    </td>

                    <td class="p-3">
                        ${escapeHtml(student.email)}
                    </td>

                    <td class="p-3 whitespace-nowrap">
                        ${escapeHtml(student.phone)}
                    </td>

                    <td class="p-3 whitespace-nowrap">
                        ${escapeHtml(String(
                            student.date_of_birth ?? ''
                        ).substring(0, 10))}
                    </td>

                    <td class="p-3 whitespace-nowrap">

                        <div class="flex gap-2 items-center">

                            <a href="${studentsUrl}/${id}"
                               class="bg-blue-50 text-blue-700
                                      hover:bg-blue-100 px-3 py-1.5 rounded-md">
                                View
                            </a>

                            <a href="${studentsUrl}/${id}/edit"
                               class="bg-amber-100 text-amber-800
                                      hover:bg-amber-200 px-3 py-1.5 rounded-md">
                                Edit
                            </a>

                            <form action="${studentsUrl}/${id}"
                                  method="POST"
                                  onsubmit="return confirm('Delete this student?');">

                                <input type="hidden"
                                       name="_token"
                                       value="${csrfToken}">

                                <input type="hidden"
                                       name="_method"
                                       value="DELETE">

                                <button type="submit"
                                        class="bg-red-100 text-red-700
                                               hover:bg-red-200 px-3 py-1.5
                                               rounded-md cursor-pointer">
                                    Delete
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>
            `;

        }).join('');
    }

    function updateStudentPagination() {

        previousButton.disabled = currentStudentPage <= 1;

        nextButton.disabled =
            currentStudentPage >= lastStudentPage;

        pageLabel.textContent =
            `Page ${currentStudentPage} of ${lastStudentPage}`;
    }

    async function loadStudents(page = 1) {

        if (studentController) {
            studentController.abort();
        }

        const controller = new AbortController();

        studentController = controller;

        studentError.hidden = true;

        previousButton.disabled = true;
        nextButton.disabled = true;

        const params = new URLSearchParams({
            search: studentSearch.value.trim(),
            page
        });

        try {

            const response = await fetch(
                `${dataUrl}?${params}`,
                {
                    signal: controller.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const data = await response.json();

            if (controller.signal.aborted) return;

            studentTableBody.innerHTML = renderStudents(data);

            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;

            updateStudentPagination();

        } catch (error) {

            if (error.name === 'AbortError') return;

            studentError.textContent =
                'Unable to load students. Please try again.';

            studentError.hidden = false;

            updateStudentPagination();

        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        loadStudents(1);
    });

    nextButton.addEventListener('click', () => {

        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }

    });

    previousButton.addEventListener('click', () => {

        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }

    });

    studentSearch.addEventListener('input', () => {

        clearTimeout(studentSearchTimeout);

        if (studentController) {
            studentController.abort();
        }

        previousButton.disabled = true;
        nextButton.disabled = true;

        studentSearchTimeout = setTimeout(() => {
            loadStudents(1);
        }, 300);

    });

</script>

@endsection
