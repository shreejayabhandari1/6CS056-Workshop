
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<div class="flex flex-col gap-4 mb-6 sm:flex-row
            sm:items-center sm:justify-between">

    <div>
        <h1 class="text-3xl font-bold">Courses</h1>
        <p class="text-sm text-gray-500 mt-1">
            Manage and search available courses.
        </p>
    </div>

    <a href="{{ route('courses.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white
              px-4 py-2 rounded-md text-center">
        + Add Course
    </a>

</div>

<div class="bg-white border border-gray-200
            rounded-xl shadow-sm p-4 sm:p-6">

    <div class="mb-5">

        <label for="course-search"
               class="block text-sm font-medium mb-2">

            Search Courses

        </label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="w-full rounded-md border border-gray-300
                   px-4 py-2 focus:outline-none
                   focus:ring-2 focus:ring-blue-200
                   focus:border-blue-500"
        >

    </div>

    <div id="course-error"
         class="mb-4 rounded-md bg-red-50 border
                border-red-200 p-3 text-red-700"
         hidden>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full min-w-[850px] text-left text-sm">

            <thead class="bg-gray-100 text-gray-600">

                <tr>
                    <th class="p-3">#</th>
                    <th class="p-3">Name</th>
                    <th class="p-3">Duration</th>
                    <th class="p-3">Fee</th>
                    <th class="p-3">Difficulty</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Actions</th>
                </tr>

            </thead>

            <tbody id="course-results"
                   class="divide-y divide-gray-200">

                @forelse ($courses as $course)

                    <tr class="hover:bg-gray-50">

                        <td class="p-3">{{ $course->id }}</td>

                        <td class="p-3 font-medium">
                            {{ $course->name }}
                        </td>

                        <td class="p-3 whitespace-nowrap">
                            {{ $course->duration }} weeks
                        </td>

                        <td class="p-3">
                            {{ number_format($course->fee, 2) }}
                        </td>

                        <td class="p-3">
                            {{ $course->difficulty }}
                        </td>

                        <td class="p-3">

                            <span class="rounded-full px-3 py-1 text-xs font-medium
                                {{ $course->is_active
                                    ? 'bg-green-100 text-green-700'
                                    : 'bg-gray-100 text-gray-600' }}">

                                {{ $course->is_active ? 'Active' : 'Inactive' }}

                            </span>

                        </td>

                        <td class="p-3 whitespace-nowrap">

                            <div class="flex items-center gap-2">

                                <a href="{{ route('courses.show', $course) }}"
                                   class="bg-blue-50 text-blue-700
                                          hover:bg-blue-100 px-3 py-1.5 rounded-md">
                                    View
                                </a>

                                <a href="{{ route('courses.edit', $course) }}"
                                   class="bg-amber-100 text-amber-800
                                          hover:bg-amber-200 px-3 py-1.5 rounded-md">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('courses.destroy', $course) }}"
                                    method="POST"
                                    onsubmit="return confirm('Delete this course?');">

                                    @csrf
                                    @method('DELETE')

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

                @empty

                    <tr>
                        <td colspan="7"
                            class="p-6 text-center text-gray-500">
                            No courses found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');
    const courseError = document.querySelector('#course-error');

    const csrfToken = @json(csrf_token());
    const searchUrl = @json(route('courses.search'));
    const coursesUrl = @json(url('/courses'));

    let searchTimeout;
    let courseController = null;

    function escapeHtml(value) {
        const element = document.createElement('div');
        element.textContent = String(value ?? '');
        return element.innerHTML;
    }

    function buildTableRow(course) {

        const id = encodeURIComponent(course.id);

        const active = course.is_active === true ||
                       Number(course.is_active) === 1;

        return `
            <tr class="hover:bg-gray-50">

                <td class="p-3">${escapeHtml(course.id)}</td>

                <td class="p-3 font-medium">
                    ${escapeHtml(course.name)}
                </td>

                <td class="p-3 whitespace-nowrap">
                    ${escapeHtml(course.duration)} weeks
                </td>

                <td class="p-3">
                    ${Number(course.fee).toFixed(2)}
                </td>

                <td class="p-3">
                    ${escapeHtml(course.difficulty)}
                </td>

                <td class="p-3">

                    <span class="rounded-full px-3 py-1 text-xs font-medium
                        ${active
                            ? 'bg-green-100 text-green-700'
                            : 'bg-gray-100 text-gray-600'}">

                        ${active ? 'Active' : 'Inactive'}

                    </span>

                </td>

                <td class="p-3 whitespace-nowrap">

                    <div class="flex items-center gap-2">

                        <a href="${coursesUrl}/${id}"
                           class="bg-blue-50 text-blue-700
                                  hover:bg-blue-100 px-3 py-1.5 rounded-md">
                            View
                        </a>

                        <a href="${coursesUrl}/${id}/edit"
                           class="bg-amber-100 text-amber-800
                                  hover:bg-amber-200 px-3 py-1.5 rounded-md">
                            Edit
                        </a>

                        <form action="${coursesUrl}/${id}"
                              method="POST"
                              onsubmit="return confirm('Delete this course?');">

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
    }

    async function searchCourses(search) {

        if (courseController) {
            courseController.abort();
        }

        const controller = new AbortController();
        courseController = controller;

        courseError.hidden = true;

        const params = new URLSearchParams({search});

        try {

            const response = await fetch(
                `${searchUrl}?${params}`,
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

            const courses = await response.json();

            if (controller.signal.aborted) return;

            courseResults.innerHTML = courses.length
                ? courses.map(buildTableRow).join('')
                : `<tr>
                    <td colspan="7"
                        class="p-6 text-center text-gray-500">
                        No courses found.
                    </td>
                   </tr>`;

        } catch (error) {

            if (error.name === 'AbortError') return;

            courseError.textContent =
                'Unable to load courses. Please try again.';

            courseError.hidden = false;

        }
    }

    searchInput.addEventListener('input', function () {

        clearTimeout(searchTimeout);

        if (courseController) {
            courseController.abort();
        }

        searchTimeout = setTimeout(() => {
            searchCourses(this.value.trim());
        }, 300);

    });
</script>

@endsection
