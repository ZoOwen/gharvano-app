<?php

namespace App\Livewire\Products;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use App\Models\Product;

#[Layout('layouts.app')]
class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $productId;

    public $code, $name, $type, $color, $pattern, $gsm, $width, $cost, $price, $uom, $active;
    public $openForm = false;
    public $isEdit = false;

    public $filterType = '';

    protected $rules = [
        'code'  => 'required',
        'name'  => 'required',
        'uom'   => 'required',
        'gsm'   => 'numeric|nullable',
        'width' => 'numeric|nullable',
        'cost'  => 'numeric',
        'price' => 'numeric',
    ];

    public $types = ['cotton','polyester','rayon','dll'];

    public function generateCode()
    {
        $last = Product::orderBy('id', 'desc')->first();

        if ($last) {
            $number = (int) str_replace('PRD', '', $last->code);
            $number++;
        } else {
            $number = 1;
        }

        $this->code = 'PRD' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }


    public function render()
    {
        $products = Product::query()

            ->when($this->search, function ($q) {
                $q->where(function ($r) {
                    $r->where('name', 'like', "%{$this->search}%")
                      ->orWhere('code', 'like', "%{$this->search}%");
                });
            })

            ->when($this->filterType, function ($q) {
                $q->where('type', $this->filterType);
            })

            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.products.index', [
            'products' => $products,
            'types' => Product::select('type')->distinct()->pluck('type'),
        ]);
    }


    public function create()
    {
        $this->resetInput();
        $this->generateCode();
        $this->openForm = true;
        $this->isEdit = false;

        // Tambahkan ini untuk debug
        \Log::info('Create method called');
    }
    public function testMethod()
    {
        dd('Test method works!');
    }

    public function store()
    {
        $this->validate();

        Product::create([
            'code'   => $this->code,
            'name'   => $this->name,
            'type'   => $this->type,
            'color'  => $this->color,
            'pattern'=> $this->pattern,
            'gsm'    => $this->gsm ?? 0,
            'width'  => $this->width ?? 0,
            'cost'   => $this->cost ?? 0,
            'price'  => $this->price ?? 0,
            'uom'    => $this->uom,
            'active' => $this->active ?? true,
        ]);

        $this->resetInput();
        $this->openForm = false;
    }


    public function edit($id)
    {
        $p = Product::find($id);

        $this->productId = $id;

        $this->code   = $p->code;
        $this->name   = $p->name;
        $this->type   = $p->type;
        $this->color  = $p->color;
        $this->pattern= $p->pattern;
        $this->gsm    = $p->gsm;
        $this->width  = $p->width;
        $this->cost   = $p->cost;
        $this->price  = $p->price;
        $this->uom    = $p->uom;
        $this->active = $p->active;

        $this->openForm = true;
        $this->isEdit   = true;
    }


    public function update()
    {
        $this->validate();

        Product::find($this->productId)->update([
            'code'   => $this->code,
            'name'   => $this->name,
            'type'   => $this->type,
            'color'  => $this->color,
            'pattern'=> $this->pattern,
            'gsm'    => $this->gsm ?? 0,
            'width'  => $this->width ?? 0,
            'cost'   => $this->cost ?? 0,
            'price'  => $this->price ?? 0,
            'uom'    => $this->uom,
            'active' => $this->active ?? true,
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
        $p = Product::find($id);

        if ($p) {
            $p->delete();

            $this->dispatch('swal:success', title: 'Berhasil!', text: 'Produk berhasil dihapus.');
        }
    }


    public function resetInput()
    {
        $this->productId = null;
        $this->code = null;
        $this->name = null;
        $this->type = null;
        $this->color = null;
        $this->pattern = null;
        $this->gsm = null;
        $this->width = null;
        $this->cost = null;
        $this->price = null;
        $this->uom = null;
        $this->active = true;
    }
}
