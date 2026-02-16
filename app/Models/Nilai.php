<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;

    protected $fillable = ['kriteria', 'transaksi', 'score', 'pegawai_id'];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }

    /** Daftar kriteria final (gabungan Indihome + Mobile) */
    public static function daftarKriteria(): array
    {
        return [
            'PSB Telkom',
            'Cabutan',
            'Healthy Croselling',
            'Revenue Telkomsel',
            'PSB Telkomsel',
            'Orbit',
            'TNPS',
            'Retensi Halo',
            'Retensi Indihome',
            'Produktivity',
        ];
    }

    /** Bobot WSM (total = 100%) */
    public static function bobot(): array
    {
        return [
            'PSB Telkom'        => 0.15,
            'Cabutan'           => 0.10,
            'Healthy Croselling'=> 0.05,
            'Revenue Telkomsel' => 0.10,
            'PSB Telkomsel'     => 0.15,
            'Orbit'             => 0.10,
            'TNPS'              => 0.10,
            'Retensi Halo'      => 0.05,
            'Retensi Indihome'  => 0.05,
            'Produktivity'      => 0.15,
        ];
    }

    /** Hitung score otomatis berdasarkan transaksi (rumus dari Excel) */
    public function hitungScore(): void
    {
        $t = $this->transaksi;
        switch ($this->kriteria) {

            case 'PSB Telkom':
                // =IF(B5>=3,15,IF(B5>=2,10,IF(B5>=1,5,3)))
                $this->score = $t >= 3 ? 15 : ($t >= 2 ? 10 : ($t >= 1 ? 5 : 3));
                break;

            case 'Cabutan':
                // =IF(D5<=4,10,IF(D5<=6,8,IF(D5=7,6,3)))
                $this->score = $t <= 4 ? 10 : ($t <= 6 ? 8 : ($t == 7 ? 6 : 3));
                break;

            case 'Healthy Croselling':
                // =IF(F5>=30,5,IF(F5>=25,3,IF(F5>=20,2,IF(F5>=1,0,0))))
                $this->score = $t >= 30 ? 5 : ($t >= 25 ? 3 : ($t >= 20 ? 2 : ($t >= 1 ? 0 : 0)));
                break;

            case 'Revenue Telkomsel':
                // =IF(H5>=10000000,10,IF(H5>=8000000,8,IF(H5>6000000,6,3)))
                $this->score = $t >= 10000000 ? 10 : ($t >= 8000000 ? 8 : ($t > 6000000 ? 6 : 3));
                break;

            case 'PSB Telkomsel':
                // =IF(J5>=25,15,IF(J5>=20,12,IF(J5>=12,8,3)))
                $this->score = $t >= 25 ? 15 : ($t >= 20 ? 12 : ($t >= 12 ? 8 : 3));
                break;

            case 'Orbit':
                // =IF(L5>=3,10,IF(L5>=2,8,IF(L5<=1,5,IF(L5=0,1,0))))
                $this->score = $t >= 3 ? 10 : ($t >= 2 ? 8 : ($t <= 1 ? 5 : ($t == 0 ? 1 : 0)));
                break;

            case 'TNPS':
                // Excel kamu sempat duplikasi kondisi >=7; kita pakai versi paling wajar:
                // >=7 =>10, >=5 =>6, >=4 =>4, else 1
                $this->score = $t >= 7 ? 10 : ($t >= 5 ? 6 : ($t >= 4 ? 4 : 1));
                break;

            case 'Retensi Halo':
                // =IF(P5>=95%,5,IF(P5>=80%,4,IF(P5>=75%,3,IF(P5>=65%,2,1))))
                $this->score = $t >= 95 ? 5 : ($t >= 80 ? 4 : ($t >= 75 ? 3 : ($t >= 65 ? 2 : 1)));
                break;

            case 'Retensi Indihome':
                // =IF(R5>=70%,5,IF(R5>=60%,3,IF(R5<=40%,2,1)))
                $this->score = $t >= 70 ? 5 : ($t >= 60 ? 3 : ($t <= 40 ? 2 : 1));
                break;

            case 'Produktivity':
                // =IF(T5>=400,15,IF(T5>=350,10,IF(T5<=340,7,1)))
                $this->score = $t >= 400 ? 15 : ($t >= 350 ? 10 : ($t <= 340 ? 7 : 1));
                break;

            default:
                $this->score = 0;
        }

        $this->save();
    }
}
