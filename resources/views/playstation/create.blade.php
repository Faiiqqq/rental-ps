@extends('layout.main')

@section('content')
    {{-- Card --}}
    <div class="bg-gray-50 border border-gray-200 rounded-2xl shadow-sm">

        {{-- Header --}}
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">
                Tambah PlayStation
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Isi data dengan benar
            </p>
        </div>

        {{-- Form --}}
        <form action="{{ route('playstation.store') }}" method="POST" class="px-6 py-6 space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Tipe
                    </label>
                    <select name="tipe"
                        class="w-full rounded text-sm p-2
                                    bg-linear-to-b from-gray-50 to-gray-100
                                    border border-gray-300
                                    hover:border-gray-400">
                        <option value="ps2">PS 2</option>
                        <option value="ps3">PS 3</option>
                        <option value="ps4">PS 4</option>
                        <option value="ps5">PS 5</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Harga/Jam
                    </label>
                    <input type="number" name="hargaPerJam" required placeholder="Contoh: 5000"
                        class="w-full rounded text-sm p-2
                                    bg-linear-to-b from-gray-50 to-gray-100
                                    border border-gray-300
                                    hover:border-gray-400">
                </div>
            </div>

            {{-- Action --}}
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">

                <a href="/playstation"
                    class="px-5 py-2 text-sm font-medium text-gray-700
                        bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                    Batal
                </a>

                <button type="submit"
                    class="px-5 py-2 text-sm font-medium text-white
                        bg-blue-600 rounded-lg hover:bg-blue-700 transition">
                    Simpan
                </button>

            </div>
        </form>

    </div>
    </div>
@endsection
