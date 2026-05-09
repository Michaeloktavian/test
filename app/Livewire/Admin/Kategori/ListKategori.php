<?php

namespace App\Livewire\Admin\Kategori;

use App\Models\Kategori;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;
use Livewire\Attributes\On;

class ListKategori extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'trashed', except: false)]
    public bool $showTrashed = false;

    public ?int $kategoriToDelete = null;
    public ?string $kategoriToDeleteName = null;

    public bool $showDeleteModal = false;

    /**
     * Reset pagination saat search berubah.
     */
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingShowTrashed(): void
    {
        $this->resetPage();
    }

    /**
     * Listener: refresh list saat KategoriForm sukses save.
     */
    #[On('kategori-saved')]
    public function refreshList(): void
    {
        // Cukup re-render, query akan diulang.
    }

    /**
     * Buka modal konfirmasi delete.
     */
    public function confirmDelete(int $id): void
    {
        $kategori = Kategori::findOrFail($id);
        $this->kategoriToDelete = $kategori->id;
        $this->kategoriToDeleteName = $kategori->nama;
        $this->showDeleteModal = true;
    }

    public function cancelDelete(): void
    {
        $this->reset(['kategoriToDelete', 'kategoriToDeleteName', 'showDeleteModal']);
    }

    /**
     * Eksekusi soft delete.
     */
    public function delete(): void
    {
        if (! $this->kategoriToDelete) return;

        $kategori = Kategori::findOrFail($this->kategoriToDelete);
        $kategori->delete();

        $this->cancelDelete();
        session()->flash('success', "Kategori \"{$kategori->nama}\" berhasil dihapus.");
    }

    /**
     * Restore kategori yang sudah di-soft-delete.
     */
    public function restore(int $id): void
    {
        $kategori = Kategori::onlyTrashed()->findOrFail($id);
        $kategori->restore();

        session()->flash('success', "Kategori \"{$kategori->nama}\" berhasil dikembalikan.");
    }

    /**
     * Force delete (permanent).
     */
    public function forceDelete(int $id): void
    {
        $kategori = Kategori::onlyTrashed()->findOrFail($id);
        $nama = $kategori->nama;
        $kategori->forceDelete();

        session()->flash('success', "Kategori \"{$nama}\" telah dihapus permanen.");
    }

    public function render()
    {
        $query = $this->showTrashed
            ? Kategori::onlyTrashed()
            : Kategori::query();

        if ($this->search !== '') {
            $query->where(function ($q) {
                $q->where('nama', 'like', "%{$this->search}%")
                  ->orWhere('deskripsi', 'like', "%{$this->search}%");
            });
        }

        $kategoris = $query->latest('id')->paginate(10);

        return view('livewire.admin.kategori.list-kategori', [
            'kategoris' => $kategoris,
        ])->layout('layouts.admin');
    }
}
