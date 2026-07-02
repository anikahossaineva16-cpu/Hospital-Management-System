<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-orange-900">Departments</h2></x-slot>
    <div class="bg-orange-50 py-10"><div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
        @if (session('success')) <div class="rounded-lg bg-white p-4 text-orange-800">{{ session('success') }}</div> @endif
        <form method="POST" action="{{ route('admin.departments.store') }}" class="rounded-lg bg-white p-6 shadow-sm">
            @csrf
            <h3 class="text-lg font-semibold">Create Department</h3>
            <div class="mt-4 flex flex-col gap-3 sm:flex-row">
                <input name="name" required placeholder="Department name" class="w-full rounded-md border-gray-300" value="{{ old('name') }}">
                <button class="rounded-md bg-orange-600 px-5 py-2.5 font-semibold text-white">Add</button>
            </div>
            @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
        </form>
        <div class="rounded-lg bg-white p-6 shadow-sm">
            <div class="space-y-3">
                @foreach ($departments as $department)
                    <form method="POST" action="{{ route('admin.departments.update', $department) }}" class="grid gap-3 rounded-lg border border-orange-100 p-4 md:grid-cols-[1fr_auto_auto]">
                        @csrf @method('PUT')
                        <input name="name" value="{{ $department->name }}" class="rounded-md border-gray-300">
                        <span class="self-center text-sm text-slate-500">{{ $department->doctors_count }} doctors</span>
                        <div class="flex gap-2">
                            <button class="rounded-md bg-orange-600 px-4 py-2 text-sm font-semibold text-white">Save</button>
                            <button form="delete-department-{{ $department->id }}" class="rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white">Delete</button>
                        </div>
                    </form>
                    <form id="delete-department-{{ $department->id }}" method="POST" action="{{ route('admin.departments.destroy', $department) }}">@csrf @method('DELETE')</form>
                @endforeach
            </div>
        </div>
    </div></div>
</x-app-layout>
