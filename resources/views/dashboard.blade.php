<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="font-bold text-4xl text-center bg-white shadow rounded rounded-md p-4">RINGKASAN DATA KASIR</h1>
            <div class="grid grid-cols-4 gap-6 mb-4">
                <div class="bg-white p-4 mt-4 mb-4 rounded rounded-md shadow ">
                    <h3 class="text-center font-bold text-xl ">TOTAL KATEGORI</h3>
                    <p class="text-center font-bold text-2xl text-black pt-3">{{ $totalKategori }}</p>
                </div>

                <div class="bg-white p-4 mt-4 mb-4 rounded rounded-md shadow ">
                    <h3 class="text-center font-bold text-xl ">TOTAL PRODUK</h3>
                    <p class="text-center font-bold text-2xl text-black pt-3">{{ $totalItem }}</p>
                </div>

                <div class="bg-white p-4 mt-4 mb-4 rounded rounded-md shadow ">
                    <h3 class="text-center font-bold text-xl ">TOTAL TRANSAKSI</h3>
                    <p class="text-center font-bold text-2xl text-black pt-3">{{ $totalTransaksi }}</p>
                </div>

                <div class="bg-white p-4 mt-4 mb-4 rounded rounded-md shadow ">
                    <h3 class="text-center font-bold text-xl ">TOTAL INCOME</h3>
                    <p class="text-center font-bold text-2xl text-black pt-3">{{ $totalPendapatan }}</p>
                </div>
            </div>

            <div class="bg-white p-4 rounded-lg h-auto w-full mx-auto shadow ">
                <table class="min-w-full">
                    <thead class=" bg-gray-50">
                        <tr>
                            <th class="text-center px-5 py-3 text-sm font-medium tracking-wider " scope="col">Nama
                                Item</th>
                            <th class="text-center px-5 py-3 text-sm font-medium tracking-wider " scope="col">Stok
                                tersisa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stokMenipis as $item)
                            <tr class=" border-b border-gray-200">
                                <td class="text-center py-4 whitespace-nowrap overflow-x-auto">
                                    <span
                                        class="text-center overflow-x-auto whitespace-nowrap">{{ $item->name }}</span>
                                </td>
                                <td class="text-center py-4 whitespace-nowrap overflow-x-auto">
                                    <span
                                        class="text-center overflow-x-auto whitespace-nowrap text-red-500">{{ $item->stock }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr class="text-center">
                                <td class="text-muted pt-3" colspan="2">
                                    <svg class="mx-auto mb-2 text-gray-400" width="48" height="48"
                                            fill="none" stroke="currentColor" stroke-width="1.5">
                                            <path
                                                d="M20 26V22m0 0V18m0 4h.008M12 26h.016M28 26h.016M20 18a8 8 0 100 16 8 8 0 000-16z" />
                                        </svg>
                                        <p class="font-medium text-gray-400">Belum ada stok produk yang menipis</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
