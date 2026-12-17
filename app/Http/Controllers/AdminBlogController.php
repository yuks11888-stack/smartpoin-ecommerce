<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class AdminBlogController extends Controller
{
     public function index()
    {
        $blogs = Blog::latest()->get();
        return view('admin.blogs', compact('blogs'));
    }

    public function create()
    {
        return view('admin.blog-create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'judul'    => 'required|min:5',
            'kategori' => 'required',
            'isi'      => 'required',
            'gambar'   => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'judul.required'    => 'Judul wajib diisi',
            'judul.min'         => 'Judul minimal 5 karakter',
            'kategori.required' => 'Kategori wajib dipilih',
            'isi.required'      => 'Isi artikel wajib diisi',
            'gambar.required'   => 'Gambar wajib diunggah',
            'gambar.image'      => 'File harus berupa gambar',
            'gambar.max'        => 'Ukuran gambar maksimal 2 MB',
        ]);

        $gambar = $request->file('gambar');
        $namaGambar = $gambar->hashName();
        $gambar->storeAs('blog', $namaGambar, 'public');

        Blog::create([
            'judul'    => $request->judul,
            'kategori' => $request->kategori,
            'isi'      => $request->isi,
            'gambar'   => $namaGambar,
        ]);

        return redirect()->route('AdminBlogs')->with(['sukses' => 'Data Berhasil Ditambahkan']);
    }

    public function show($id)
    {
        $blog = Blog::findOrFail($id);
        return view('admin.blog-details', compact('blog'));
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        return view('admin.blog-edit', compact('blog'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'judul'    => 'required|min:5',
            'kategori' => 'required',
            'isi'      => 'required',
            'gambar'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'judul.required'    => 'Judul wajib diisi',
            'judul.min'         => 'Judul minimal 5 karakter',
            'kategori.required' => 'Kategori wajib dipilih',
            'isi.required'      => 'Isi artikel wajib diisi',
            'gambar.image'      => 'File harus berupa gambar',
            'gambar.max'        => 'Ukuran gambar maksimal 2 MB',
        ]);

        $blog = Blog::findOrFail($id);

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $namaGambar = $gambar->hashName();
            $gambar->storeAs('blog', $namaGambar, 'public');

            Storage::disk('public')->delete('blog/' . $blog->gambar);

            $blog->update([
                'judul'    => $request->judul,
                'kategori' => $request->kategori,
                'isi'      => $request->isi,
                'gambar'   => $namaGambar,
            ]);
        } else {
            $blog->update([
                'judul'    => $request->judul,
                'kategori' => $request->kategori,
                'isi'      => $request->isi,
            ]);
        }

        return redirect()->route('AdminBlogs')->with(['sukses' => 'Data Berhasil Diubah']);
    }

    public function destroy($id): RedirectResponse
    {
        $blog = Blog::findOrFail($id);

        Storage::disk('public')->delete('blog/' . $blog->gambar);
        $blog->delete();

        return redirect()->route('AdminBlogs')->with(['sukses' => 'Data Berhasil Dihapus']);
    }
}
