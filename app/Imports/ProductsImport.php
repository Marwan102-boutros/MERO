<?php

namespace App\Imports;

use App\Models\products;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;
use Maatwebsite\Excel\Concerns\WithValidation;

class ProductsImport implements
    ToModel,
    WithHeadingRow,
    WithValidation,
    SkipsOnFailure,
    WithChunkReading,
    WithBatchInserts,
    WithUpserts
{
    use SkipsFailures;

    /**
     * Convert each spreadsheet row into a product model.
     */
    public function model(array $row)
    {
        return new products([
            'sku' => trim($row['sku']),
            'title' => trim($row['title']),
            'desc' => $row['description'] ?? null,
            'image' => $row['image'] ?? null,
            'catagory' => $row['category'] ?? null,
            'quan' => $row['quantity'] ?? 0,
            'price' => $row['price'] ?? 0,
            'discount' => $row['discount'] ?? null,
        ]);
    }

    /**
     * Use SKU to create new products or update existing products.
     */
    public function uniqueBy()
    {
        return 'sku';
    }

    /**
     * Validate every imported row.
     */
    public function rules(): array
    {
        return [
            '*.sku' => [
                'required',
                'string',
                'max:255',
            ],

            '*.title' => [
                'required',
                'string',
                'max:255',
            ],

            '*.description' => [
                'nullable',
                'string',
            ],

            '*.image' => [
                'nullable',
                'string',
                'max:255',
            ],

            '*.category' => [
                'nullable',
                'string',
                'max:255',
            ],

            '*.quantity' => [
                'required',
                'integer',
                'min:0',
            ],

            '*.price' => [
                'required',
                'numeric',
                'min:0',
            ],

            '*.discount' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100',
            ],
        ];
    }

    /**
     * Insert products in batches for better performance.
     */
    public function batchSize(): int
    {
        return 500;
    }

    /**
     * Read large files in chunks to reduce memory usage.
     */
    public function chunkSize(): int
    {
        return 500;
    }
}