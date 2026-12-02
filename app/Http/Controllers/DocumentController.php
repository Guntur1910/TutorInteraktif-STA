<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index()
    {
        return view('dosen.documents.index', ['documents' => Document::latest()->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'pdf'   => ['required', 'file', 'mimes:pdf', 'max:10240'],   // maks 10 MB
        ]);

        $file = $request->file('pdf');

        Document::create([
            'title'         => $data['title'],
            'original_name' => $file->getClientOriginalName(),
            'path'          => $file->store('dosen-pdf'),   // storage/app/private/dosen-pdf
            'size'          => $file->getSize(),
        ]);

        return redirect()->route('dosen.documents.index')->with('status', 'PDF berhasil diunggah.');
    }

    public function destroy(Document $document)
    {
        Storage::delete($document->path);
        $document->delete();

        return redirect()->route('dosen.documents.index')->with('status', 'Dokumen dihapus.');
    }
}