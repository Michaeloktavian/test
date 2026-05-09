<div x-data="{ show: @entangle('showModal') }"
     x-show="show"
     x-cloak
     x-transition.opacity
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
    <div x-show="show"
         x-transition
         @keydown.escape.window="$wire.closeModal()"
         @click.outside="$wire.closeModal()"
         class="bg-white rounded-xl shadow-2xl max-w-lg w-full">
        <!-- Header Modal -->
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h3 class="text-xl font-display font-bold text-photo-dark">
                {{ $kategoriId ? 'Edit Kategori' : 'Tambah Kategori Baru' }}
            </h3>
            <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Body Form -->
        <form wire:submit="save" class="p-6 space-y-4">
            <!-- Nama -->
            <div>
                <label for="nama" class="block text-sm font-semibold text-photo-dark mb-1.5">
                    Nama Kategori <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    id="nama"
                    wire:model="nama"
                    placeholder="contoh: Wedding Package"
                    autofocus
                    class="w-full px-4 py-2.5 border @error('nama') border-red-400 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-photo-orange focus:border-transparent transition"
                />
                @error('nama')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1">Slug akan otomatis dibuat dari nama (3–100 karakter).</p>
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="deskripsi" class="block text-sm font-semibold text-photo-dark mb-1.5">
                    Deskripsi <span class="text-gray-400 text-xs font-normal">(opsional)</span>
                </label>
                <textarea
                    id="deskripsi"
                    wire:model="deskripsi"
                    rows="3"
                    placeholder="Deskripsi singkat kategori ini..."
                    class="w-full px-4 py-2.5 border @error('deskripsi') border-red-400 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-photo-orange focus:border-transparent transition resize-none"
                ></textarea>
                @error('deskripsi')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-1 text-right">{{ strlen($deskripsi) }}/500 karakter</p>
            </div>

            <!-- Footer -->
            <div class="pt-4 flex items-center justify-end gap-2 border-t border-gray-200">
                <button type="button" wire:click="closeModal"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                    Batal
                </button>
                <button type="submit"
                        wire:loading.attr="disabled"
                        wire:target="save"
                        class="inline-flex items-center gap-2 px-5 py-2 text-sm font-semibold text-white bg-photo-orange hover:bg-photo-orange/90 rounded-lg shadow-sm transition disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg wire:loading wire:target="save" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25"></circle>
                        <path fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" class="opacity-75"></path>
                    </svg>
                    {{ $kategoriId ? 'Simpan Perubahan' : 'Tambah Kategori' }}
                </button>
            </div>
        </form>
    </div>
</div>
