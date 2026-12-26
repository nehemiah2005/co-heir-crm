@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-lg font-semibold text-slate-900 tracking-tight">Edit Customer Details</h1>
        <a href="{{ route('customers.index') }}" class="text-xs text-slate-400 hover:text-slate-600">← Cancel</a>
    </div>

    <form action="{{ route('customers.update', $customer->id) }}" method="POST" class="bg-white border border-slate-200/80 rounded-lg p-6 space-y-4">
        @csrf
        @method('PUT')

        <div class="space-y-1">
            <label class="text-xs font-medium text-slate-600">Contact Number</label>
            <input type="text" name="contact_number" value="{{ old('contact_number', $customer->contact_number) }}" class="w-full text-xs bg-white border border-slate-200 rounded-md px-3 py-2 text-slate-800 focus:outline-none focus:border-slate-400">
        </div>

        <div class="space-y-1">
            <label class="text-xs font-medium text-slate-600">Address</label>
            <textarea name="address" rows="3" class="w-full text-xs bg-white border border-slate-200 rounded-md px-3 py-2 text-slate-800 focus:outline-none focus:border-slate-400">{{ old('address', $customer->address) }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="space-y-1">
                <label class="text-xs font-medium text-slate-600">Aircon Brand</label>
                <input type="text" name="aircon_brand" value="{{ old('aircon_brand', $customer->aircon_brand) }}" class="w-full text-xs bg-white border border-slate-200 rounded-md px-3 py-2 text-slate-800 focus:outline-none focus:border-slate-400">
            </div>
            <div class="space-y-1">
                <label class="text-xs font-medium text-slate-600">Aircon Type</label>
                <input type="text" name="aircon_type" value="{{ old('aircon_type', $customer->aircon_type) }}" class="w-full text-xs bg-white border border-slate-200 rounded-md px-3 py-2 text-slate-800 focus:outline-none focus:border-slate-400">
            </div>
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full text-xs font-medium bg-slate-900 text-white py-2.5 rounded-md hover:bg-slate-800 transition">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection