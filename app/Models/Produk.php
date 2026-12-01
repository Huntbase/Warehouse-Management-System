<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class Produk extends Model
{
    use Auditable;

    // Stok 1..STOK_MENIPIS dianggap "hampir habis"; di atasnya "aman"; 0 "kosong".
    public const STOK_MENIPIS = 10;

    // inisialisasi table produk
    protected $table = 'produk';

    // inisialisasi primary key di dalam table
    protected $primaryKey = 'barang_id';
    public $incrementing = true;
    protected $keyType = 'int';

    // inisialisasi data yang dapat kita isi
    protected $fillable = ['nama_barang', 'category', 'unit'];

    // inisialisasi data yang tidak dapat kita isi
    // protected $guarded = [''];
}
