<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // Skip header rows if they get passed or if required fields are missing
        if (!isset($row['name']) || !isset($row['price']) || !isset($row['quantity'])) {
            return null;
        }

        return new Product([
            'name'        => $row['name'],
            'description' => $row['description'] ?? null,
            'price'       => (float) $row['price'],
            'quantity'    => (int) $row['quantity'],
        ]);
    }
}
