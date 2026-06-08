<x-app-layout>

    <div class="py-10 bg-gradient-to-br from-slate-100 via-blue-50 to-indigo-100 min-h-screen">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white/80 backdrop-blur-lg shadow-2xl rounded-3xl p-8 border border-white/40">

                {{-- ALERT SUCCESS --}}
                @if(session('success'))

                    <div class="bg-green-500 text-white px-6 py-4 rounded-xl mb-6 shadow-lg">

                        {{ session('success') }}

                    </div>

                @endif

                {{-- HEADER --}}
                <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-8">

                    <div>

                        <h1 class="text-4xl font-bold text-gray-800">
                            📚 Data Buku
                        </h1>

                        <p class="text-gray-500 mt-2">
                            Sistem Manajemen Perpustakaan Laravel
                        </p>

                    </div>

                    <a href="/buku/create"
                        class="bg-gradient-to-r from-blue-500 to-indigo-600 hover:scale-105 transition transform text-white font-bold px-6 py-3 rounded-xl shadow-lg text-center">

                        + Tambah Buku

                    </a>

                </div>

                {{-- TABLE --}}
                <div class="overflow-x-auto rounded-2xl shadow">

                    <table class="min-w-full overflow-hidden">

                        {{-- TABLE HEADER --}}
                        <thead class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white">

                            <tr>

                                <th class="px-6 py-4 text-center font-semibold">
                                    No
                                </th>

                                <th class="px-6 py-4 text-center font-semibold">
                                    Judul
                                </th>

                                <th class="px-6 py-4 text-center font-semibold">
                                    Penulis
                                </th>

                                <th class="px-6 py-4 text-center font-semibold">
                                    Penerbit
                                </th>

                                <th class="px-6 py-4 text-center font-semibold">
                                    Tahun
                                </th>

                                <th class="px-6 py-4 text-center font-semibold">
                                    Aksi
                                </th>

                            </tr>

                        </thead>

                        {{-- TABLE BODY --}}
                        <tbody class="bg-white">

                            @forelse ($bukus as $index => $buku)

                                <tr class="text-center hover:bg-blue-50 transition duration-300 border-b">

                                    {{-- NOMOR --}}
                                    <td class="px-6 py-5 text-gray-700 font-bold">
                                        {{ $index + 1 }}
                                    </td>

                                    {{-- JUDUL --}}
                                    <td class="px-6 py-5 text-gray-700 font-medium">
                                        {{ $buku->judul }}
                                    </td>

                                    {{-- PENULIS --}}
                                    <td class="px-6 py-5 text-gray-700">
                                        {{ $buku->penulis }}
                                    </td>

                                    {{-- PENERBIT --}}
                                    <td class="px-6 py-5 text-gray-700">
                                        {{ $buku->penerbit }}
                                    </td>

                                    {{-- TAHUN --}}
                                    <td class="px-6 py-5 text-gray-700">
                                        {{ $buku->tahun_terbit }}
                                    </td>

                                    {{-- AKSI --}}
                                    <td class="px-6 py-5">

                                        <div class="flex justify-center gap-3">

                                            {{-- BUTTON EDIT --}}
                                            <a href="/buku/{{ $buku->id }}/edit"
                                                class="bg-yellow-400 hover:bg-yellow-500 text-black font-bold px-4 py-2 rounded-xl shadow transition">

                                                ✏️ Edit

                                            </a>

                                            {{-- BUTTON DELETE --}}
                                            <form action="/buku/{{ $buku->id }}" method="POST">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    onclick="return confirm('Yakin ingin menghapus data ini?')"
                                                    class="bg-red-500 hover:bg-red-600 text-white font-bold px-4 py-2 rounded-lg shadow transition">

                                                    🗑 Hapus

                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6" class="px-6 py-10 text-center text-gray-500">

                                        📚 Data buku masih kosong

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>