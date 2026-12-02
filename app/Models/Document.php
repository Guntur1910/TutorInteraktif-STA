<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Metadata PDF yang diunggah dosen. Pemrosesan isi PDF (ekstraksi, chunking, RAG)
 * dikerjakan komponen backend lain; tabel ini hanya menyimpan data unggahan.
 */
class Document extends Model
{
    protected $fillable = ['title', 'topic', 'original_name', 'path', 'size'];
}