<div>
    <!-- Header Halaman -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-display font-bold text-photo-dark">Kelola Kategori</h1>
            <p class="text-gray-500 mt-1">Manajemen kategori layanan Sophia Bridal</p>
        </div>
        <button
            wire:click="$dispatch('open-kategori-form')"
            class="inline-flex items-center gap-2 px-4 py-2.5 bg-photo-orange hover:bg-photo-orange/90 text-white rounded-lg font-semibold shadow-sm transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Kategori
        </button>
    </div>

    <!-- Flash Message -->
    @if (session('success'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show"
             x-transition
             class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-800 rounded-lg flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M5 13l4 4L19 7"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    <!-- Card Container -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <!-- Toolbar: search + filter -->
        <div class="p-5 border-b border-gray-200 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <!-- Search -->
            <div class="relative flex-1 md:max-w-md">
                <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input
                    type="text"
                    wire:model.live.debounce.400ms="search"
                    placeholder="Cari nama atau deskripsi..."
                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-photo-orange focus:border-transparent"
                />
            </div>

            <!-- Filter trashed -->
            <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                <input
                    type="checkbox"
                    wire:model.live="showTrashed"
                    class="rounded border-gray-300 text-photo-orange focus:ring-photo-orange"
                />
                <span class="text-sm text-gray-700">Tampilkan yang dihapus</span>
            </label>
        </div>

        <!-- Tabel -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">#</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Kategori</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Slug</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Deskripsi</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Layanan</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($kategoris as $kategori)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-5 py-4 text-sm text-gray-700">{{ $loop->iteration + ($kategoris->currentPage() - 1) * $kategoris->perPage() }}</td>
                            <td class="px-5 py-4 text-sm font-semibold text-photo-dark">{{ $kategori->nama }}</td>
                            <td class="px-5 py-4 text-xs text-gray-500 font-mono">{{ $kategori->slug }}</td>
                            <td class="px-5 py-4 text-sm text-gray-600 max-w-xs truncate">{{ $kategori->deskripsi ?? '—' }}</td>
                            <td class="px-5 py-4 text-sm text-gray-700">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-photo-cream text-photo-dark text-xs font-medium">
                                    {{ $kategori->layanan()->count() }} layanan
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                @if ($showTrashed)
                                    <div class="inline-flex items-center gap-1">
                                        <button wire:click="restore({{ $kategori->id }})"
                                                class="px-3 py-1.5 text-xs font-medium text-green-700 bg-green-50 hover:bg-green-100 rounded-md transition">
                                            Pulihkan
                                        </button>
                                        <button wire:click="forceDelete({{ $kategori->id }})"
                                                wire:confirm="Hapus permanen kategori ini? Aksi ini tidak dapat dibatalkan."
                                                class="px-3 py-1.5 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded-md transition">
                                            Hapus Permanen
                                        </button>
                                    </div>
                                @else
                                    <div class="inline-flex items-center gap-1">
                                        <button wire:click="$dispatch('open-kategori-form', { id: {{ $kategori->id }} })"
                                                class="px-3 py-1.5 text-xs font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 rounded-md transition">
                                            Edit
                                        </button>
                                        <button wire:click="confirmDelete({{ $kategori->id }})"
                                                class="px-3 py-1.5 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded-md transition">
                                            Hapus
                                        </button>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                    </svg>
                                    <p class="text-sm">Belum ada kategori. Klik <strong>"Tambah Kategori"</strong> untuk membuat yang pertama.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($kategoris->hasPages())
            <div class="px-5 py-4 border-t border-gray-200">
                {{ $kategoris->links() }}
            </div>
        @endif
    </div>

    <!-- Form Modal (Livewire component lain) -->
    <livewire:admin.kategori.kategori-form />

    <!-- Delete Confirmation Modal -->
    <div x-data="{ show: @entangle('showDeleteModal') }"
         x-show="show"
         x-cloak
         x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div x-show="show"
             x-transition
             @click.outside="$wire.cancelDelete()"
             class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6">
            <div class="flex items-start gap-4">
                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-red-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-bold text-photo-dark">Hapus Kategori?</h3>
                    <p class="text-sm text-gray-600 mt-1">
                        Anda akan menghapus kategori <strong>"{{ $kategoriToDeleteName }}"</strong>.
                        Data dapat dipulihkan kembali dari filter "Tampilkan yang dihapus".
                    </p>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-2">
                <button wire:click="cancelDelete"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                    Batal
                </button>
                <button wire:click="delete"
                        class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-lg transition">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>
