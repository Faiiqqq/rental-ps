@extends('layout.main')

@section('page-title', 'PLAYSTATION')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h2 class="text-lg font-semibold">Daftar PlayStation</h2>

    <a href="{{ route('playstation.create') }}"
       class="px-4 py-2 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700">
        + Tambah PlayStation
    </a>
</div>


<div class="bg-white rounded-2xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
            <tr>
                <th class="px-6 py-4 text-left">ID</th>
                <th class="px-6 py-4 text-left">Tipe</th>
                <th class="px-6 py-4 text-left">Harga / Jam</th>
                <th class="px-6 py-4 text-center">Status</th>
                <th class="px-6 py-4 text-center">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y">
            @foreach($playstations as $ps)
            <tr class="hover:bg-gray-50">

                <td class="px-6 py-4 font-medium">
                    {{ $ps->id_ps }}
                </td>

                <td class="px-6 py-4 uppercase font-medium">
                    {{ $ps->tipe }}
                </td>

                <td class="px-6 py-4">
                    Rp {{ number_format($ps->hargaPerJam) }}
                </td>

                <td class="px-6 py-4 text-center">
                    <span class="
                        px-3 py-1 rounded-full text-xs font-semibold
                        {{ $ps->status == 'tersedia' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $ps->status == 'dipakai' ? 'bg-purple-100 text-purple-700' : '' }}
                    ">
                        {{ ucfirst($ps->status) }}
                    </span>
                </td>

                <td class="px-6 py-4 text-center space-x-3">
                    <a href="{{ route('playstation.edit', $ps->id_ps) }}"
                       class="text-blue-600 hover:underline">
                        Edit
                    </a>

                    <form action="{{ route('playstation.destroy', $ps->id_ps) }}"
                          method="POST" class="inline">
                        @csrf
                        @method('DELETE')

                        <button onclick="return confirm('Yakin hapus?')"
                                class="text-red-600 hover:underline">
                            Hapus
                        </button>
                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
