<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Gaji;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class GajiController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->role; // karyawan / delivery / all
        $from = $request->from;
        $to   = $request->to;

        $query = Gaji::with('user');

        if ($role && $role !== 'all') {
            $query->whereHas('user', function ($q) use ($role) {
                $q->where('role', $role);
            });
        }

        if ($from) {
            $query->whereDate('tanggal', '>=', $from);
        }

        if ($to) {
            $query->whereDate('tanggal', '<=', $to);
        }

        $gajis = $query->orderByDesc('tanggal')->paginate(10);

        // total semua gaji (total = gaji_pokok + bonus - potongan)
        $totalGaji = $query->get()->sum(function ($g) {
            return ($g->gaji_pokok + $g->bonus) - $g->potongan;
        });

        return view('superadmin.gaji.index', compact(
            'gajis', 'role', 'from', 'to', 'totalGaji'
        ));
    }

    public function create()
    {
        // hanya ambil user karyawan & delivery
        $karyawan = User::whereIn('role', ['admin', 'pegawai', 'delivery'])->get();

        return view('superadmin.gaji.create', compact('karyawan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'    => 'required|exists:users,id',
            'tanggal'    => 'required|date',
            'gaji_pokok' => 'required|numeric|min:0',
            'bonus'      => 'nullable|numeric|min:0',
            'potongan'   => 'nullable|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        Gaji::create([
            'user_id'    => $request->user_id,
            'tanggal'    => $request->tanggal,
            'gaji_pokok' => $request->gaji_pokok,
            'bonus'      => $request->bonus ?? 0,
            'potongan'   => $request->potongan ?? 0,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('superadmin.gaji.index')
            ->with('success', 'Data gaji berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $gaji = Gaji::findOrFail($id);
        $karyawan = User::whereIn('role', ['admin', 'pegawai', 'delivery'])->get();

        return view('superadmin.gaji.edit', compact('gaji', 'karyawan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id'    => 'required|exists:users,id',
            'tanggal'    => 'required|date',
            'gaji_pokok' => 'required|numeric|min:0',
            'bonus'      => 'nullable|numeric|min:0',
            'potongan'   => 'nullable|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $gaji = Gaji::findOrFail($id);

        $gaji->update([
            'user_id'    => $request->user_id,
            'tanggal'    => $request->tanggal,
            'gaji_pokok' => $request->gaji_pokok,
            'bonus'      => $request->bonus ?? 0,
            'potongan'   => $request->potongan ?? 0,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('superadmin.gaji.index')
            ->with('success', 'Data gaji berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Gaji::findOrFail($id)->delete();

        return redirect()->route('superadmin.gaji.index')
            ->with('success', 'Data gaji berhasil dihapus!');
    }

    public function exportPdf(Request $request)
    {   
        $query = Gaji::with('user');

        if ($request->role && $request->role !== 'all') {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('role', $request->role);
            });
        }

        if ($request->from) {
            $query->whereDate('tanggal', '>=', $request->from);
        }

        if ($request->to) {
            $query->whereDate('tanggal', '<=', $request->to);
        }

        $gajis = $query->latest()->get();
        $totalGaji = $gajis->sum('total');

        $from = $request->from;
        $to   = $request->to;
        $role = $request->role;

        $pdf = Pdf::loadView('superadmin.gaji.pdf', compact(
            'gajis',
            'totalGaji',
            'from',
            'to',
            'role'
        ))->setPaper('A4', 'landscape');

        return $pdf->stream('laporan-gaji.pdf');
    }
}