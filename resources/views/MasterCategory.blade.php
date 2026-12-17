<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-700-800 leading-tight">
            {{ __('Master Category') }}
        </h2>
    </x-slot>

    {{-- BANNER NOTIF --}}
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

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 max-w-7xl mx-auto px-4 mt-10 items-start"
        x-data="{ edit: null, del: null }">
        <div class="bg-white p-4 rounded-lg shadow lg:col-span-1">
            <form action="{{ route('categories.store') }}" method="POST">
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
                    <label for="name" class="block text-gray-700-700-700 font-semibold mb-2">Nama
                        Kategori
                    </label>
                    <input type="text" name="name" id="name"
                        class="w-full px-3 py-2 bg-gray-100 border border-gray-500 rounded-md focus:outline-none focus:ring focus:ring-blue-500 focus:border-blue-500 "
                        required>
                </div>
                <button type="submit"
                    class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded-md">Tambah
                    Kategori
                </button>
            </form>
        </div>

        <div class="p-5 relative bg-gray-50 p-1/4 h-auto rounded-lg shadow lg:col-span-3">
            {{-- area tabel --}}
            <form method="GET" action="{{ route('categories.index') }}" class="mb-4">
                    <div class="flex items-center">
                        <input type="text" name="search" placeholder="Cari kategori..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500 focus:border-blue-500"
                            value="{{ request('search') }}">
                        <button type="submit"
                            class="ml-2 bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded-md">Cari</button>
                        @if (request('search'))
                            <a href ="{{ route('categories.index') }}"
                                class="ml-2 bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 px-4 rounded-md">Reset</a>
                        @endif
                    </div>
            </form>
            <table class="min-w-full">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-center text-sm font-bold text-gray-900 tracking-wider"
                            scope="col">Id Kategori</th>
                        <th class="px-6 py-3 text-center text-sm font-bold text-gray-900 tracking-wider"
                            scope="col">Nama Kategori</th>
                        <th class="px-6 py-3 text-center text-sm font-bold text-gray-900 tracking-wider"
                            scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @forelse ($categories as $category)
                        <tr class="text-center hover:bg-gray-100 border-b ">
                            <td class="text-center py-4 whitespace-nowrap overflow-x-auto">
                                {{ $category->id }}
                            </td>
                            <td class="text-center py-4 whitespace-nowrap overflow-x-auto">
                                {{ $category->name }}
                            </td>
                            <td class="py-4 whitespace-nowrap ">
                                <div class="flex space-x-2 justify-center align-center px-4">
                                    <button type="button"
                                        @click="edit = {id: {{ $category->id }}, name: @js($category->name)}, $dispatch('open-modal', 'edit-category')"
                                        class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-1 px-2 rounded-md">Edit</button>
                                    <button type="button"
                                        @click="del = {id: {{ $category->id }}, name: @js($category->name)}, $dispatch('open-modal', 'delete-category')"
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
        <x-modal name="edit-category">
            <form method="POST" :action="'/categories/' + (edit?.id ?? '')" class="p-6">
                @csrf
                @method('PUT')
                <h2 class="text-lg font-medium text-gray-900 mb-4">Edit Kategori</h2>
                @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-sm text-sm">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
                <input type="text" name="name" id="name" :value="edit?.name"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500 focus:border-blue-500 mb-4"
                    required>
                <div class="">
                    <button type="button"
                        class="bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 px-4 rounded-md"
                        x-on:click="$dispatch('close')"> Batal
                    </button>
                    <button type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded-md">
                        Simpan
                    </button>
                </div>
            </form>
        </x-modal>

        {{-- modal delete --}}
        <x-modal name="delete-category">
            <form method="POST" :action="'/categories/' + (del?.id ?? '')" class="p-6">
                @csrf
                @method('DELETE')
                <h2 class="text-lg font-medium text-red-500 mb-4">Hapus Kategori</h2>
                <strong class="block mb-4 text-gray-700">Kategori Akan Terhapus Permanen</strong>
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
