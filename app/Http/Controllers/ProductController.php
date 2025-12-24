<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', '%' . $search . '%')
                    ->orWhere('product_description', 'like', '%' . $search . '%')
                    ->orWhereHas('category', function ($q2) use ($search) {
                        $q2->where('category_name', 'like', '%' . $search . '%');
                    });
            });
        }

        $sortField = $request->get('sort_by', 'product_code');
        $sortOrder = $request->get('sort_order', 'asc');

        $allowedSortFields = ['product_code', 'product_name', 'product_price', 'product_stock', 'product_expire', 'category_name'];

        // Cek apakah sort field valid
        if (in_array($sortField, $allowedSortFields)) {
            if ($sortField === 'category_name') {
                // Custom sorting dengan join
                $query->leftJoin('categories', 'products.category_id', '=', 'categories.category_id')
                    ->orderBy('categories.category_name', $sortOrder)
                    ->select('products.*'); // penting untuk ambil hanya kolom product
            } else {
                $query->orderBy($sortField, $sortOrder);
            }
        }

        $products = $query->get();

        return view('admin.products.index', [
            'products' => $products,
            'sortField' => $sortField,
            'sortOrder' => $sortOrder,
        ]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();

        return view('admin.products.create', ['categories' => $categories]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // dd($request->all());

            $request->validate([
                'category_id' => 'required|exists:categories,category_id',
                'product_name' => 'required|string|max:255',
                'product_image' => 'nullable|file|image|mimes:jpg,png,jpeg,pdf|max:2048',
                'product_price' => 'required|numeric|min:0',
                'product_description' => 'required|string|max:1048',
                'product_stock' => 'required|numeric|min:0',
                'product_expire' => 'required|date',
                'availability_status' => ['required', Rule::in(['Tersedia', 'Habis', 'Pre-Order'])],
            ]);

            if ($request->hasFile('product_image')) {
                $image = $request->file('product_image');
                $imageName = time() . '.' . $image->getClientOriginalName();
                $image->move(public_path('images/products'), $imageName);
            } else {
                $imageName = null;
            }

            Product::create([
                'category_id' => $request->category_id,
                'product_name' => $request->product_name,
                'product_image' => $imageName,
                'product_price' => $request->product_price,
                'product_description' => $request->product_description,
                'product_stock' => $request->product_stock,
                'product_expire' => $request->product_expire,
                'availability_status' => $request->availability_status
            ]);

            return redirect()->route('products.index')->with('success', 'Product has been created successfully.');
        } catch (\Exception $e) {
            Log::error('Error storing product: ' . $e->getMessage(), [
                'request' => $request->all(),
            ]);
            return back()->withInput()->with('error', 'Something went wrong.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        try {
            $validatedData = $request->validate([
                'category_id' => 'nullable|exists:categories,category_id',
                'product_name' => 'required|string|max:255',
                'product_image' => 'nullable|file|image|mimes:jpg,png,jpeg,pdf|max:2048',
                'product_price' => 'required|numeric|min:0',
                'product_description' => 'required|string|max:1048',
                'product_stock' => 'required|numeric|min:0',
                'product_expire' => 'required|date',
                'availability_status' => ['required', Rule::in(['Tersedia', 'Habis', 'Pre-Order'])],
            ], [
                'category_id.exists' => 'Kategori tidak ditemukan atau telah dihapus.',
            ]);

            $imageName = $product->product_image;

            // Cek dan upload gambar baru jika ada
            if ($request->hasFile('product_image') && $request->file('product_image')->isValid()) {
                // Hapus gambar lama jika ada
                $oldPath = public_path('images/products/' . $product->product_image);
                if (!empty($product->product_image) && file_exists($oldPath)) {
                    unlink($oldPath);
                }

                $image = $request->file('product_image');
                $imageName = uniqid() . '_' . $image->getClientOriginalName();
                $image->move(public_path('images/products/'), $imageName);
            }

            // Debug log sebelum update
            Log::info('Updating product ID ' . $product->id, $validatedData);

            $product->update([
                'category_id' => $validatedData['category_id'] ?? null,
                'product_name' => $validatedData['product_name'],
                'product_image' => $imageName,
                'product_price' => $validatedData['product_price'],
                'product_description' => $validatedData['product_description'],
                'product_stock' => $validatedData['product_stock'],
                'product_expire' => $validatedData['product_expire'],
                'availability_status' => $validatedData['availability_status'],
            ]);

            return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
        } catch (\Exception $e) {
            Log::error('Error updating product: ' . $e->getMessage(), [
                'exception' => $e,
                'request' => $request->all()
            ]);
            return back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui produk.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product data has been successfully deleted.');
    }
}
