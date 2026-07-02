<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-orange-900">Billing</h2></x-slot>
    <div class="bg-orange-50 py-10"><div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
        @if (session('success')) <div class="rounded-lg bg-white p-4 text-orange-800">{{ session('success') }}</div> @endif
        <form method="POST" action="{{ route('admin.bills.store') }}" class="rounded-lg bg-white p-6 shadow-sm">
            @csrf
            <h3 class="text-lg font-semibold">Generate Bill</h3>
            <div class="mt-4 grid gap-4 md:grid-cols-3">
                <select name="appointment_id" required class="rounded-md border-gray-300">
                    <option value="">Approved appointment</option>
                    @foreach ($appointments as $appointment)
                        <option value="{{ $appointment->id }}">{{ $appointment->patient->name }} with {{ $appointment->doctor->name }} - {{ $appointment->date->format('M d, Y') }}</option>
                    @endforeach
                </select>
                <input name="amount" type="number" min="0" step="0.01" required placeholder="Amount" class="rounded-md border-gray-300">
                <select name="status" class="rounded-md border-gray-300"><option value="unpaid">Unpaid</option><option value="paid">Paid</option></select>
            </div>
            <button class="mt-4 rounded-md bg-orange-600 px-5 py-2.5 font-semibold text-white">Generate</button>
        </form>
        <div class="rounded-lg bg-white p-6 shadow-sm">
            <div class="space-y-4">
                @foreach ($bills as $bill)
                    <form method="POST" action="{{ route('admin.bills.update', $bill) }}" class="grid gap-3 rounded-lg border border-orange-100 p-4 md:grid-cols-[1fr_1fr_1fr_auto]">
                        @csrf @method('PUT')
                        <div class="self-center"><span class="font-semibold">{{ $bill->patient->name }}</span><br><span class="text-sm text-slate-500">Dr. {{ $bill->appointment->doctor->name }}</span></div>
                        <input name="amount" type="number" min="0" step="0.01" value="{{ $bill->amount }}" class="rounded-md border-gray-300">
                        <select name="status" class="rounded-md border-gray-300"><option value="unpaid" @selected($bill->status === 'unpaid')>Unpaid</option><option value="paid" @selected($bill->status === 'paid')>Paid</option></select>
                        <button class="rounded-md bg-orange-600 px-4 py-2 text-sm font-semibold text-white">Save</button>
                    </form>
                @endforeach
            </div>
        </div>
    </div></div>
</x-app-layout>
