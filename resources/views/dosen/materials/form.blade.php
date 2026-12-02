@extends('dosen.layout')
@section('title', $material->exists ? 'Ubah materi' : 'Tambah materi')
@section('content')
<form method="post" class="card"
      action="{{ $material->exists ? route('dosen.materials.update', $material) : route('dosen.materials.store') }}">
    @csrf
    @if ($material->exists) @method('PUT') @endif

    <div class="top"><h2>{{ $material->exists ? 'Ubah materi' : 'Tambah materi' }}</h2></div>

    <label>Judul materi
        <select name="title" required @disabled(empty($titles))>
            <option value="" disabled @selected(old('title', $material->title) === null)>Pilih dari materi yang sudah diunggah</option>
            @foreach ($titles as $t)
                <option value="{{ $t }}" @selected(old('title', $material->title) === $t)>{{ $t }}</option>
            @endforeach
        </select>
        @if (empty($titles))
            <span class="hint">Belum ada materi PDF. <a href="{{ route('dosen.documents.index') }}">Unggah PDF dulu</a>.</span>
        @endif
    </label>
    @error('title')<p class="err">{{ $message }}</p>@enderror

    <label>Isi materi (jawaban tutor)
        <textarea name="content" maxlength="2000" required>{{ old('content', $material->content) }}</textarea>
        <span class="hint">Teks biasa, maksimal 2000 karakter. Ditampilkan apa adanya di bubble jawaban.</span>
    </label>
    @error('content')<p class="err">{{ $message }}</p>@enderror

    <div class="actions">
        <button type="submit" class="btn" @disabled(empty($titles))>Simpan</button>
        <a class="btn line" href="{{ route('dosen.materials.index') }}">Batal</a>
    </div>
</form>
@endsection