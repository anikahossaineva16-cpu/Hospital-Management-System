<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-orange-900">Patients</h2></x-slot>
    <div class="bg-orange-50 py-10"><div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
        @if (session('success')) <div class="rounded-lg bg-white p-4 text-orange-800">{{ session('success') }}</div> @endif
        <form method="POST" action="{{ route('admin.patients.store') }}" class="rounded-lg bg-white p-6 shadow-sm">
            @csrf
            <h3 class="text-lg font-semibold">Add Patient</h3>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <input name="name" required placeholder="Name" class="rounded-md border-gray-300">
                <input name="email" type="email" required placeholder="Email" class="rounded-md border-gray-300">
                <input name="password" type="password" required placeholder="Password" class="rounded-md border-gray-300">
                <input name="password_confirmation" type="password" required placeholder="Confirm password" class="rounded-md border-gray-300">
            </div>
            <button class="mt-4 rounded-md bg-orange-600 px-5 py-2.5 font-semibold text-white">Create Patient</button>
        </form>
        <div class="rounded-lg bg-white p-6 shadow-sm">
            <div class="space-y-4">
                @foreach ($patients as $patient)
                    <form method="POST" action="{{ route('admin.patients.update', $patient) }}" class="grid gap-3 rounded-lg border border-orange-100 p-4 md:grid-cols-4">
                        @csrf @method('PUT')
                        <input name="name" value="{{ $patient->name }}" class="rounded-md border-gray-300">
                        <input name="email" type="email" value="{{ $patient->email }}" class="rounded-md border-gray-300">
                        <input name="password" type="password" placeholder="New password" class="rounded-md border-gray-300">
                        <input name="password_confirmation" type="password" placeholder="Confirm new password" class="rounded-md border-gray-300">
                        <div class="md:col-span-4 flex gap-2">
                            <button class="rounded-md bg-orange-600 px-4 py-2 text-sm font-semibold text-white">Save</button>
                            <button form="delete-patient-{{ $patient->id }}" class="rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white">Delete</button>
                        </div>
                    </form>
                    <form id="delete-patient-{{ $patient->id }}" method="POST" action="{{ route('admin.patients.destroy', $patient) }}">@csrf @method('DELETE')</form>
                @endforeach
            </div>
        </div>
    </div></div>
</x-app-layout>
