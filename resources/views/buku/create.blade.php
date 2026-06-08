<x-app-layout>
    <div class="py-10">
        <div class="max-w-3xl mx-auto">

            <div class="bg-white shadow-xl rounded-lg p-6">

                <h1 class="text-3xl font-bold mb-6 text-gray-800">
                    ➕ Tambah Buku
                </h1>

                <form action="/buku" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block mb-2 font-semibold">
                            Judul Buku
                        </label>

                        <input type="text"
                            name="judul"
                            class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200">
                    </div>

                    <div class="mb-4">
                        <label class="block mb-2 font-semibold">
                            Penulis
                        </label>

                        <input type="text"
                            name="penulis"
                            class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200">
                    </div>

                    <div class="mb-4">
                        <label class="block mb-2 font-semibold">
                            Penerbit
                        </label>

                        <input type="text"
                            name="penerbit"
                            class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200">
                    </div>

                    <div class="mb-6">
                        <label class="block mb-2 font-semibold">
                            Tahun Terbit
                        </label>

                        <input type="number"
                            name="tahun_terbit"
                            class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200">
                    </div>

                    <button
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow">
                        Simpan Buku
                    </button>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>