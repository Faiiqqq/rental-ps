<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Playstation;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TransaksiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $transaksis = Transaksi::with(['playstation','pelanggan'])
            ->latest()
            ->get();

        return view('transaksi.main', compact('transaksis'));
    }

    public function create()
    {
        $playstations = Playstation::where('status','tersedia')->get();
        $users = User::where('role','pelanggan')->get();

        return view('transaksi.create', compact('playstations','users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_ps' => 'required|exists:playstations,id_ps',
            'id_user' => 'required|exists:users,id_user',
            'lama_jam' => 'required|integer|min:1',
        ]);

        $ps = Playstation::findOrFail($request->id_ps);

        $total = $ps->hargaPerJam * $request->lama_jam;

        Transaksi::create([
            'id_ps' => $request->id_ps,
            'id_user' => $request->id_user,
            'jam_mulai' => now(),
            'lama_jam' => $request->lama_jam,
            'total_bayar' => $total,
            'status' => 'main',
        ]);

        $ps->update(['status'=>'dipakai']);

        return redirect()->route('transaksi.index');
    }

    public function selesai($id)
    {
        $t = Transaksi::findOrFail($id);

        $t->update(['status'=>'selesai']);

        $t->playstation->update(['status'=>'tersedia']);

        return back();
    }

    public function destroy($id)
    {
        $t = Transaksi::findOrFail($id);

        if($t->status === 'main'){
            $t->playstation->update(['status'=>'tersedia']);
        }

        $t->delete();

        return back();
    }

    public function approve($id)
    {
        $t = Transaksi::findOrFail($id);

        $t->update(['status' => 'approved']);

        $t->playstation->update(['status' => 'dipakai']);

        return back();
    }
    public function reject($id)
    {
        Transaksi::where('id_transaksi',$id)
            ->update(['status'=>'rejected']);

        return back();
    }
    public function requestReturn($id)
    {
        Transaksi::where('id_transaksi',$id)
            ->update(['status'=>'return_req']);

        return back();
    }
    public function approveReturn($id)
    {
        $t = Transaksi::findOrFail($id);

        $t->update(['status'=>'completed']);

        $t->playstation->update(['status'=>'tersedia']);

        return back();
    }
    public function rejectReturn($id)
    {
        Transaksi::where('id_transaksi',$id)
            ->update(['status'=>'return_reject']);

        return back();
    }


}
