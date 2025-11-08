<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Product::select(
            'id',
            'code',
            'name',
            'type',
            'color',
            'pattern',
            'gsm',
            'width',
            'cost',
            'price',
            'uom',
            'active',
        )->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Kode',
            'Nama Produk',
            'Jenis',
            'Warna',
            'Motif',
            'GSM',
            'Lebar',
            'Biaya',
            'Harga',
            'Satuan',
            'Aktif',
        ];
    }
}
