@section('title', 'Produk')

<div>

    {{-- ✅ HEADER + BREADCRUMB --}}
    <div class="mb-4">
        <h5 class="text-lg font-bold">Produk</h5>

        <ul class="flex text-sm text-gray-500 space-x-2">
            <li>Home</li>
            <li>/</li>
            <li>Produk</li>
        </ul>
    </div>

    {{-- ✅ Search + Filter + Create --}}
    <div class="flex justify-between mb-3">

        <div class="flex gap-2">
            <input type="text" wire:model.live="search" placeholder="Cari produk..." class="border p-2 rounded">

            <select wire:model.live="filterType" class="border p-2 rounded">
                <option value="">Semua Tipe</option>
                @foreach($types as $t)
                    <option value="{{ $t }}">{{ ucfirst($t) }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-2">
            <a href="{{ url('/products/export') }}" class="btn btn-success px-3 py-2">
                Download Excel
            </a>

            <button wire:click="create" class="btn btn-primary px-3 py-2">
                Tambah
            </button>
        </div>

    </div>

    {{-- ✅ Table --}}
    <table class="w-full border">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-2 border">Kode</th>
                <th class="p-2 border">Nama</th>
                <th class="p-2 border">Tipe</th>
                <th class="p-2 border">Warna</th>
                <th class="p-2 border">Motif</th>
                <th class="p-2 border">GSM</th>
                <th class="p-2 border">Lebar</th>
                <th class="p-2 border">Harga Pokok</th>
                <th class="p-2 border">Harga Jual</th>
                <th class="p-2 border">UOM</th>
                <th class="p-2 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $p)
                <tr>
                    <td class="border p-2">{{ $p->code }}</td>
                    <td class="border p-2">{{ $p->name }}</td>
                    <td class="border p-2">{{ $p->type }}</td>
                    <td class="border p-2">{{ $p->color }}</td>
                    <td class="border p-2">{{ $p->pattern }}</td>
                    <td class="border p-2">{{ $p->gsm }}</td>
                    <td class="border p-2">{{ $p->width }}</td>
                    <td class="border p-2">{{ $p->cost }}</td>
                    <td class="border p-2">{{ $p->price }}</td>
                    <td class="border p-2">{{ $p->uom }}</td>

                    <td class="border p-2">
                        <button wire:click="edit({{ $p->id }})" class="text-blue-500">Edit</button>
                        <button
                            wire:click="deleteConfirm({{ $p->id }})"
                            wire:loading.attr="disabled"
                            wire:target="delete({{ $p->id }})"
                            class="text-red-500 ml-2"
                        >
                            Hapus
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="text-center p-2">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-2">
        {{ $products->links() }}
    </div>

    {{-- ✅ Modal --}}
    @if($openForm)
<div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
    <div class="bg-white rounded-lg shadow-lg p-4"
         style="width: 24rem !important; max-height: 90vh; overflow-y: auto;">

        <h2 class="text-lg font-bold mb-3">
            {{ $isEdit ? 'Edit Produk' : 'Tambah Produk' }}
        </h2>

        <div class="flex flex-col gap-2">
            <input wire:model="code" placeholder="Kode" class="w-full border p-2 rounded" readonly>
            <input wire:model="name" placeholder="Nama" class="w-full border p-2 rounded">
            <input wire:model="type" placeholder="Tipe" class="w-full border p-2 rounded">
            <input wire:model="color" placeholder="Warna" class="w-full border p-2 rounded">
            <input wire:model="pattern" placeholder="Motif" class="w-full border p-2 rounded">
            <input wire:model="gsm" placeholder="GSM" class="w-full border p-2 rounded">
            <input wire:model="width" placeholder="Lebar" class="w-full border p-2 rounded">
            <input wire:model="cost" placeholder="Harga Pokok" class="w-full border p-2 rounded">
            <input wire:model="price" placeholder="Harga Jual" class="w-full border p-2 rounded">
            <input wire:model="uom" placeholder="UOM" class="w-full border p-2 rounded">
        </div>

        <div class="flex justify-end gap-2 mt-3">
            <button wire:click="$set('openForm', false)" class="px-3 py-1 border rounded">Batal</button>
            @if($isEdit)
                <button wire:click="update" class="px-3 py-1 rounded bg-green-500 text-white">Update</button>
            @else
                <button wire:click="store" class="px-3 py-1 rounded bg-blue-500 text-white">Simpan</button>
            @endif
        </div>

    </div>
</div>
@endif







</div>

@push('scripts')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
window.addEventListener('swal:confirm', event => {
    Swal.fire({
        title: event.detail.title,
        text: event.detail.text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            @this.call('delete', event.detail.id)
        }
    })
});

window.addEventListener('swal:success', event => {
    Swal.fire({
        title: event.detail.title,
        text: event.detail.text,
        icon: 'success',
        timer: 2000,
        showConfirmButton: false
    });
});
</script>
@endpush
