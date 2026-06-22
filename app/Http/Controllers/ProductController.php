<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Imports\ProductsImport;
use App\Exports\ProductsExport;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:2048',
        ], [
            'file.required' => 'Please select a file to upload.',
            'file.mimes' => 'Invalid file type. Please upload an Excel or CSV file (.xlsx, .xls, .csv).',
            'file.max' => 'The file size must be less than 2MB.',
        ]);

        try {
            Excel::import(new ProductsImport, $request->file('file'));
            return redirect()->route('products.index')->with('success', 'Products imported successfully!');
        } catch (\Exception $e) {
            return redirect()->route('products.index')->withErrors(['file' => 'Error importing file: ' . $e->getMessage()]);
        }
    }

    public function export()
    {
        return Excel::download(new ProductsExport, 'products.xlsx');
    }
}
