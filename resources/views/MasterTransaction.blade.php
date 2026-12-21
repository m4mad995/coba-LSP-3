<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-700-800 leading-tight">
            {{ __('History Transactions') }}
        </h2>
    </x-slot>
    
        <div class="mt-4 mb-4 p-5 relative bg-gray-50 p-1/4 h-auto rounded-lg shadow lg:col-span-6">
            {{-- area tabel --}}
            <form method="GET" action="{{ route('master.transaction') }}" class="mb-4">
                    <div class="flex items-center">
                        <input type="text" name="search" placeholder="Cari kategori..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500 focus:border-blue-500"
                            value="{{ request('search') }}">
                        <button type="submit"
                            class="ml-2 bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded-md">Cari</button>
                        @if (request('search'))
                            <a href ="{{ route('master.transaction') }}"
                                class="ml-2 bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 px-4 rounded-md">Reset</a>
                        @endif
                    </div>
            </form>
            <table class="min-w-full">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-center text-sm font-bold text-gray-900 tracking-wider"
                            scope="col">Id Transaksi</th>
                        <th class="px-6 py-3 text-center text-sm font-bold text-gray-900 tracking-wider"
                            scope="col">Nama Kasir</th>
                        <th class="px-6 py-3 text-center text-sm font-bold text-gray-900 tracking-wider"
                            scope="col">Tanggal</th>
                        <th class="px-6 py-3 text-center text-sm font-bold text-gray-900 tracking-wider"
                            scope="col">Total</th>
                        <th class="px-6 py-3 text-center text-sm font-bold text-gray-900 tracking-wider"
                            scope="col">Bayar</th>
                        <th class="px-6 py-3 text-center text-sm font-bold text-gray-900 tracking-wider"
                            scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @forelse ($transactions as $transaction)
                        <tr class="text-center hover:bg-gray-100 border-b ">
                            <td class="text-center py-4 whitespace-nowrap overflow-x-auto">
                               TRX - {{ $transaction->id }}
                            </td>
                            <td class="text-center py-4 whitespace-nowrap overflow-x-auto">
                                {{ $transaction->name ?? '-' }}
                            </td>
                            <td class="text-center py-4 whitespace-nowrap overflow-x-auto">
                                {{ $transaction->date }}
                            </td>
                            <td class="text-center py-4 whitespace-nowrap overflow-x-auto">
                              Rp.  {{ number_format($transaction->total, 0, ',' , '.') }}
                            </td>
                            <td class="text-center py-4 whitespace-nowrap overflow-x-auto">
                              Rp.  {{ number_format($transaction->pay_total, 0, ',' , '.') }}
                            </td>
                            <td class="py-4 whitespace-nowrap ">
                                @if (Route::has('StrukPage'))
                                    <a href="{{ route('StrukPage', $transaction->id) }}" class="px-2 py-2 w-full rounded-md bg-blue-500 hover:bg-blue-700 text-white font-md justify-center text-center">lihat struk</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr class="text-center">
                            <td colspan="5" class="text-muted">
                                <svg class="mx-auto mb-2 text-gray-700" width="48" height="48" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <path
                                        d="M20 26V22m0 0V18m0 4h.008M12 26h.016M28 26h.016M20 18a8 8 0 100 16 8 8 0 000-16z" />
                                </svg>
                                <p class="font-medium text-gray-700 pb-4">Belum ada produk</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4">
                {{ $transactions->links() }}
            </div>
        </div>
</x-app-layout>