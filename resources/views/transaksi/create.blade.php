@extends('layout.main')

@section('page-title', 'TRANSAKSI BARU')

@section('content')

<div class="max-w-3xl mx-auto mt-6">

    <div class="bg-white rounded-2xl shadow-sm border">

        {{-- HEADER --}}
        <div class="px-6 py-4 border-b">
            <h2 class="text-lg font-semibold">
                Mulai Transaksi Rental
            </h2>
            <p class="text-sm text-gray-500">
                Pilih Playstation dan pelanggan
            </p>
        </div>


        {{-- FORM --}}
        <form action="{{ route('transaksi.store') }}"
              method="POST"
              class="px-6 py-6 space-y-6">

            @csrf


            {{-- Playstation --}}
            <div>
                <label class="block text-sm font-medium mb-2">
                    Playstation
                </label>

                <select name="id_ps"
                        class="w-full rounded-lg text-sm p-2 uppercase
                        bg-linear-to-b from-gray-50 to-gray-100
                        border border-gray-300
                        hover:border-gray-400">

                    <option value="">-- Pilih Playstation --</option>

                    @foreach($playstations as $ps)
                        <option value="{{ $ps->id_ps }}" class="uppercase">
                            {{ $ps->tipe }} -
                            Rp {{ number_format($ps->hargaPerJam) }}/jam
                        </option>
                    @endforeach
                </select>

                @error('id_ps')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>


            {{-- Pelanggan --}}
            <div>
                <label class="block text-sm font-medium mb-2">
                    Pelanggan
                </label>

                <select name="id_user"
                        class="w-full rounded-lg text-sm p-2
                        bg-linear-to-b from-gray-50 to-gray-100
                        border border-gray-300
                        hover:border-gray-400">

                    <option value="">-- Pilih Pelanggan --</option>

                    @foreach($users as $user)
                        <option value="{{ $user->id_user }}">
                            {{ $user->nama }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>

                @error('id_user')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>


            {{-- Lama Jam --}}
            <div>
                <label class="block text-sm font-medium mb-2">
                    Lama Sewa (Jam)
                </label>

                <input type="number"
                       name="lama_jam"
                       min="1"
                       value="{{ old('lama_jam',1) }}"
                       class="w-full rounded-lg border-gray-300 text-sm p-2">

                @error('lama_jam')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>


            {{-- BUTTON --}}
            <div class="flex justify-end gap-3 pt-4 border-t">

                <a href="{{ route('transaksi.index') }}"
                   class="px-5 py-2 text-sm bg-gray-100 rounded-lg hover:bg-gray-200">
                    Batal
                </a>

                <button type="submit"
                        class="px-5 py-2 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                    Simpan Transaksi
                </button>

            </div>
        </form>

    </div>
</div>

@endsection
