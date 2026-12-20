<?php

namespace App\Exports;

use App\Models\products;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductsExport implements
    FromCollection,
    WithHeadings
{
    public function collection()
    {
        return products::select(
            'sku',
            'title',
            'desc',
            'image',
            'catagory',
            'quan',
            'price',
            'discount'
        )->get();
    }

    public function headings(): array
    {
        return [
            'sku',
            'title',
            'description',
            'image',
            'category',
            'quantity',
            'price',
            'discount',
        ];
    }
}