<x-app-layout>
    <x-slot name="header">
        {{ __('Showcase') }}
    </x-slot>

    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 ">
            {{ session('error') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 ">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="flex space-x-4 mt-10 justify-center" x-data="{
        catalog: @js($catalog),
        page: 1,
        perPage: 10,
        cart: [],
        query: '',
        categoryId: '',
        get filtered() {
            return this.catalog.filter(i => {
                const cocokNama = i.name.toLowerCase().includes(this.query.toLowerCase());
                const cocokKat = !this.categoryId || i.category_id == this.categoryId;
                return cocokNama && cocokKat;
            });
        },
        get totalPages() {
            return Math.max(1, Math.ceil(this.filtered.length / this.perPage));
        },
        get paged() {
            const start = (this.page - 1) * this.perPage;
            return this.filtered.slice(start, start + this.perPage);
        },
        init() {
            this.$watch('query', () => this.page = 1);
            this.$watch('categoryId', () => this.page = 1);
        },
        addToCart() {
            this.catalog.filter(i => i.checked).forEach(i => {
                if (!this.cart.find(c => c.id === i.id)) this.cart.push({ ...i, qty: 1 });
                i.checked = false;
            });
        },
        removeFromCart(id) { this.cart = this.cart.filter(c => c.id !== id); },
        total() { return this.cart.reduce((s, i) => s + i.price * i.qty, 0); }
    }">

        <div class="py-5 relative bg-gray-50 p-4 w-3/4 max-w-4xl h-auto rounded-lg shadow">
            <div class="font-normal mb-2 text-left text-gray-300 flex justify-between items-center">
                <span class="text-lg text-gray-900 font-semibold">Daftar Barang</span>
                <div class="">
                    <input type="text" placeholder="Cari Barang..." name="search" x-model="query"
                        class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:border-blue-500 placeholder:font-light placeholder:text-gray-400 font-normal text-gray-900">
                    <select x-model="categoryId"
                        class="pl-3 pr-8 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:border-blue-500 font-normal text-gray-900 ml-1">
                        <option value="">Semua</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="bg-white p-4 rounded-lg shadow">
                <table class="min-w-full">
                    <thead class=" bg-gray-100">
                        <tr>
                            <th class="text-center px-6 py-3 text-left text-xs font-medium text-gray-500 tracking-wider"
                                scope="col">
                                Pilih
                            </th>
                            <th class="text-center px-6 py-3 text-left text-xs font-medium text-gray-500 tracking-wider"
                                scope="col">
                                Nama Item
                            </th>
                            <th class="text-center px-6 py-3 text-left text-xs font-medium text-gray-500 tracking-wider"
                                scope="col">
                                Harga satuan
                            </th>
                            <th class="text-center px-6 py-3 text-left text-xs font-medium text-gray-500 tracking-wider"
                                scope="col">
                                Stok
                            </th>
                            <th class="text-center px-6 py-3 text-left text-xs font-medium text-gray-500 tracking-wider"
                                scope="col">
                                Total Harga Item
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        <template x-for="item in paged" :key="item.id">
                            <tr>
                                <td class="bg-white text-center py-4">
                                    <input type="checkbox" x-model="item.checked">
                                </td>
                                <td class="bg-white text-center py-4" x-text="item.name"></td>
                                <td class="bg-white text-center py-4"
                                    x-text="'RP ' + item.price.toLocaleString('id-ID')">
                                </td>
                                <td class="bg-white text-center py-4" x-text="item.stock"></td>
                                <td class="bg-white text-center py-4"
                                    x-text="'RP ' + (item.price *item.stock).toLocaleString('id-ID')"></td>
                            </tr>
                        </template>
                        <tr x-show="filtered.length === 0">
                            <td colspan="5" class="text-center py-4 text-gray-400">
                                tidak ada produk yang cocok
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="mt-3 flex items-center justify-between" x-show="totalPages > 1">
                    <button type="button" @click="page--" :disabled="page === 1"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white rounded-md hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
                        sebelumnya
                    </button>
                    <span class="text-sm text-gray-400" x-text="'Halaman ' + page + ' dari ' + totalPages "></span>
                    <button type="button" @click="page++" :disabled="page === totalPages"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white rounded-md hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
                        berikutnya
                    </button>
                </div>
                <button type="button" @click="addToCart()"
                    class="mt-3 w-full bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded-md">
                    Tambah ke Keranjang
                </button>
            </div>
        </div>
        {{-- kolom kanan --}}
        <div class="relative py-5 bg-gray-50 p-4 w-1/4 h-auto rounded-lg shadow">
            <div
                class="font-semibold text-lg mb-2 text-left text-gray-900 pb-2 border-b border-gray-300">
                Ringkasan Pesanan
            </div>

            <div class="bg-white p-4 rounded-lg shadow mb-4">
                <div class="flex justify-between items-center mb-2">
                    <style>
                        /* Remove number input spinners */
                        input[type=number]::-webkit-inner-spin-button,
                        input[type=number]::-webkit-outer-spin-button {
                            -webkit-appearance: none;
                            margin: 0;
                        }

                        input[type=number] {
                            -moz-appearance: textfield;
                        }
                    </style>

                    <table class="min-w-full bg-white rounded-sm p-2">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-gray-500 font-light tracking-wider font-medium text-sm py-2"
                                    scope="col">Produk</th>
                                <th class="text-gray-500 font-light tracking-wider font-medium text-sm py-2"
                                    scope="col">Jumlah</th>
                                <th class="text-gray-500 font-light tracking-wider font-medium text-sm py-2"
                                    scope="col">Total
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                            <tr class="text-center" x-show="cart.length === 0">
                                <td class="text-gray-400 py-4" colspan="3">belum ada barang dipilih</td>
                            </tr>
                            <template x-for="item in cart" :key="item.id">
                                <tr class="text-center">
                                    <td class="py-2 text-gray-900" x-text="item.name"></td>
                                    <td class="py-2">
                                        <div class="items-center flex justify-center gap-1">
                                            <button type="button"
                                                class="px-2 py-1 bg-gray-200 rounded-md hover:bg-gray-300"
                                                @click="item.qty = Math.max(1, item.qty -1)">-</button>
                                            <input type="number" x-model.number="item.qty" min="1"
                                                class="w-12 text-center border border-gray-300 rounded-md">
                                            <button type="button"
                                                class="px-2 py-1 bg-gray-200 rounded-md hover:bg-gray-300"
                                                @click="item.qty++">+</button>
                                        </div>
                                    </td>
                                    <td class="py-2">
                                        <span x-text="'Rp ' + (item.price * item.qty).toLocaleString('id-ID')"></span>
                                        <button class="text-red-500 hover:text-red-700 font-bold text-sm leading-none"  @click="removeFromCart(item.id)"
                                            title="Hapus dari keranjang">
                                            &times;
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <div class="bg-white p-4 rounded-lg shadow">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-gray-600 font-semibold">Total Harga:</span>
                        <span class="text-gray-600 font-bold" x-text="'Rp ' + total().toLocaleString('id-ID')">Rp
                            0</span>
                    </div>
                    <form method="POST"
                        action="{{ Route::has('checkout') ? route('checkout') : url('/shopping-cart') }}"
                        @csrf
                        <div class="mb-2">
                            <span class="text-gray-900 font-semibold">Nominal Bayar (Rp)</span>
                            <br>
                            <input type="number" placeholder="Rp 1.000" name="pay_total" min="0" required
                                class="w-full mt-2 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:border-blue-500">
                        </div>
                        <input type="hidden" name="cart" :value="JSON.stringify(cart)">
                        <button type="submit"
                            :disabled="cart.length === 0" class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-4 rounded-md w-full">Checkout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
