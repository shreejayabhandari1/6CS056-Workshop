
@if (session('success'))

    <div role="status"
         class="mb-5 rounded-lg border border-green-200
                bg-green-50 px-4 py-3 text-green-800">

        {{ session('success') }}

    </div>

@endif

@if ($errors->any())

    <div role="alert"
         class="mb-5 rounded-lg border border-red-200
                bg-red-50 px-4 py-3 text-red-700">

        <ul class="list-disc pl-5 space-y-1">

            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach

        </ul>

    </div>

@endif
