<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class AdminCategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->get();
        return view('admin.kategori.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:categories,nama_kategori',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => 'required|in:aktif,nonaktif',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah digunakan.',
            'status.required' => 'Status kategori wajib dipilih.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $data = $request->only(['nama_kategori', 'deskripsi', 'status']);

        // PROSES UPLOAD GAMBAR KE public/images/categories
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            // Buat nama unik
            $namaFile = time() . '_' . Str::slug($request->nama_kategori) . '.' . $file->getClientOriginalExtension();
            // Pindahkan ke folder public/images/categories
            $file->move(public_path('images/categories'), $namaFile);
            
            // Simpan HANYA nama filenya saja ke database
            $data['gambar'] = $namaFile; 
        }

        Category::create($data);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'nama_kategori' => [
                'required', 'string', 'max:100',
                Rule::unique('categories', 'nama_kategori')->ignore($category->id_kategori, 'id_kategori'),
            ],
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => 'required|in:aktif,nonaktif',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah digunakan.',
            'status.required' => 'Status kategori wajib dipilih.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $data = $request->only(['nama_kategori', 'deskripsi', 'status']);

        // PROSES UPLOAD GAMBAR BARU
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama dari folder public/jika ada
            if ($category->gambar && File::exists(public_path('images/categories/' . $category->gambar))) {
                File::delete(public_path('images/categories/' . $category->gambar));
            }
            
            $file = $request->file('gambar');
            $namaFile = time() . '_' . Str::slug($request->nama_kategori) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/categories'), $namaFile);
            
            $data['gambar'] = $namaFile;
        }

        $category->update($data);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return redirect()->route('admin.kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh produk.');
        }

        // Hapus file gambar dari folder public sebelum data dihapus
        if ($category->gambar && File::exists(public_path('images/categories/' . $category->gambar))) {
            File::delete(public_path('images/categories/' . $category->gambar));
        }

        $category->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}