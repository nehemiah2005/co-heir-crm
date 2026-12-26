<?php

use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

function fakePsgcCloudNcrData(): void
{
    Cache::forget('psgc-cloud.v2.ncr.cities');
    Cache::forget('psgc-cloud.v2.ncr.barangays');
    Http::preventStrayRequests();
    Http::fake([
        'https://psgc.cloud/api/v2/regions/1300000000/cities-municipalities' => Http::response([
            'data' => [
                [
                    'code' => '1380600000',
                    'name' => 'City of Manila',
                    'type' => 'City',
                ],
                [
                    'code' => '1380601000',
                    'name' => 'Tondo I/II',
                    'type' => 'SubMun',
                ],
                [
                    'code' => '1381300000',
                    'name' => 'Quezon City',
                    'type' => 'City',
                ],
                [
                    'code' => '0209000000',
                    'name' => 'Non-NCR City',
                    'type' => 'City',
                ],
            ],
        ]),
        'https://psgc.cloud/api/v2/regions/1300000000/barangays' => Http::response([
            'data' => [
                [
                    'code' => '1380601001',
                    'name' => 'Barangay 1',
                    'city_municipality' => 'Tondo I/II',
                ],
                [
                    'code' => '1381300001',
                    'name' => 'Barangay 2',
                    'city_municipality' => 'Quezon City',
                ],
                [
                    'code' => '0209000001',
                    'name' => 'Non-NCR Barangay',
                    'city_municipality' => 'Non-NCR City',
                ],
            ],
        ]),
    ]);
}

it('renders the customer creation form', function () {
    $response = $this->get(route('customers.create'));

    $response->assertOk()
        ->assertSee('Add Customer')
        ->assertSee('name="city_code"', false)
        ->assertSee('name="barangay_code"', false)
        ->assertSee('name="house_number"', false);
});

it('loads only NCR cities from PSGC Cloud', function () {
    fakePsgcCloudNcrData();

    $response = $this->get(route('customers.addresses.cities'));

    $response->assertOk()
        ->assertJsonCount(2)
        ->assertJsonFragment(['code' => '1380600000', 'name' => 'City of Manila'])
        ->assertJsonMissing(['name' => 'Tondo I/II'])
        ->assertJsonMissing(['name' => 'Non-NCR City']);

    Http::assertSent(function (Request $request): bool {
        return $request->url() === 'https://psgc.cloud/api/v2/regions/1300000000/cities-municipalities';
    });
});

it('reports when the PSGC Cloud lookup is unavailable', function () {
    Cache::forget('psgc-cloud.v2.ncr.cities');
    Http::preventStrayRequests();
    Http::fake([
        'https://psgc.cloud/api/v2/regions/1300000000/cities-municipalities' => Http::response([
            'message' => 'Service unavailable',
        ], 503),
    ]);

    $response = $this->get(route('customers.addresses.cities'));

    $response->assertServiceUnavailable()
        ->assertJson(['message' => 'NCR address data is temporarily unavailable from PSGC Cloud.']);
    Http::assertSentCount(1);
});

it('loads barangays belonging to the selected NCR city', function () {
    fakePsgcCloudNcrData();

    $response = $this->get(route('customers.addresses.barangays', '1380600000'));

    $response->assertOk()
        ->assertJsonCount(1)
        ->assertJsonFragment(['code' => '1380601001', 'name' => 'Barangay 1'])
        ->assertJsonMissing(['name' => 'Barangay 2'])
        ->assertJsonMissing(['name' => 'Non-NCR Barangay']);

    Http::assertSent(function (Request $request): bool {
        return $request->url() === 'https://psgc.cloud/api/v2/regions/1300000000/barangays';
    });
});

it('creates a customer, unit, and initial service record', function () {
    fakePsgcCloudNcrData();

    $response = $this->post(route('customers.store'), [
        'name' => 'Maria Santos',
        'contact_number' => '09171234567',
        'house_number' => '12 Mabini Street',
        'city_code' => '1380600000',
        'barangay_code' => '1380601001',
        'aircon_brand' => 'Daikin',
        'aircon_model' => 'FTKF',
        'aircon_type' => 'Split Type',
        'repair_details' => 'Cleaning',
        'price' => '1500.50',
        'date_of_repair' => '2026-11-05',
        'date_of_warranty' => '2027-11-05',
    ]);

    $customer = Customer::query()->where('name', 'Maria Santos')->firstOrFail();

    $response->assertRedirect(route('customers.index'));
    $this->assertDatabaseHas('customers', [
        'id' => $customer->id,
        'aircon_brand' => 'Daikin',
        'address' => '12 Mabini Street, Barangay 1, City of Manila, NCR',
    ]);
    $this->assertDatabaseHas('service_records', [
        'customer_id' => $customer->id,
        'repair_details' => 'Cleaning',
        'price' => '1500.50',
    ]);
});

it('rejects address codes that do not match PSGC Cloud NCR records', function () {
    fakePsgcCloudNcrData();

    $response = $this->post(route('customers.store'), [
        'name' => 'Maria Santos',
        'contact_number' => '09171234567',
        'house_number' => '12 Mabini Street',
        'city_code' => '1380600000',
        'barangay_code' => '1381300001',
        'aircon_brand' => 'Daikin',
        'aircon_type' => 'Split Type',
        'repair_details' => 'Cleaning',
        'price' => '1000',
        'date_of_repair' => '2026-11-05',
    ]);

    $response->assertSessionHasErrors('barangay_code');
    $this->assertDatabaseCount('customers', 0);
});

it('rejects a customer without required details', function () {
    $response = $this->post(route('customers.store'), []);

    $response->assertSessionHasErrors([
        'name',
        'contact_number',
        'house_number',
        'city_code',
        'barangay_code',
        'aircon_brand',
        'aircon_type',
        'repair_details',
        'price',
        'date_of_repair',
    ]);
    $this->assertDatabaseCount('customers', 0);
    $this->assertDatabaseCount('service_records', 0);
});

it('adds a price to a follow-up service record', function () {
    $customer = Customer::create([
        'name' => 'Maria Santos',
        'contact_number' => '09171234567',
        'address' => '12 Mabini Street',
        'aircon_brand' => 'Daikin',
        'aircon_model' => 'FTKF',
        'aircon_type' => 'Split Type',
    ]);

    $response = $this->post(route('customers.services.store', $customer), [
        'repair_details' => 'Replaced filter',
        'price' => '875.25',
        'date_of_repair' => '2026-12-26',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('service_records', [
        'customer_id' => $customer->id,
        'repair_details' => 'Replaced filter',
        'price' => '875.25',
        'date_of_repair' => '2026-12-26',
    ]);
});

it('rejects a negative service price', function () {
    $customer = Customer::create([
        'name' => 'Maria Santos',
        'contact_number' => '09171234567',
        'address' => '12 Mabini Street',
        'aircon_brand' => 'Daikin',
        'aircon_model' => 'FTKF',
        'aircon_type' => 'Split Type',
    ]);

    $response = $this->post(route('customers.services.store', $customer), [
        'repair_details' => 'Replaced filter',
        'price' => '-1',
        'date_of_repair' => '2026-12-26',
    ]);

    $response->assertSessionHasErrors('price');
    $this->assertDatabaseCount('service_records', 0);
});
