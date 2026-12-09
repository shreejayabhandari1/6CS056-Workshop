
@extends('layouts.app')
@section('title', 'Students')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Students</h1>

    <a href="{{ route('students.create') }}" class="btn btn-primary">
        + Add Student
    </a>
</div>

<div class="mb-3">
    <label for="student-search" class="form-label">
        Search Students
    </label>

    <input
        type="search"
        id="student-search"
        class="form-control"
        placeholder="Search students..."
    >
</div>

<div id="student-error" class="alert alert-danger" hidden></div>

<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Date of birth</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            <tr>
                <td colspan="6" class="text-center">
                    Loading students...
                </td>
            </tr>
        </tbody>
    </table>
</div>

<div id="student-pagination"
     class="d-flex justify-content-between align-items-center mt-3">

    <button
        type="button"
        id="student-previous"
        class="btn btn-outline-primary"
        disabled
    >
        Previous
    </button>

    <span id="student-page">Page 1</span>

    <button
        type="button"
        id="student-next"
        class="btn btn-outline-primary"
        disabled
    >
        Next
    </button>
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
                    <td colspan="6" class="text-center text-muted">
                        No students found.
                    </td>
                </tr>
            `;
        }

        let rows = '';

        data.students.forEach(student => {

            const id = encodeURIComponent(student.id);

            rows += `
                <tr>
                    <td>${escapeHtml(student.id)}</td>
                    <td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${escapeHtml(student.phone)}</td>
                    <td>
                        ${escapeHtml(
                            String(student.date_of_birth ?? '').substring(0, 10)
                        )}
                    </td>

                    <td class="text-end">

                        <a href="${studentsUrl}/${id}"
                           class="btn btn-sm btn-info">
                            View
                        </a>

                        <a href="${studentsUrl}/${id}/edit"
                           class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="${studentsUrl}/${id}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Delete this student?');">

                            <input type="hidden"
                                   name="_token"
                                   value="${csrfToken}">

                            <input type="hidden"
                                   name="_method"
                                   value="DELETE">

                            <button class="btn btn-sm btn-danger">
                                Delete
                            </button>

                        </form>
                    </td>
                </tr>
            `;
        });

        return rows;
    }

    function updateStudentPagination(
        currentStudentPage,
        lastStudentPage
    ) {

        previousButton.disabled =
            currentStudentPage <= 1;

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

        const search = studentSearch.value.trim();

        const params = new URLSearchParams({
            search: search,
            page: page
        });

        try {

            const response = await fetch(
                `${dataUrl}?${params.toString()}`,
                {
                    signal: controller.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            if (!response.ok) {
                throw new Error(
                    `HTTP error: ${response.status}`
                );
            }

            const data = await response.json();

            if (controller.signal.aborted) {
                return;
            }

            studentTableBody.innerHTML =
                renderStudents(data);

            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;

            updateStudentPagination(
                currentStudentPage,
                lastStudentPage
            );

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            studentError.textContent =
                'Unable to load students. Please try again.';

            studentError.hidden = false;

            updateStudentPagination(
                currentStudentPage,
                lastStudentPage
            );

            console.error(error);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        loadStudents(1);
    });

    nextButton.addEventListener('click', function () {

        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    previousButton.addEventListener('click', function () {

        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    studentSearch.addEventListener('input', function () {

        clearTimeout(studentSearchTimeout);

        if (studentController) {
            studentController.abort();
        }

        previousButton.disabled = true;
        nextButton.disabled = true;

        studentSearchTimeout = setTimeout(function () {
            loadStudents(1);
        }, 300);
    });

</script>

@endsection
