<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Product;
use App\Models\SellBackRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SellBackController extends Controller
{
    public function show(): View
    {
        $branches = Branch::query()
            ->orderBy('name')
            ->pluck('name');

        $products = Product::query()
            ->visibleOnStore()
            ->orderBy('name')
            ->limit(150)
            ->pluck('name');

        return view('store.sell-back', [
            'branches' => $branches,
            'products' => $products,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:2000'],
            'product_info' => ['required', 'string', 'max:2000'],
            'bill_number' => ['nullable', 'string', 'max:100'],
            'bill_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'branch' => ['required', 'string', 'max:150'],
            'purchase_date' => ['required', 'date', 'before_or_equal:today'],
            'new_product_choice' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $billPath = null;
        if ($request->hasFile('bill_file')) {
            $file = $request->file('bill_file');
            $dir = public_path('uploads/sell-back-bills');
            if (! File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: 'bin');
            $filename = 'bill_'.now()->format('YmdHis').'_'.Str::random(6).'.'.$ext;
            $file->move($dir, $filename);
            $billPath = 'uploads/sell-back-bills/'.$filename;
        }

        $ref = 'SB-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));

        SellBackRequest::create([
            'reference_code' => $ref,
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'product_info' => $validated['product_info'],
            'bill_number' => $validated['bill_number'] ?? null,
            'bill_file_path' => $billPath,
            'branch' => $validated['branch'],
            'purchase_date' => $validated['purchase_date'],
            'new_product_choice' => $validated['new_product_choice'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('store.sell-back')
            ->with('success', "Your Sell Back request ({$ref}) has been submitted. Our GODWIN team will contact you shortly.");
    }
}
