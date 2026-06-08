<x-app-layout>

    <div class="py-10 bg-gray-100 min-h-screen">

        <div class="max-w-3xl mx-auto">

            <div class="bg-white shadow-xl rounded-2xl p-8">

                <h1 class="text-4xl font-bold mb-8 text-gray-800">
                    ✏️ Edit Buku
                </h1>

                <form action="/buku/{{ $buku->id }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-5">

                        <label class="block mb-2 font-bold text-gray-700">
                            Judul Buku
                        </label>

                        <input type="text"
                            name="judul"
                            value="{{ $buku->judul }}"
                            class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-400">

                    </div>

                    <div class="mb-5">

                        <label class="block mb-2 font-bold text-gray-700">
                            Penulis
                        </label>

                        <input type="text"
                            name="penulis"
                            value="{{ $buku->penulis }}"
                            class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-400">

                    </div>

                    <div class="mb-5">

                        <label class="block mb-2 font-bold text-gray-700">
                            Penerbit
                        </label>

                        <input type="text"
                            name="penerbit"
                            value="{{ $buku->penerbit }}"
                            class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-400">

                    </div>

                    <div class="mb-8">

                        <label class="block mb-2 font-bold text-gray-700">
                            Tahun Terbit
                        </label>

                        <input type="number"
                            name="tahun_terbit"
                            value="{{ $buku->tahun_terbit }}"
                            class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-400">

                    </div>

                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-xl shadow-lg transition">

                        💾 Simpan Perubahan

                    </button>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>