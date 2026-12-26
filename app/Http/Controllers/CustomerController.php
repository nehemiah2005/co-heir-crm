<?php

namespace App\Http\Controllers;

use App\Exceptions\PsgcCloudUnavailableException;
use App\Models\Customer;
use App\Models\ServiceRecord;
use App\Services\PsgcCloudService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CustomerController extends Controller
{
    // 1. Read and Search Function
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $customers = Customer::when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                ->orWhere('contact_number', 'like', "%{$search}%")
                ->orWhere('address', 'like', "%{$search}%");
        })->with('serviceRecords')->latest()->get();

        return view('customers.index', compact('customers', 'search'));
    }

    public function create(): View
    {
        return view('customers.create');
    }

    public function ncrCities(PsgcCloudService $psgcCloud): JsonResponse
    {
        try {
            return response()->json($psgcCloud->getNcrCities());
        } catch (PsgcCloudUnavailableException $exception) {
            report($exception);

            return response()->json([
                'message' => 'NCR address data is temporarily unavailable from PSGC Cloud.',
            ], 503);
        }
    }

    public function ncrBarangays(string $cityCode, PsgcCloudService $psgcCloud): JsonResponse
    {
        try {
            return response()->json($psgcCloud->getNcrBarangaysForCity($cityCode));
        } catch (PsgcCloudUnavailableException $exception) {
            report($exception);

            return response()->json([
                'message' => 'NCR address data is temporarily unavailable from PSGC Cloud.',
            ], 503);
        }
    }

    // 2. Add  Customer & Aircon Details Function
    public function store(Request $request, PsgcCloudService $psgcCloud): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'contact_number' => 'required|string',
            'house_number' => 'required|string|max:255',
            'city_code' => 'required|string',
            'barangay_code' => 'required|string',
            'aircon_brand' => 'required|string',
            'aircon_model' => 'nullable|string',
            'aircon_type' => 'required|string',
            'repair_details' => 'required|string',
            'price' => 'required|numeric|min:0',
            'date_of_repair' => 'required|date',
            'has_warranty' => 'nullable|boolean',
            'date_of_warranty' => 'required_if:has_warranty,1|nullable|date',
        ]);

        try {
            $city = null;

            foreach ($psgcCloud->getNcrCities() as $ncrCity) {
                if ($ncrCity['code'] === $validated['city_code']) {
                    $city = $ncrCity;
                    break;
                }
            }

            if ($city === null) {
                throw ValidationException::withMessages([
                    'city_code' => 'Select a valid NCR city or municipality.',
                ]);
            }

            $barangay = null;

            foreach ($psgcCloud->getNcrBarangaysForCity($city['code']) as $ncrBarangay) {
                if ($ncrBarangay['code'] === $validated['barangay_code']) {
                    $barangay = $ncrBarangay;
                    break;
                }
            }

            if ($barangay === null) {
                throw ValidationException::withMessages([
                    'barangay_code' => 'Select a valid barangay for the chosen city.',
                ]);
            }
        } catch (PsgcCloudUnavailableException $exception) {
            report($exception);

            return back()
                ->withInput()
                ->withErrors(['address' => 'NCR address data is temporarily unavailable from PSGC Cloud.']);
        }

        $address = "{$validated['house_number']}, {$barangay['name']}, {$city['name']}, NCR";

        DB::transaction(function () use ($validated, $address): void {
            $customer = Customer::create([
                'name' => $validated['name'],
                'contact_number' => $validated['contact_number'],
                'address' => $address,
                'aircon_brand' => $validated['aircon_brand'],
                'aircon_model' => $validated['aircon_model'] ?? null,
                'aircon_type' => $validated['aircon_type'],
            ]);

            $customer->serviceRecords()->create([
                'repair_details' => $validated['repair_details'],
                'price' => $validated['price'],
                'date_of_repair' => $validated['date_of_repair'],
                'date_of_warranty' => !empty($validated['has_warranty']) ? ($validated['date_of_warranty'] ?? null) : null,
            ]);
        });

        return redirect()->route('customers.index')->with('success', 'Customer added successfully!');
    }

    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    // 3. Update Details (Address, Contact, Unit Details)
    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'contact_number' => 'required|string',
            'address' => 'required|string',
            'aircon_brand' => 'required|string',
            'aircon_model' => 'nullable|string',
            'aircon_type' => 'required|string',
        ]);

        $customer->update($validated);

        return redirect()->route('customers.index')->with('success', 'Customer records updated!');
    }

    // 4. Repair History Function
    public function show(Customer $customer)
    {
        $customer->load(['serviceRecords' => function ($query) {
            $query->orderBy('date_of_repair', 'desc');
        }]);

        return view('customers.show', compact('customer'));
    }

    // 5. Add Service Record Function

    public function addServiceRecord(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'repair_details' => 'required|string',
            'price' => 'required|numeric|min:0',
            'date_of_repair' => 'required|date',
            'has_warranty' => 'nullable|boolean',
            'date_of_warranty' => 'required_if:has_warranty,1|nullable|date',
        ]);

        $customer->serviceRecords()->create([
            'repair_details' => $validated['repair_details'],
            'price' => $validated['price'],
            'date_of_repair' => $validated['date_of_repair'],
            'date_of_warranty' => !empty($validated['has_warranty']) ? $validated['date_of_warranty'] : null,
        ]);

        return back()->with('success', 'New service record added to timeline!');
    }
}
