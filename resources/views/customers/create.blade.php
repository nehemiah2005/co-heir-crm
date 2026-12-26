@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-lg font-semibold text-slate-900 tracking-tight">Add New Customer</h1>
        <a href="{{ route('customers.index') }}" class="text-xs text-slate-400 hover:text-slate-600">← Cancel</a>
    </div>

    <form action="{{ route('customers.store') }}" method="POST" class="bg-white border border-slate-200/80 rounded-lg p-6 space-y-6">
        @csrf

        @if ($errors->any())
            <div class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-800">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Customer Info -->
        <div class="space-y-4">
            <h2 class="text-xs font-semibold text-slate-900 uppercase tracking-wider border-b border-slate-100 pb-2">Customer Details</h2>
            
            <div class="space-y-1">
                <label class="text-xs font-medium text-slate-600">Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full text-xs bg-white border border-slate-200 rounded-md px-3 py-2 text-slate-800 focus:outline-none focus:border-slate-400">
            </div>

            <div class="space-y-1">
                <label class="text-xs font-medium text-slate-600">Contact Number</label>
                <input type="text" name="contact_number" value="{{ old('contact_number') }}" required class="w-full text-xs bg-white border border-slate-200 rounded-md px-3 py-2 text-slate-800 focus:outline-none focus:border-slate-400">
            </div>

            <section
                data-ncr-address-picker
                data-cities-url="{{ route('customers.addresses.cities') }}"
                data-barangays-url-template="{{ route('customers.addresses.barangays', ['cityCode' => 'CITY_CODE']) }}"
                data-old-city="{{ old('city_code') }}"
                data-old-barangay="{{ old('barangay_code') }}"
                class="space-y-3"
            >
                <div class="space-y-1">
                    <label for="city_code" class="text-xs font-medium text-slate-600">NCR city / municipality</label>
                    <select id="city_code" name="city_code" required disabled class="w-full text-xs bg-white border border-slate-200 rounded-md px-3 py-2 text-slate-800 focus:outline-none focus:border-slate-400">
                        <option value="">Loading NCR cities...</option>
                    </select>
                </div>

                <div class="space-y-1">
                    <label for="barangay_code" class="text-xs font-medium text-slate-600">Barangay</label>
                    <select id="barangay_code" name="barangay_code" required disabled class="w-full text-xs bg-white border border-slate-200 rounded-md px-3 py-2 text-slate-800 focus:outline-none focus:border-slate-400">
                        <option value="">Choose a city first</option>
                    </select>
                </div>

                <div class="space-y-1">
                    <label for="house_number" class="text-xs font-medium text-slate-600">House / building number and street</label>
                    <input id="house_number" type="text" name="house_number" value="{{ old('house_number') }}" required maxlength="255" class="w-full text-xs bg-white border border-slate-200 rounded-md px-3 py-2 text-slate-800 focus:outline-none focus:border-slate-400">
                </div>

                <p data-address-status role="status" aria-live="polite" class="text-xs text-red-700"></p>
            </section>
        </div>

        <!-- Unit details -->
        <div class="space-y-4">
            <h2 class="text-xs font-semibold text-slate-900 uppercase tracking-wider border-b border-slate-100 pb-2">Unit details</h2>
            
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-xs font-medium text-slate-600">Aircon brand</label>
                    <input type="text" name="aircon_brand" value="{{ old('aircon_brand') }}" required class="w-full text-xs bg-white border border-slate-200 rounded-md px-3 py-2 text-slate-800 focus:outline-none focus:border-slate-400">
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-medium text-slate-600">Aircon model</label>
                    <input type="text" name="aircon_model" value="{{ old('aircon_model') }}" class="w-full text-xs bg-white border border-slate-200 rounded-md px-3 py-2 text-slate-800 focus:outline-none focus:border-slate-400">
                </div>
            </div>

            <div class="space-y-1">
                <label class="text-xs font-medium text-slate-600">Aircon type</label>
                <input type="text" name="aircon_type" value="{{ old('aircon_type') }}" placeholder="e.g. Split Type" required class="w-full text-xs bg-white border border-slate-200 rounded-md px-3 py-2 text-slate-800 focus:outline-none focus:border-slate-400">
            </div>
        </div>

        <!-- Initial service record -->
        <div x-data="{ hasWarranty: {{ old('has_warranty') ? 'true' : 'false' }} }" class="space-y-4">
            <h2 class="text-xs font-semibold text-slate-900 uppercase tracking-wider border-b border-slate-100 pb-2">Initial service record</h2>

            <div class="space-y-1">
                <label class="text-xs font-medium text-slate-600">Repair details</label>
                <textarea name="repair_details" rows="3" required class="w-full text-xs bg-white border border-slate-200 rounded-md px-3 py-2 text-slate-800 focus:outline-none focus:border-slate-400">{{ old('repair_details') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-xs font-medium text-slate-600">Service price</label>
                    <input type="number" name="price" value="{{ old('price') }}" min="0" step="0.01" required class="w-full text-xs bg-white border border-slate-200 rounded-md px-3 py-2 text-slate-800 focus:outline-none focus:border-slate-400">
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-medium text-slate-600">Date of repair</label>
                    <input type="date" name="date_of_repair" value="{{ old('date_of_repair') }}" required class="w-full text-xs bg-white border border-slate-200 rounded-md px-3 py-2 text-slate-800 focus:outline-none focus:border-slate-400">
                </div>

                <div x-show="hasWarranty" class="space-y-1">
                    <label class="text-xs font-medium text-slate-600">Warranty expiration date</label>
                    <input type="date" name="date_of_warranty" value="{{ old('date_of_warranty') }}" class="w-full text-xs bg-white border border-slate-200 rounded-md px-3 py-2 text-slate-800 focus:outline-none focus:border-slate-400">
                </div>
            </div>

            <!-- Checkbox inside the service section -->
            <div class="flex items-center gap-2 pt-1">
                <input 
                    type="checkbox" 
                    id="has_warranty" 
                    name="has_warranty" 
                    value="1" 
                    x-model="hasWarranty" 
                    class="rounded border-slate-300 text-slate-900 focus:ring-slate-400"
                >
                <label for="has_warranty" class="text-xs font-medium text-slate-700 select-none">This repair includes a warranty</label>
            </div>
        </div>

        <!-- Form Submit Button -->
        <div class="pt-2">
            <button type="submit" class="w-full text-xs font-medium bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-md transition">
                Save customer
            </button>
        </div>
    </form>
</div>
@endsection