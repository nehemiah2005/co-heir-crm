<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aircon CRM</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased selection:bg-slate-200">
    <header class="bg-white border-b border-slate-200/80">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="{{ route('customers.index') }}" class="font-semibold tracking-tight text-slate-900 text-lg">
                CO-Heir <span class="text-xs font-normal text-slate-400 uppercase tracking-widest ml-1">Ref and Aircon</span>
            </a>
            <a href="{{ route('customers.create') }}" class="inline-flex items-center text-xs font-medium bg-slate-900 text-white px-3.5 py-2 rounded-md hover:bg-slate-800 transition">
                + Add Customer
            </a>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-10">
        @if(session('success'))
            <div class="mb-6 px-4 py-3 bg-emerald-50 border border-emerald-200/60 text-emerald-800 text-xs rounded-md">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>