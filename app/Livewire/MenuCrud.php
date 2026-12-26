<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Menu;
use Illuminate\Support\Facades\Storage;

class MenuCrud extends Component
{
    use WithFileUploads;

    public $cabang;
    public $menus;
    public $menuId;
    public $nama, $harga, $deskripsi, $status = 'tersedia', $unggulan = false;
    public $foto;
    public $fotoLama;
    public $showModal = false;
    public $isEdit = false;
    public $search = '';
    public $filterStatus = '';

    public function mount($cabang)
    {
        $this->cabang = $cabang;
        $this->loadMenus();
    }

    public function loadMenus()
    {
        $this->menus = Menu::where('cabang', $this->cabang)
            ->when($this->search, fn($q) => $q->where('nama', 'like', '%' . $this->search . '%'))
            ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
            ->latest()
            ->get();
    }

    public function updatedSearch() { $this->loadMenus(); }
    public function updatedFilterStatus() { $this->loadMenus(); }

    public function openModal()
    {
        $this->reset(['menuId', 'nama', 'harga', 'deskripsi', 'status', 'unggulan', 'foto', 'fotoLama']);
        $this->status = 'tersedia';
        $this->isEdit = false;
        $this->showModal = true;
    }

    public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        $this->menuId    = $menu->id;
        $this->nama      = $menu->nama;
        $this->harga     = $menu->harga;
        $this->deskripsi = $menu->deskripsi;
        $this->status    = $menu->status;
        $this->unggulan  = $menu->unggulan;
        $this->fotoLama  = $menu->foto;
        $this->isEdit    = true;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate([
            'nama'      => 'required|string|max:255',
            'harga'     => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'status'    => 'required|in:tersedia,habis',
            // Fix: hapus ternary mubazir, tambah mimes untuk keamanan format
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $fotoPath = $this->fotoLama;

        if ($this->foto) {
            // Fix: hapus file lama dari storage sebelum simpan yang baru
            // agar tidak numpuk file orphan di storage/app/public/menus/
            if ($this->fotoLama && Storage::disk('public')->exists($this->fotoLama)) {
                Storage::disk('public')->delete($this->fotoLama);
            }
            $fotoPath = $this->foto->store('menus', 'public');
        }

        $data = [
            'cabang'   => $this->cabang,
            'nama'     => $this->nama,
            'harga'    => $this->harga,
            'deskripsi'=> $this->deskripsi,
            'status'   => $this->status,
            'unggulan' => $this->unggulan,
            'foto'     => $fotoPath,
        ];

        if ($this->isEdit) {
            Menu::findOrFail($this->menuId)->update($data);
        } else {
            Menu::create($data);
        }

        $this->showModal = false;
        $this->loadMenus();
    }

    public function delete($id)
    {
        $menu = Menu::findOrFail($id);

        // Fix: hapus file foto saat menu dihapus
        if ($menu->foto && Storage::disk('public')->exists($menu->foto)) {
            Storage::disk('public')->delete($menu->foto);
        }

        $menu->delete();
        $this->loadMenus();
    }

    public function render()
    {
        return view('livewire.menu-crud');
    }
}