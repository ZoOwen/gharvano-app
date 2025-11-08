@section('title', 'Bahan Baku')

<div>


    {{-- ✅ HEADER + BREADCRUMB --}}
    <div class="mb-4">
        <h5 class="text-lg font-bold">Bahan Baku</h5>

        <ul class="flex text-sm text-gray-500 space-x-2">
            <li>Home</li>
            <li>/</li>
            <li>Bahan Baku</li>
        </ul>

</div>
    {{-- Search + Create --}}
    <div class="flex justify-between mb-3">

<div class="flex gap-2">
    <input type="text" wire:model.live="search" placeholder="Cari..." class="border p-2 rounded">

    <select wire:model.live="filterCategory" class="border p-2 rounded">
        <option value="">Semua Kategori</option>
        @foreach($categories as $cat)
            <option value="{{ $cat }}">{{ ucfirst($cat) }}</option>
        @endforeach
    </select>
</div>

<div class="flex gap-2">
    <a href="{{ url('/materials/export') }}" class="btn btn-success px-3 py-2">
        Download Excel
    </a>

    <button wire:click="create" class="btn btn-primary px-3 py-2">
        Tambah
    </button>
</div>

</div>




    {{-- Table --}}
    <table class="w-full border">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-2 border">Kode</th>
                <th class="p-2 border">Nama</th>
                <th class="p-2 border">Kategori</th>
                <th class="p-2 border">UOM</th>
                <th class="p-2 border">Stok</th>
                <th class="p-2 border">Harga</th>
                <th class="p-2 border">Min</th>
                <th class="p-2 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($materials as $m)
                <tr>
                    <td class="border p-2">{{ $m->code }}</td>
                    <td class="border p-2">{{ $m->name }}</td>
                    <td class="border p-2">{{ $m->category }}</td>
                    <td class="border p-2">{{ $m->uom }}</td>
                    <td class="border p-2">{{ $m->stock }}</td>
                    <td class="border p-2">{{ $m->price }}</td>
                    <td class="border p-2">{{ $m->minimum_stock }}</td>
                    <td class="border p-2">
                        <button wire:click="edit({{ $m->id }})" class="text-blue-500">Edit</button>
                        <button
    wire:click="deleteConfirm({{ $m->id }})"
    wire:loading.attr="disabled"
    wire:target="delete({{ $m->id }})"
    class="text-red-500 ml-2">
    Hapus
</button>

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center p-2">No Data</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-2">
        {{ $materials->links() }}
    </div>


    {{-- Modal --}}
    @if($openForm)
<div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
    <div class="bg-white rounded-lg shadow-lg p-4"
         style="width: 24rem !important; max-height: 90vh; overflow-y: auto;">

        <h2 class="text-lg font-bold mb-3">
            {{ $isEdit ? 'Edit Material' : 'Tambah Material' }}
        </h2>

        <div class="flex flex-col gap-2">
            <input wire:model="code" placeholder="Kode" class="w-full border p-2 rounded" readonly>
            <input wire:model="name" placeholder="Nama" class="w-full border p-2 rounded">

            {{-- Select kategori --}}
            <select wire:model="category" class="w-full border p-2 rounded">
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}">{{ ucfirst($cat) }}</option>
                @endforeach
            </select>

            <input wire:model="uom" placeholder="UOM" class="w-full border p-2 rounded">
            <input wire:model="price" placeholder="Harga" class="w-full border p-2 rounded">
            <input wire:model="stock" placeholder="Stok" class="w-full border p-2 rounded">
            <input wire:model="minimum_stock" placeholder="Stok Minimum" class="w-full border p-2 rounded">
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
