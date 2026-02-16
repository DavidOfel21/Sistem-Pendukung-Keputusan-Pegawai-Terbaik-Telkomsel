<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'departemen'];

    public function nilais()
    {
        return $this->hasMany(Nilai::class);
    }

    /** Pastikan pegawai punya 10 baris kriteria (jika belum, dibuat) */
    public function ensureDefaultNilai(): void
    {
        $existing = $this->nilais()->pluck('kriteria')->toArray();
        foreach (Nilai::daftarKriteria() as $k)
        {
            if (!in_array($k, $existing)) {
                $n = $this->nilais()->create([
                    'kriteria'  => $k,
                    'transaksi' => 0,
                    'score'     => 0,
                ]);
                $n->hitungScore(); // set score awal dari transaksi 0
            }
        }
    }

    /** Hitung total WSM = Σ (bobot[k] * score[k]) */
    public function totalScore(): float
    {
        $bobot = Nilai::bobot();
        $total = 0.0;
        foreach ($this->nilais as $n) {
            $w = $bobot[$n->kriteria] ?? 0;
            $total += $w * (float) $n->score;
        }
        return $total;
    }

    public function totalScorePercent()
    {
        // hitung score mentah (tanpa bobot WSM)
        $totalScore = $this->nilais->sum('score'); 

        // hitung maksimal (jumlah skor maksimal tiap kriteria, misal 100)
        $maxScore = 100; 

        return $maxScore > 0 ? ($totalScore / $maxScore) * 100 : 0;
    }

}
