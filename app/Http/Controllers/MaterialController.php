<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    private function rules(): array
    {
        return [
            'title'   => ['required', 'string', 'max:120'],
            'content' => ['required', 'string', 'max:2000'],
        ];
    }

    /** Judul yang bisa dipilih: judul PDF yang sudah diunggah (plus judul lama saat mengubah). */
    private function titles(?string $current = null): array
    {
        $titles = Document::orderBy('title')->pluck('title')->unique()->values()->all();

        if ($current && ! in_array($current, $titles, true)) {
            array_unshift($titles, $current);
        }

        return $titles;
    }

    public function index()
    {
        return view('dosen.materials.index', ['materials' => Material::latest()->get()]);
    }

    public function create()
    {
        return view('dosen.materials.form', ['material' => new Material(), 'titles' => $this->titles()]);
    }

    public function store(Request $request)
    {
        // topic tetap diisi kosong karena kolomnya wajib ada di database
        Material::create($request->validate($this->rules()) + ['topic' => '']);

        return redirect()->route('dosen.materials.index')->with('status', 'Materi ditambahkan.');
    }

    public function edit(Material $material)
    {
        return view('dosen.materials.form', ['material' => $material, 'titles' => $this->titles($material->title)]);
    }

    public function update(Request $request, Material $material)
    {
        $material->update($request->validate($this->rules()));

        return redirect()->route('dosen.materials.index')->with('status', 'Materi diperbarui.');
    }

    public function destroy(Material $material)
    {
        $material->delete();

        return redirect()->route('dosen.materials.index')->with('status', 'Materi dihapus.');
    }
}