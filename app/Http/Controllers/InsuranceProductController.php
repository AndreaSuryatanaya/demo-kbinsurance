<?php

namespace App\Http\Controllers;

use App\Models\InsuranceProduct;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InsuranceProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = InsuranceProduct::all();

        return view('insurance-products.index', [
            'products' => $products,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('insurance-products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:30',
                'unique:insurance_products,code',
            ],
            'name' => [
                'required',
                'string',
                'max:150',
            ],
            'category' => [
                'required',
                'string',
                'max:100',
                'in:Motor Vehicle,Property,Marine Cargo,Travel,Personal Accident',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'premium' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999999999.99',
            ],
            'coverage_amount' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999999999.99',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        InsuranceProduct::create($validated);

        return redirect()
            ->route('insurance-products.index')
            ->with('success', 'Insurance product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(InsuranceProduct $insuranceProduct)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(InsuranceProduct $insuranceProduct)
    {
        return view('insurance-products.edit', [
            'product' => $insuranceProduct,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        Request $request,
        InsuranceProduct $insuranceProduct
    ) {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('insurance_products', 'code')
                    ->ignore($insuranceProduct->id),
            ],
            'name' => [
                'required',
                'string',
                'max:150',
            ],
            'category' => [
                'required',
                'string',
                'max:100',
                'in:Motor Vehicle,Property,Marine Cargo,Travel,Personal Accident',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'premium' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999999999.99',
            ],
            'coverage_amount' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999999999.99',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        $insuranceProduct->update($validated);

        return redirect()
            ->route('insurance-products.index')
            ->with('success', 'Insurance product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(InsuranceProduct $insuranceProduct)
    {
        $insuranceProduct->delete();

        return redirect()
            ->route('insurance-products.index')
            ->with('success', 'Insurance product deleted successfully.');
    }
}
