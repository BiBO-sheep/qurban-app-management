<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Hewan;
use App\Models\Mudhohi;
use App\Models\Mustahiq;
use App\Models\QurbanPeriod;

class Dashboard extends Component
{
    public $tahunAktif;
    public $totalSapi = 0;
    public $totalKambing = 0;
    public $totalMudhohi = 0;
    public $totalMustahiq = 0;
    public $persentaseDistribusi = 0;
    public $aktivitasTerkini = [];

    public function mount()
    {
        // Cari wadah tahun qurban yang sedang aktif (misal: 1446 H)
        $this->tahunAktif = QurbanPeriod::where('is_active', true)->first();

        // Jika sudah ada tahun yang di-setting aktif, hitung data aslinya
        if ($this->tahunAktif) {
            $periodId = $this->tahunAktif->id;

            $this->totalSapi = Hewan::where('qurban_period_id', $periodId)->where('jenis', 'Sapi')->count();
            $this->totalKambing = Hewan::where('qurban_period_id', $periodId)->where('jenis', 'Kambing')->count();
            $this->totalMudhohi = Mudhohi::where('qurban_period_id', $periodId)->count();
            $this->totalMustahiq = Mustahiq::where('qurban_period_id', $periodId)->count();

            // Kalkulasi grafik persentase distribusi daging
            $mustahiqSudahAmbil = Mustahiq::where('qurban_period_id', $periodId)
                ->where('status_pengambilan', 'Sudah')
                ->count();

            if ($this->totalMustahiq > 0) {
                $this->persentaseDistribusi = round(($mustahiqSudahAmbil / $this->totalMustahiq) * 100);
            }

            // Tarik 4 data hewan terakhir yang statusnya berubah
            $this->aktivitasTerkini = Hewan::where('qurban_period_id', $periodId)
                ->orderBy('updated_at', 'desc')
                ->take(4)
                ->get();
        }
    }

    public function render()
    {
        return view('livewire.dashboard');
    }
}
