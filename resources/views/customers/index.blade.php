@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold text-slate-900 tracking-tight">Customers</h1>
            <p class="text-xs text-slate-500 mt-0.5">Manage customer directory and service histories</p>
        </div>

        <form action="{{ route('customers.index') }}" method="GET" class="flex gap-2">
            <input 
                type="text" 
                name="search" 
                value="{{ $search }}" 
                placeholder="Search customer, phone, address..." 
                class="w-full sm:w-72 text-xs bg-white border border-slate-200 rounded-md px-3 py-2 text-slate-800 placeholder-slate-400 focus:outline-none focus:border-slate-400 transition"
            >
            <button type="submit" class="text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200 px-3 py-2 rounded-md transition">
                Search
            </button>
            @if($search)
                <a href="{{ route('customers.index') }}" class="text-xs text-slate-400 hover:text-slate-600 px-2 py-2">Clear</a>
            @endif
        </form>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-lg overflow-hidden">
        <table class="w-full text-left text-xs border-collapse">
            <thead>
                <tr class="border-b border-slate-100 bg-slate-50/50 text-slate-400 font-medium uppercase tracking-wider text-[10px]">
                    <th class="py-3 px-4">Customer</th>
                    <th class="py-3 px-4">Address</th>
                    <th class="py-3 px-4">Aircon Unit</th>
                    <th class="py-3 px-4">Recent Service</th>
                    <th class="py-3 px-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($customers as $customer)
                <tr class="hover:bg-slate-50/60 transition">
                    <td class="py-3.5 px-4">
                        <a href="{{ route('customers.show', $customer->id) }}" class="font-medium text-slate-900 hover:text-blue-600 transition">
                            {{ $customer->name }}
                        </a>
                        <div class="text-slate-400 text-[11px]">{{ $customer->contact_number }}</div>
                    </td>
                    <td class="py-3.5 px-4 text-slate-600 max-w-xs truncate">
                        {{ $customer->address }}
                    </td>
                    <td class="py-3.5 px-4">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-slate-100 text-slate-600">
                            {{ $customer->aircon_brand }} {{ $customer->aircon_model ? '('.$customer->aircon_model.')' : '' }}
                        </span>
                        <div class="text-[10px] text-slate-400 mt-0.5">{{ $customer->aircon_type }}</div>
                    </td>
                    <td class="py-3.5 px-4 text-slate-600">
                        @if($customer->serviceRecords->first())
                            <div>{{ $customer->serviceRecords->first()->repair_details }}</div>
                            <div class="text-[10px] text-slate-400">
                                @if($customer->serviceRecords->first()->price !== null)
                                    ₱{{ number_format((float) $customer->serviceRecords->first()->price, 2) }} ·
                                @endif
                                @if($customer->serviceRecords->first()->date_of_warranty)
                                    Warranty until: {{ \Carbon\Carbon::parse($customer->serviceRecords->first()->date_of_warranty)->format('M d, Y') }}
                                 @else
                                    <span class="text-slate-400 font-normal">No Warranty</span>
                                @endif
                            </div>
                        @else
                            <span class="text-slate-300">No records</span>
                        @endif
                    </td>
                    <td class="py-3.5 px-4 text-right space-x-2">
                        <a href="{{ route('customers.show', $customer->id) }}" class="text-xs text-blue-600 hover:text-blue-800 font-medium">Timeline</a>
                        <a href="{{ route('customers.edit', $customer->id) }}" class="text-xs text-slate-500 hover:text-slate-900 font-medium">Edit</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-8 text-center text-slate-400">
                        No customers found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection