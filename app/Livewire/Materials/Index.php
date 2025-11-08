<?php
namespace App\Livewire\Materials;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use App\Models\Material;

#[Layout('layouts.app')]
class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $materialId;
    public $code, $name, $category, $price, $uom, $stock, $minimum_stock;
    public string $layout = 'layouts.app';
    public $openForm = false;
    public $isEdit = false;
    public $filterCategory = '';

    protected $rules = [
        'code' => 'required',
        'name' => 'required',
        'uom' => 'required',
        'stock' => 'numeric',
        'minimum_stock' => 'numeric',
        'price' => 'numeric',
    ];
    public $categories = ['benang', 'pewarna', 'chemical','dll'];

    public function generateCode()
{
    // Ambil kode terakhir dari database
    $last = Material::orderBy('id', 'desc')->first();

    if ($last) {
        // Ambil angka terakhir dari kode (misal: MAT009 → 9)
        $number = (int) str_replace('MAT', '', $last->code);
        $number++; // increment
    } else {
        $number = 1; // kalau belum ada
    }

    // Format jadi MAT001, MAT002, dst
    $this->code = 'MAT' . str_pad($number, 3, '0', STR_PAD_LEFT);
}


public function render()
{
    $materials = Material::query()

        // ✅ group search biar nggak tabrakan dgn filter
        ->when($this->search, function ($q) {
            $q->where(function ($r) {
                $r->where('name', 'like', "%{$this->search}%")
                  ->orWhere('code', 'like', "%{$this->search}%");
            });
        })

        // ✅ filter kategori
        ->when($this->filterCategory, function ($q) {
            $q->where('category', $this->filterCategory);
        })

        ->orderBy('id', 'desc')
        ->paginate(10);

    return view('livewire.materials.index', [
        'materials' => $materials,
        'categories' => Material::select('category')->distinct()->pluck('category'),
    ]);
}


    public function create()
    {
        $this->resetInput();
        $this->generateCode();
        $this->openForm = true;
        $this->isEdit   = false;
    }

    public function store()
    {
        $this->validate();

        Material::create([
            'code' => $this->code,
            'name' => $this->name,
            'category' => $this->category,
            'price' => $this->price ?? 0,
            'uom' => $this->uom,
            'stock' => $this->stock ?? 0,
            'minimum_stock' => $this->minimum_stock ?? 0,
        ]);

        $this->resetInput();
        $this->openForm = false;
    }

    public function edit($id)
    {
        $m = Material::find($id);

        $this->materialId = $id;
        $this->code = $m->code;
        $this->name = $m->name;
        $this->category = $m->category;
        $this->price = $m->price;
        $this->uom = $m->uom;
        $this->stock = $m->stock;
        $this->minimum_stock = $m->minimum_stock;

        $this->openForm = true;
        $this->isEdit   = true;
    }

    public function update()
    {
        $this->validate();

        Material::find($this->materialId)->update([
            'code' => $this->code,
            'name' => $this->name,
            'category' => $this->category,
            'price' => $this->price ?? 0,
            'uom' => $this->uom,
            'stock' => $this->stock ?? 0,
            'minimum_stock' => $this->minimum_stock ?? 0,
        ]);

        $this->resetInput();
        $this->openForm = false;
    }

    public function deleteConfirm($id)
{
    $this->dispatch('swal:confirm', id: $id, title: 'Yakin mau hapus?', text: 'Data akan dihapus permanen!');
}

public function delete($id)
{
    $material = Material::find($id);

    if ($material) {
        $material->delete();

        $this->dispatch('swal:success', title: 'Berhasil!', text: 'Material berhasil dihapus.');
    }
}


    public function resetInput()
    {
        $this->materialId = null;
        $this->code = null;
        $this->name = null;
        $this->category = null;
        $this->price = null;
        $this->uom = null;
        $this->stock = null;
        $this->minimum_stock = null;
    }
}
