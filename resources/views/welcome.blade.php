<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'HospitalCare') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-slate-900">
    <header class="border-b border-blue-100 bg-white/95">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">
            <a href="/" class="flex items-center gap-3">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-lg bg-blue-600 text-xl font-bold text-white">H</span>
                <span class="text-xl font-bold text-slate-950">HospitalCare</span>
            </a>
            <nav class="hidden items-center gap-8 text-sm font-medium text-slate-600 md:flex">
                <a href="#services" class="hover:text-blue-700">Services</a>
                <a href="#care" class="hover:text-blue-700">Care Team</a>
                <a href="#contact" class="hover:text-blue-700">Contact</a>
            </nav>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : (auth()->user()->role === 'doctor' ? route('doctor.dashboard') : route('dashboard')) }}" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-blue-700">Login</a>
                    <a href="{{ route('register') }}" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Sign Up</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        <section class="bg-blue-50">
            <div class="mx-auto grid max-w-7xl gap-10 px-6 py-20 lg:grid-cols-[1.05fr_0.95fr] lg:items-center">
                <div>
                    <p class="mb-4 text-sm font-semibold uppercase text-blue-700">Integrated hospital management</p>
                    <h1 class="max-w-3xl text-4xl font-bold leading-tight text-slate-950 md:text-6xl">Transforming Lives Through Excellence in Healthcare</h1>
                    <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-600">Book appointments, connect with the right specialists, receive prescriptions, and manage billing through one professional care platform.</p>
                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="{{ route('register') }}" class="rounded-md bg-blue-600 px-6 py-3 font-semibold text-white shadow-sm hover:bg-blue-700">Book Now</a>
                        <a href="#services" class="rounded-md border border-blue-200 bg-white px-6 py-3 font-semibold text-blue-700 hover:bg-blue-50">Explore Services</a>
                    </div>
                </div>
                <div class="rounded-lg bg-white p-6 shadow-xl shadow-blue-100">
                    <div class="grid gap-4">
                        <div class="rounded-lg border border-blue-100 p-5">
                            <p class="text-sm font-semibold text-blue-700">Today</p>
                            <p class="mt-2 text-2xl font-bold">24/7 patient coordination</p>
                            <p class="mt-2 text-slate-600">Departments, doctors, prescriptions, and bills stay connected from first visit to follow-up.</p>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="rounded-lg bg-blue-600 p-5 text-white">
                                <p class="text-3xl font-bold">32+</p>
                                <p class="mt-1 text-sm text-blue-100">Specialist clinics</p>
                            </div>
                            <div class="rounded-lg bg-slate-900 p-5 text-white">
                                <p class="text-3xl font-bold">98%</p>
                                <p class="mt-1 text-sm text-slate-300">Care satisfaction</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="services" class="mx-auto max-w-7xl px-6 py-16">
            <div class="mb-10 max-w-2xl">
                <p class="text-sm font-semibold uppercase text-blue-700">Services</p>
                <h2 class="mt-2 text-3xl font-bold text-slate-950">Care access made simple</h2>
            </div>
            <div class="grid gap-6 md:grid-cols-3">
                <div class="rounded-lg border border-blue-100 bg-white p-6 shadow-sm">
                    <h3 class="text-xl font-semibold">Find a Doctor</h3>
                    <p class="mt-3 text-slate-600">Choose specialists by department and book with the right care team.</p>
                </div>
                <div class="rounded-lg border border-blue-100 bg-white p-6 shadow-sm">
                    <h3 class="text-xl font-semibold">Make an Appointment</h3>
                    <p class="mt-3 text-slate-600">Submit requests online and track approval status from your dashboard.</p>
                </div>
                <div class="rounded-lg border border-blue-100 bg-white p-6 shadow-sm">
                    <h3 class="text-xl font-semibold">Find a Condition</h3>
                    <p class="mt-3 text-slate-600">Start with the department that matches your symptoms and care needs.</p>
                </div>
            </div>
        </section>
    </main>

    <footer id="contact" class="bg-slate-950 text-white">
        <div class="mx-auto grid max-w-7xl gap-8 px-6 py-12 md:grid-cols-4">
            <div>
                <h4 class="text-lg font-bold">HospitalCare</h4>
                <p class="mt-3 text-sm text-slate-300">Professional healthcare management for modern hospitals and clinics.</p>
            </div>
            <div>
                <h4 class="font-semibold">Hospital</h4>
                <p class="mt-3 text-sm text-slate-300">Emergency Care<br>Diagnostics<br>Specialist Clinics</p>
            </div>
            <div>
                <h4 class="font-semibold">Patients</h4>
                <p class="mt-3 text-sm text-slate-300">Book Appointment<br>View Prescriptions<br>Manage Bills</p>
            </div>
            <div>
                <h4 class="font-semibold">Contact</h4>
                <p class="mt-3 text-sm text-slate-300">support@hospitalcare.test<br>+1 555 0182<br>Open every day</p>
            </div>
        </div>
    </footer>
</body>
</html>
