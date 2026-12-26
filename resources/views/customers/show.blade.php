@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-8">
    <!-- Top Header & Actions -->
    <div class="flex items-center justify-between border-b border-slate-200 pb-4">
        <div>
            <a href="{{ route('customers.index') }}" class="text-xs text-slate-400 hover:text-slate-600">← Back to Customers</a>
            <h1 class="text-xl font-semibold text-slate-900 tracking-tight mt-1">{{ $customer->name }}</h1>
            <p class="text-xs text-slate-500">{{ $customer->contact_number }} • {{ $customer->address }}</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center px-2.5 py-1 rounded text-xs font-medium bg-slate-100 text-slate-700">
                {{ $customer->aircon_brand }} {{ $customer->aircon_model ? '('.$customer->aircon_model.')' : '' }} — {{ $customer->aircon_type }}
            </span>
            <a href="{{ route('customers.edit', $customer->id) }}" class="text-xs text-slate-500 hover:text-slate-900 font-medium px-2 py-1">Edit Info</a>
        </div>
    </div>

    <!-- Quick Form: Log New Service -->
    <div x-data="{ open: false, hasWarranty: false }" class="bg-white border border-slate-200/80 rounded-lg p-5">
        <div class="flex items-center justify-between">
            <h2 class="text-xs font-semibold text-slate-900 uppercase tracking-wider">Log New Service Job</h2>
            <button @click="open = !open" type="button" class="text-xs text-blue-600 hover:text-blue-800 font-medium">
                <span x-show="!open">+ Add Record</span>
                <span x-show="open">Close Form</span>
            </button>
        </div>

        <form x-show="open" x-cloak action="{{ route('customers.services.store', $customer->id) }}" method="POST" class="mt-4 space-y-4">
            @csrf
            <div class="space-y-1">
                <label class="text-xs font-medium text-slate-600">Repair & Maintenance Details</label>
                <textarea name="repair_details" rows="2" required placeholder="Describe work done, parts replaced, cleaning carried out..." class="w-full text-xs bg-white border border-slate-200 rounded-md px-3 py-2 text-slate-800 focus:outline-none focus:border-slate-400"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-xs font-medium text-slate-600">Service Price</label>
                    <input type="number" name="price" min="0" step="0.01" required class="w-full text-xs bg-white border border-slate-200 rounded-md px-3 py-2 text-slate-800 focus:outline-none focus:border-slate-400">
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-medium text-slate-600">Date of Repair</label>
                    <input type="date" name="date_of_repair" value="{{ date('Y-m-d') }}" required class="w-full text-xs bg-white border border-slate-200 rounded-md px-3 py-2 text-slate-800 focus:outline-none focus:border-slate-400">
                </div>

                <div x-show="hasWarranty" class="space-y-1">
                    <label class="text-xs font-medium text-slate-600">Warranty Expiration Date</label>
                    <input type="date" name="date_of_warranty" class="w-full text-xs bg-white border border-slate-200 rounded-md px-3 py-2 text-slate-800 focus:outline-none focus:border-slate-400">
                </div>
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" id="has_warranty_new" name="has_warranty" value="1" x-model="hasWarranty" class="rounded border-slate-300 text-slate-900 focus:ring-slate-400">
                <label for="has_warranty_new" class="text-xs font-medium text-slate-700 select-none">Includes warranty</label>
            </div>

            <button type="submit" class="text-xs font-medium bg-slate-900 text-white px-4 py-2 rounded-md hover:bg-slate-800 transition">Save Service Record</button>
        </form>
    </div>

    <!-- Minimalist Service History Timeline -->
    <div class="space-y-4">
        <h2 class="text-xs font-semibold text-slate-900 uppercase tracking-wider">Service History Timeline</h2>

        <div class="relative pl-6 border-l-2 border-slate-200 space-y-6">
            @forelse($customer->serviceRecords as $record)
                <div class="relative group">
                    <!-- Timeline Node Dot -->
                    <div class="absolute -left-[31px] top-1.5 w-2.5 h-2.5 rounded-full bg-slate-400 group-first:bg-blue-600 ring-4 ring-slate-50"></div>

                    <!-- Record Card -->
                    <div class="bg-white border border-slate-200/80 rounded-lg p-4 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-slate-900">
                                {{ \Carbon\Carbon::parse($record->date_of_repair)->format('F d, Y') }}
                            </span>
                            
                            @if($record->date_of_warranty)
                                @php
                                    $isExpired = \Carbon\Carbon::parse($record->date_of_warranty)->isPast();
                                @endphp
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium {{ $isExpired ? 'bg-slate-100 text-slate-500' : 'bg-emerald-50 text-emerald-700 border border-emerald-200/60' }}">
                                    {{ $isExpired ? 'Warranty Expired: ' : 'Warranty Active: ' }} {{ \Carbon\Carbon::parse($record->date_of_warranty)->format('M d, Y') }}
                                </span>
                            @else
                                <span class="text-[10px] text-slate-400">No Warranty</span>
                            @endif
                        </div>

                        <p class="text-xs text-slate-700 leading-relaxed whitespace-pre-line">{{ $record->repair_details }}</p>
                        <p class="text-xs font-semibold text-slate-900">
                            {{ $record->price === null ? 'Price not recorded' : 'Price: ₱'.number_format((float) $record->price, 2) }}
                        </p>

                        <div class="text-[10px] text-slate-400 pt-1 border-t border-slate-100 flex justify-between">
                            <span>Logged {{ $record->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 pl-2">No service history recorded for this customer yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection