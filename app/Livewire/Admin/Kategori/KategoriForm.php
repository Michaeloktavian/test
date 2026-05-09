<?php

namespace App\Livewire\Admin\Kategori;

use App\Models\Kategori;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Illuminate\Validation\Rule;

class KategoriForm extends Component
{
    public bool $showModal = false;
    public ?int $kategoriId = null;

    public string $nama = '';
    public string $deskripsi = '';

    /**
     * Validasi rules — dynamic berdasarkan create/edit.
     */
    protected function rules(): array
    {
        return [
            'nama' => [
                'required',
                'string',
                'min:3',
                'max:100',
                Rule::unique('kategori', 'nama')->ignore($this->kategoriId),
            ],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Pesan validasi custom Bahasa Indonesia.
     */
    protected function messages(): array
    {
        return [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.min' => 'Nama kategori minimal 3 karakter.',
            'nama.max' => 'Nama kategori maksimal 100 karakter.',
            'nama.unique' => 'Nama kategori sudah digunakan. Pilih nama lain.',
            'deskripsi.max' => 'Deskripsi maksimal 500 karakter.',
        ];
    }

    /**
     * Listener: buka modal (untuk create atau edit).
     */
    #[On('open-kategori-form')]
    public function openModal(?int $id = null): void
    {
        $this->resetValidation();
        $this->resetExcept('showModal');

        if ($id) {
            $kategori = Kategori::findOrFail($id);
            $this->kategoriId = $kategori->id;
            $this->nama = $kategori->nama;
            $this->deskripsi = $kategori->deskripsi ?? '';
        }

        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->reset();
        $this->resetValidation();
    }

    /**
     * Save (create atau update).
     */
    public function save(): void
    {
        $validated = $this->validate();

        if ($this->kategoriId) {
            $kategori = Kategori::findOrFail($this->kategoriId);
            $kategori->update($validated);
            session()->flash('success', "Kategori \"{$kategori->nama}\" berhasil diperbarui.");
        } else {
            $kategori = Kategori::create($validated);
            session()->flash('success', "Kategori \"{$kategori->nama}\" berhasil ditambahkan.");
        }

        $this->dispatch('kategori-saved');
        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.admin.kategori.kategori-form');
    }
}
