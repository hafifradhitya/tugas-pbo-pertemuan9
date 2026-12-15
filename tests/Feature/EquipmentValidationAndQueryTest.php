<?php

use App\Models\Category;
use App\Models\Equipment;
use Database\Seeders\EquipmentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(EquipmentSeeder::class);
});

it('rejects empty form submission with Indonesian validation messages', function () {
    $response = $this->from(route('equipments.create'))
        ->post(route('equipments.store'), [
            'category_id' => '',
            'code' => '',
            'name' => '',
            'brand' => '',
            'condition' => '',
        ]);

    $response->assertRedirect(route('equipments.create'));
    $response->assertSessionHasErrors([
        'category_id' => 'Kategori peralatan wajib dipilih.',
        'code' => 'Kode alat wajib diisi.',
        'name' => 'Nama peralatan wajib diisi.',
        'condition' => 'Kondisi peralatan wajib dipilih.',
    ]);
});

it('rejects duplicate equipment code even when lowercase and preserves old input', function () {
    $komputer = Category::where('name', 'Komputer')->firstOrFail();

    $response = $this->from(route('equipments.create'))
        ->post(route('equipments.store'), [
            'category_id' => $komputer->id,
            'code' => 'lab-001',
            'name' => 'Laptop Duplikat',
            'brand' => 'Asus',
            'condition' => 'baik',
        ]);

    $response->assertRedirect(route('equipments.create'));
    $response->assertSessionHasErrors([
        'code' => 'Kode alat sudah terdaftar. Gunakan kode lain.',
    ]);
    $response->assertSessionHasInput('name', 'Laptop Duplikat');
    $response->assertSessionHasInput('brand', 'Asus');
});

it('allows updating equipment without changing its own code', function () {
    $equipment = Equipment::where('code', 'LAB-001')->firstOrFail();

    $response = $this->put(route('equipments.update', $equipment->id), [
        'category_id' => $equipment->category_id,
        'code' => 'LAB-001',
        'name' => $equipment->name,
        'brand' => $equipment->brand,
        'condition' => 'perlu servis',
    ]);

    $response->assertRedirect(route('equipments.index'));
    $response->assertSessionHas('success', 'Data peralatan berhasil diperbarui.');
    expect($equipment->fresh()->condition)->toBe('perlu servis');
});

it('creates valid equipment and shows it at the top of the list', function () {
    $jaringan = Category::where('name', 'Jaringan')->firstOrFail();

    $response = $this->post(route('equipments.store'), [
        'category_id' => $jaringan->id,
        'code' => 'LAB-016',
        'name' => 'Switch 16 Port',
        'brand' => 'Huawei',
        'condition' => 'baik',
    ]);

    $response->assertRedirect(route('equipments.index'));
    $response->assertSessionHas('success', 'Data peralatan berhasil ditambahkan.');

    $indexResponse = $this->get(route('equipments.index'));
    $indexResponse->assertOk();
    $indexResponse->assertSeeInOrder(['LAB-016', 'LAB-015']);
});

it('isolates search OR conditions inside closure so category filter does not leak', function () {
    $jaringan = Category::where('name', 'Jaringan')->firstOrFail();

    $response = $this->get(route('equipments.index', [
        'search' => 'Laptop',
        'category_id' => $jaringan->id,
    ]));

    $response->assertOk();
    $response->assertSee('Tidak ada data peralatan yang sesuai dengan kriteria pencarian.');
    $response->assertDontSee('LAB-001');
});

it('preserves query string parameters across pagination pages', function () {
    $response = $this->get(route('equipments.index', [
        'condition' => 'baik',
        'page' => 2,
    ]));

    $response->assertOk();
    $response->assertSee('condition=baik', false);
    $response->assertSee('LAB-001');
});

it('renders custom 404 page for nonexistent equipment id', function () {
    $response = $this->get('/equipments/99999/edit');

    $response->assertNotFound();
    $response->assertSee('404');
    $response->assertSee('Data atau halaman yang Anda cari tidak ditemukan.');
});

it('handles foreign key constraint safely when deleting category with equipments', function () {
    $komputer = Category::where('name', 'Komputer')->firstOrFail();

    $response = $this->delete(route('categories.destroy', $komputer->id));

    $response->assertRedirect(route('categories.index'));
    $response->assertSessionHas('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh data peralatan.');
    expect(Category::find($komputer->id))->not->toBeNull();
});
