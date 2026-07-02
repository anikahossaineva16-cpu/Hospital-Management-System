<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-orange-900">Admin Dashboard</h2></x-slot>
    <div class="bg-orange-50 py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-4 md:grid-cols-4">
                <div class="rounded-lg bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Doctors</p><p class="mt-2 text-3xl font-bold text-orange-700">{{ $doctorCount }}</p></div>
                <div class="rounded-lg bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Patients</p><p class="mt-2 text-3xl font-bold text-orange-700">{{ $patientCount }}</p></div>
                <div class="rounded-lg bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Pending Appointments</p><p class="mt-2 text-3xl font-bold text-orange-700">{{ $pendingCount }}</p></div>
                <div class="rounded-lg bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Unpaid Bills</p><p class="mt-2 text-3xl font-bold text-orange-700">${{ number_format($unpaidTotal, 2) }}</p></div>
            </div>
            <div class="rounded-lg bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold">Recent Appointments</h3>
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-slate-600"><tr><th class="px-4 py-3">Patient</th><th class="px-4 py-3">Doctor</th><th class="px-4 py-3">Department</th><th class="px-4 py-3">Status</th></tr></thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($appointments as $appointment)
                                <tr><td class="px-4 py-3">{{ $appointment->patient->name }}</td><td class="px-4 py-3">{{ $appointment->doctor->name }}</td><td class="px-4 py-3">{{ $appointment->department->name }}</td><td class="px-4 py-3">{{ ucfirst($appointment->status) }}</td></tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">No appointments yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
