<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-orange-900">Appointments</h2></x-slot>
    <div class="bg-orange-50 py-10"><div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
        @if (session('success')) <div class="rounded-lg bg-white p-4 text-orange-800">{{ session('success') }}</div> @endif
        <div class="rounded-lg bg-white p-6 shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-slate-600"><tr><th class="px-4 py-3">Patient</th><th class="px-4 py-3">Doctor</th><th class="px-4 py-3">Schedule</th><th class="px-4 py-3">Reason</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Actions</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($appointments as $appointment)
                            <tr>
                                <td class="px-4 py-3">{{ $appointment->patient->name }}</td>
                                <td class="px-4 py-3">{{ $appointment->doctor->name }}<br><span class="text-slate-500">{{ $appointment->department->name }}</span></td>
                                <td class="px-4 py-3">{{ $appointment->date->format('M d, Y') }} {{ substr($appointment->time, 0, 5) }}</td>
                                <td class="px-4 py-3">{{ $appointment->reason }}</td>
                                <td class="px-4 py-3">{{ ucfirst($appointment->status) }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-2">
                                        <form method="POST" action="{{ route('admin.appointments.status', $appointment) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="approved"><button class="rounded-md bg-green-600 px-3 py-1.5 text-xs font-semibold text-white">Approve</button></form>
                                        <form method="POST" action="{{ route('admin.appointments.status', $appointment) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="rejected"><button class="rounded-md bg-red-600 px-3 py-1.5 text-xs font-semibold text-white">Reject</button></form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div></div>
</x-app-layout>
