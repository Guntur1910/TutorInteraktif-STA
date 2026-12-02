@extends('dosen.layout')
@section('title', 'Dokumen PDF')
@section('content')
<form method="post" action="{{ route('dosen.documents.store') }}" enctype="multipart/form-data" class="card"
      onsubmit="const b = this.querySelector('button'); b.disabled = true; b.textContent = 'Mengunggah…';">
    @csrf
    <div class="top"><h2>Unggah materi PDF</h2></div>

    <label>Judul materi
        <input name="title" value="{{ old('title') }}" maxlength="120" required>
    </label>
    @error('title')<p class="err">{{ $message }}</p>@enderror

    <label>File PDF
        <input type="file" name="pdf" accept="application/pdf" required>
        <span class="hint">Format PDF, maksimal 10 MB.</span>
    </label>
    @error('pdf')<p class="err">{{ $message }}</p>@enderror

    <button type="submit" class="btn">Unggah</button>
</form>

<div class="card" style="margin-top: 22px">
    <div class="top"><h2>Dokumen terunggah</h2></div>

    @if ($documents->isEmpty())
        <p class="muted">Belum ada dokumen. Unggah PDF pertama di atas.</p>
    @else
        <table>
            <thead>
                <tr><th>Judul</th><th>File</th><th>Ukuran</th><th>Diunggah</th><th></th></tr>
            </thead>
            <tbody>
            @foreach ($documents as $d)
                <tr>
                    <td>{{ $d->title }}</td>
                    <td class="muted">{{ \Illuminate\Support\Str::limit($d->original_name, 28) }}</td>
                    <td>{{ number_format($d->size / 1024, 0, ',', '.') }} KB</td>
                    <td class="muted">{{ $d->created_at->format('d M Y') }}</td>
                    <td>
                        <form method="post" action="{{ route('dosen.documents.destroy', $d) }}"
                              onsubmit="return confirm('Hapus dokumen ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection