<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-700-800 leading-tight">
            {{ __('Master Item') }}
        </h2>
    </x-slot>

    {{-- banner notifikasi --}}
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">Sukses!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">Error!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 max-w-7xl mx-auto px-4 mt-10 items-start" x-data="{ edit: null, del: null }">
        <div class="bg-white p-4 rounded-lg lg:col-span-1 shadow">
            <form action="{{ route('items.store') }}" method="POST">
                @csrf
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative"
                        role="alert">
                        <strong class="font-bold">Error!</strong>
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-4">
                    <label for="name" class="block text-gray-700 font-semibold mb-2">Nama Item</label>
                    <input type="text" name="name"
                        class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500 focus:border-blue-500 mb-2"
                        required>
                    <label for="price" class="block text-gray-700 font-semibold mb-2">Harga Item</label>
                    <input type="number" name="price"
                        class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500 focus:border-blue-500 mb-2"
                        required>
                    <label for="stock" class="block text-gray-700 font-semibold mb-2">Stock Item</label>
                    <input type="number" name="stock"
                        class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500 focus:border-blue-500 mb-2"
                        required>
                    <label for="category_id" class="block text-gray-700 font-semibold mb-2">kategori Item</label>
                    <select name="category_id" id="category_id"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500 focus:border-blue-500"
                        required>
                        <option value="">Pilih Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded-md mt-4">Tambah
                        Item
                    </button>
                </div>
            </form>
        </div>

        {{-- area tabel --}}
        <div class="p-5 relative bg-white p-1/4 h-auto rounded-lg shadow lg:col-span-3">
            <form action="{{ route('items.index') }}" method="GET" class="mb-4">
                <div class="flex items-center space-x-2">
                    <input type="text" name="search" placeholder="Cari Nama Item Produk.."
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500 focus:border-blue-500"
                        value="{{ request('search') }}">
                    <select name="category_id" id="category_id"
                        class="ml-2 pl-3 pr-8 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:border-blue-500">
                        <option value="">semua</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit"
                        class="ml-2 bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded-md">Cari</button>
                    @if (request('search') || request('category_id'))
                        <a href="{{ route('items.index') }}"
                            class="ml-2 bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 px-4 rounded-md">Reset</a>
                    @endif
                </div>
            </form>
            <table class="min-w-full">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-center text-sm font-bold text-gray-900 tracking-wider" scope="col">
                            Id Item</th>
                        <th class="px-6 py-3 text-center text-sm font-bold text-gray-900 tracking-wider" scope="col">
                            Nama Item</th>
                        <th class="px-6 py-3 text-center text-sm font-bold text-gray-900 tracking-wider" scope="col">
                            Harga Item</th>
                        <th class="px-6 py-3 text-center text-sm font-bold text-gray-900 tracking-wider" scope="col">
                            Stok Item</th>
                        <th class="px-6 py-3 text-center text-sm font-bold text-gray-900 tracking-wider" scope="col">
                            Aksi Item</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @forelse ($items as $item)
                        <tr class="text-center hover:bg-gray-100 border-b">
                            <td class="text-center py-4 whitespace-nowrap overflow-x-auto">{{ $item->id }}</td>
                            <td class="text-center py-4 whitespace-nowrap overflow-x-auto">{{ $item->name }}</td>
                            <td class="text-center py-4 whitespace-nowrap overflow-x-auto">Rp
                                {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="text-center py-4 whitespace-nowrap overflow-x-auto">{{ $item->stock }}</td>
                            <td class="py-4 whitespace-nowrap">
                                <div class="flex space-x-2 jsutify-center align-center px-4">
                                    <button type="button"
                                        @click="edit = {id: {{ $item->id }}, name: @js($item->name), price: {{ $item->price }}, stock: {{ $item->stock }}, category_id: {{ $item->category_id }}}; $dispatch('open-modal', 'edit-item')"
                                        class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-1 px-2 rounded-md">Edit</button>
                                    <button type="button"
                                        @click="del = {id: {{ $item->id }}, name: @js($item->name)}; $dispatch('open-modal', 'delete-item')"
                                        class="bg-red-500 hover:bg-red-600 text-white font-semibold py-1 px-2 rounded-md">Del</button>
                                </div>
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
        </div>


    {{-- modal edit --}}
    <x-modal name="edit-item">
        <form method="post" :action="'/items/' + (edit?.id ?? '')" class="p-6">
            @csrf
            @method('PUT')
            <h2 class="text-lg font-medium text-gray-900 mb-4">Edit Item</h2>
            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-sm text-sm">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Item</label>
            <input type="text" name="name" id="name" :value="edit?.name"
                class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500 focus:border-blue-500 mb-2"
                required>
            <label class="block text-sm font-medium text-gray-700 mb-1">Harga Item</label>
            <input type="numeric" name="price" id="price" :value="edit?.price"
                class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500 focus:border-blue-500 mb-2"
                required>
            <label class="block text-sm font-medium text-gray-700 mb-1">Stok Item</label>
            <input type="integer" name="stock" id="stock" :value="edit?.stock"
                class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500 focus:border-blue-500 mb-2"
                required>
            <label for="category_id" class="block text-gray-700 font-semibold mb-2">kategori Item</label>
            <select name="category_id" id="category_id" :value="edit?.category_id"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500 focus:border-blue-500"
                required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            <button type="button" class="bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 px-4 rounded-md"
                x-on:click="$dispatch('close')"> Batal
            </button>
            <button type="submit"
                class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 mt-4 rounded-md">
                Simpan
            </button>
        </form>
    </x-modal>

    {{-- modal delete --}}
    <x-modal name="delete-item">
        <form method="POST" :action="'/items/' + (del?.id)" class="p-6">
            @csrf
            @method('DELETE')
            <h2 class="text-lg font-medium text-red-500 mb-4">Hapus Item</h2>
            <strong class="block mb-4 text-gray-700">Item Akan Terhapus Permanen</strong>
            <div class="">
                <button type="button"
                    class="bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 px-4 rounded-md"
                    x-on:click="$dispatch('close')"> Batal
                </button>
                <button type="submit"
                    class="bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-4 rounded-md">
                    Hapus
                </button>
            </div>
        </form>
    </x-modal>
    </div>
</x-app-layout>
