<form action="{{ $customer ? route('customers.update', $customer) : route('customers.store') }}" method="POST" class="space-y-6 rounded-xl bg-white p-6 shadow">
    @csrf
    @if ($customer)
        @method('PUT')
    @endif

    @if ($errors->any())
        <div class="rounded-lg bg-red-100 px-4 py-3 text-red-800">
            <p class="font-medium">Please correct the following:</p>
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="space-y-4">
        <h2 class="text-xl font-semibold">Customer details</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            <label class="space-y-1"><span class="font-medium">Name</span><input name="name" value="{{ old('name', $customer?->name) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2"></label>
            <label class="space-y-1"><span class="font-medium">Contact number</span><input name="contact_number" value="{{ old('contact_number', $customer?->contact_number) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2"></label>
        </div>
        <label class="block space-y-1"><span class="font-medium">Address</span><textarea name="address" required class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('address', $customer?->address) }}</textarea></label>
    </section>

    <section class="space-y-4">
        <h2 class="text-xl font-semibold">Unit details</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            <label class="space-y-1"><span class="font-medium">Aircon brand</span><input name="aircon_brand" value="{{ old('aircon_brand', $customer?->aircon_brand) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2"></label>
            <label class="space-y-1"><span class="font-medium">Aircon model</span><input name="aircon_model" value="{{ old('aircon_model', $customer?->aircon_model) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2"></label>
        </div>
        <label class="block space-y-1"><span class="font-medium">Aircon type</span><input name="aircon_type" value="{{ old('aircon_type', $customer?->aircon_type) }}" placeholder="e.g. Split Type" required class="w-full rounded-lg border border-slate-300 px-3 py-2"></label>
    </section>

    @if (!$customer)
        <section class="space-y-4">
            <h2 class="text-xl font-semibold">Initial service record</h2>
            <label class="block space-y-1"><span class="font-medium">Repair details</span><textarea name="repair_details" required class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('repair_details') }}</textarea></label>
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="space-y-1"><span class="font-medium">Service price</span><input type="number" name="price" value="{{ old('price') }}" min="0" step="0.01" required class="w-full rounded-lg border border-slate-300 px-3 py-2"></label>
                <label class="space-y-1"><span class="font-medium">Date of repair</span><input type="date" name="date_of_repair" value="{{ old('date_of_repair') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2"></label>
                <label class="space-y-1"><span class="font-medium">Warranty date</span><input type="date" name="date_of_warranty" value="{{ old('date_of_warranty') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2"></label>
            </div>
        </section>
    @endif

    <button type="submit" class="w-full rounded-lg bg-blue-600 px-4 py-3 font-medium text-white hover:bg-blue-700">{{ $submitLabel }}</button>
</form>
