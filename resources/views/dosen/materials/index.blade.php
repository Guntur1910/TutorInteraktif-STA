@extends('dosen.layout')
@section('title', 'Catatan Manual')
@section('content')
<div class="card">
    <div class="top">
        <h2>Catatan materi manual</h2>
        <a class="btn" href="{{ route('dosen.materials.create') }}">Tambah materi</a>
    </div>

    @if ($materials->isEmpty())
        <p class="muted">Belum ada materi. Tambahkan materi pertama; isinya akan menjadi jawaban tutor saat pertanyaan mahasiswa cocok dengan judul atau isinya.</p>
    @else
        <table>
            <thead>
                <tr><th>Judul</th><th>Isi materi</th><th></th></tr>
            </thead>
            <tbody>
            @foreach ($materials as $m)
                <tr>
                    <td>{{ $m->title }}</td>
                    <td class="muted">{{ \Illuminate\Support\Str::limit($m->content, 90) }}</td>
                    <td class="actions">
                        <a class="btn line" href="{{ route('dosen.materials.edit', $m) }}">Ubah</a>
                        <form method="post" action="{{ route('dosen.materials.destroy', $m) }}"
                              onsubmit="return confirm('Hapus materi ini?')">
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