@extends('layout.main')

@section('page-title', 'TRANSAKSI RENTAL')

@section('content')
    @auth


        <div class="space-y-6">

            {{-- HEADER --}}
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold">Daftar Transaksi</h2>

                <a href="{{ route('transaksi.create') }}"
                    class="px-4 py-2 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                    + Rental PS
                </a>
            </div>


            {{-- TABLE --}}
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

                <table class="w-full text-sm">

                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-4 text-left">PS</th>
                            <th class="px-6 py-4 text-left">Pelanggan</th>
                            <th class="px-6 py-4 text-left">Mulai</th>
                            <th class="px-6 py-4 text-left">Durasi</th>
                            <th class="px-6 py-4 text-left">Total</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">

                        @forelse($transaksis as $t)
                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4 uppercase">
                                    {{ $t->playstation->tipe }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $t->pelanggan->nama }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $t->jam_mulai }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $t->lama_jam }} jam
                                </td>

                                <td class="px-6 py-4 font-semibold">
                                    Rp {{ number_format($t->total_bayar) }}
                                </td>

                                {{-- STATUS BADGE --}}
                                <td class="px-6 py-4 text-center">
                                    @switch($t->status)
                                        @case('pending')
                                            <span class="px-3 py-1 text-xs rounded-full bg-blue-100 text-blue-700">
                                                Tersedia
                                            </span>
                                        @break

                                        @case('tersedia')
                                            <span class="px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">
                                                Tersedia
                                            </span>
                                        @break

                                        @default
                                            <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                                Selesai
                                            </span>
                                    @endswitch
                                </td>


                                {{-- AKSI --}}
                                <td class="px-6 py-4 text-center space-x-2">

                                    {{-- ================= OPERATOR ================= --}}
                                    @if (auth()->user()->role == 'operator')
                                        {{-- approve / reject rental --}}
                                        @if ($t->status == 'pending')
                                            <form action="{{ route('transaksi.approve', $t->id_transaksi) }}" method="POST"
                                                class="inline">
                                                @csrf @method('PATCH')
                                                <button class="text-green-600 hover:underline">
                                                    Setujui
                                                </button>
                                            </form>

                                            <form action="{{ route('transaksi.reject', $t->id_transaksi) }}" method="POST"
                                                class="inline">
                                                @csrf @method('PATCH')
                                                <button class="text-red-600 hover:underline">
                                                    Tolak
                                                </button>
                                            </form>
                                        @endif

                                        {{-- selesaikan rental --}}
                                        @if ($t->status == 'tersedia')
                                            <form action="{{ route('transaksi.selesai', $t->id_transaksi) }}" method="POST"
                                                class="inline">
                                                @csrf @method('PATCH')
                                                <button class="text-blue-600 hover:underline">
                                                    Selesai
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                    {{-- ================= PELANGGAN ================= --}}
                                    @if (auth()->user()->role == 'pelanggan')
                                        {{-- batalkan sebelum disetujui --}}
                                        @if ($t->status == 'pending')
                                            <form action="{{ route('transaksi.destroy', $t->id_transaksi) }}" method="POST"
                                                class="inline">
                                                @csrf @method('DELETE')
                                                <button class="text-red-600 hover:underline">
                                                    Batal
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </td>
                            </tr>

                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-10 text-gray-400">
                                        Belum ada transaksi
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>

                </div>
            </div>
        @endauth
    @endsection
