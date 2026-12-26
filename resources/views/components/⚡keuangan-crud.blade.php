<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Keuangan;
use Carbon\Carbon;

class KeuanganCrud extends Component
{
    public $cabang;
    public $records;
    public $recordId;
    public $tanggal;
    public $pemasukan = 0;
    public $pengeluaran = 0;
    public $memo;
    public $showModal = false;
    public $isEdit = false;
    public $filterBulan;
    public $filterTahun;

    public $totalPemasukan = 0;
    public $totalPengeluaran = 0;
    public $totalLaba = 0;

    public function mount($cabang)
    {
        $this->cabang = $cabang;
        $this->tanggal = Carbon::today()->format('Y-m-d');
        $this->filterBulan = Carbon::today()->month;
        $this->filterTahun = Carbon::today()->year;
        $this->loadRecords();
    }

    public function loadRecords()
    {
        $this->records = Keuangan::where('cabang', $this->cabang)
            ->whereMonth('tanggal', $this->filterBulan)
            ->whereYear('tanggal', $this->filterTahun)
            ->orderBy('tanggal', 'desc')
            ->get();

        $this->totalPemasukan = $this->records->sum('pemasukan');
        $this->totalPengeluaran = $this->records->sum('pengeluaran');
        $this->totalLaba = $this->totalPemasukan - $this->totalPengeluaran;
    }

    public function updatedFilterBulan() { $this->loadRecords(); }
    public function updatedFilterTahun() { $this->loadRecords(); }

    public function openModal()
    {
        $this->reset(['recordId', 'pemasukan', 'pengeluaran', 'memo']);
        $this->tanggal = Carbon::today()->format('Y-m-d');
        $this->isEdit = false;
        $this->showModal = true;
    }

    public function edit($id)
    {
        $record = Keuangan::findOrFail($id);
        $this->recordId = $record->id;
        $this->tanggal = $record->tanggal->format('Y-m-d');
        $this->pemasukan = $record->pemasukan;
        $this->pengeluaran = $record->pengeluaran;
        $this->memo = $record->memo;
        $this->isEdit = true;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate([
            'tanggal' => 'required|date',
            'pemasukan' => 'required|numeric|min:0',
            'pengeluaran' => 'required|numeric|min:0',
            'memo' => 'nullable|string',
        ]);

        $data = [
            'cabang' => $this->cabang,
            'tanggal' => $this->tanggal,
            'pemasukan' => $this->pemasukan,
            'pengeluaran' => $this->pengeluaran,
            'memo' => $this->memo,
        ];

        if ($this->isEdit) {
            Keuangan::findOrFail($this->recordId)->update($data);
        } else {
            Keuangan::create($data);
        }

        $this->showModal = false;
        $this->loadRecords();
    }

    public function delete($id)
    {
        Keuangan::findOrFail($id)->delete();
        $this->loadRecords();
    }

    public function render()
    {
        return view('livewire.keuangan-crud');
    }
}