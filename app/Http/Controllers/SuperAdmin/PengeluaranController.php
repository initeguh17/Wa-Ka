<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->kategori;
        $from     = $request->from;
        $to       = $request->to;

        $query = Pengeluaran::query();

        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        if ($from) {
            $query->whereDate('tanggal', '>=', $from);
        }

        if ($to) {
            $query->whereDate('tanggal', '<=', $to);
        }

        $pengeluaran = $query->latest()->paginate(10);

        $total = $query->sum('jumlah');

        return view('superadmin.pengeluaran.index', compact(
            'pengeluaran', 'kategori', 'from', 'to', 'total'
        ));
    }

    public function create()
    {
        return view('superadmin.pengeluaran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori'   => 'required',
            'jumlah'     => 'required|numeric|min:0',
            'tanggal'    => 'required|date',
            'keterangan' => 'nullable',
        ]);

        Pengeluaran::create($request->all());

        return redirect()->route('superadmin.pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);
        return view('superadmin.pengeluaran.edit', compact('pengeluaran'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori'   => 'required',
            'jumlah'     => 'required|numeric|min:0',
            'tanggal'    => 'required|date',
            'keterangan' => 'nullable',
        ]);

        $pengeluaran = Pengeluaran::findOrFail($id);
        $pengeluaran->update($request->all());

        return redirect()->route('superadmin.pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Pengeluaran::findOrFail($id)->delete();

        return redirect()->route('superadmin.pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil dihapus!');
    }


    public function exportPdf(Request $request)
    {
        $query = Pengeluaran::query();

        if ($request->kategori) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->from) {
            $query->whereDate('tanggal', '>=', $request->from);
        }

        if ($request->to) {
            $query->whereDate('tanggal', '<=', $request->to);
        }

        $pengeluaran = $query->latest()->get();
        $total = $pengeluaran->sum('jumlah');

        $from = $request->from;
        $to = $request->to;
        $kategori = $request->kategori;

        $pdf = Pdf::loadView('superadmin.pengeluaran.pdf', compact(
            'pengeluaran',
            'total',
            'from',
            'to',
            'kategori'
        ))->setPaper('A4', 'portrait');

        return $pdf->stream('laporan-pengeluaran.pdf');
    }
}
