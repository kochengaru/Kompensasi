<?php

namespace App\Http\Controllers;

use App\Models\JadwalBoking;
use Illuminate\Http\Request;
use App\Models\Labor;
use App\Models\SlotWaktu;
use App\Models\User;

class JadwalBokingController extends Controller
{
    public function index()
    {
        $jadwalBokings = JadwalBoking::with(['user', 'labor', 'slotWaktu'])->get();
        return view('jadwal_boking.index', compact('jadwalBokings'));
    }

    public function create()
    {
        $users = User::all();
        $labors = Labor::all();
        $slotWaktus = SlotWaktu::all();

        return view('jadwal_boking.create', compact('users', 'labors', 'slotWaktus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'labor_id' => 'required|exists:labors,id',
            'slot_waktu_id' => 'required|exists:slot_waktus,id',
            'date' => 'required|date',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        JadwalBoking::create($request->all());
        return redirect()->route('jadwal_boking.index');
    }

    public function edit($id)
    {
        $users = User::all();
        $labors = Labor::all();
        $slotWaktus = SlotWaktu::all();
        $jadwalBoking = JadwalBoking::findOrFail($id);

        return view('jadwal_boking.edit', compact('jadwalBoking', 'users', 'labors', 'slotWaktus'));
    }

    public function show($id)
    {
        $jadwal = JadwalBoking::findOrFail($id);
        return view('jadwal_boking.show', compact('jadwal'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $jadwalBoking = JadwalBoking::findOrFail($id);
        $jadwalBoking->update($request->all());
        return redirect()->route('jadwal_boking.index');
    }

    public function destroy($id)
    {
        $jadwalBoking = JadwalBoking::findOrFail($id);
        $jadwalBoking->delete();
        return redirect()->route('jadwal_boking.index');
    }

    // Fungsi untuk User
    public function createUserBooking()
    {
        $labors = Labor::all();
        $slotWaktus = SlotWaktu::all();
        return view('user.pinjam.create', compact('labors', 'slotWaktus'));
    }

    public function storeUserBooking(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'labor_id' => 'required|exists:labors,id',
            'slot_waktu_id' => 'required|exists:slot_waktus,id',
            'date' => 'required|date|after_or_equal:today',
        ]);

        // Simpan data ke database
        JadwalBoking::create([
            'user_id' => auth()->user()->id, // Ambil ID user yang sedang login
            'labor_id' => $request->labor_id,
            'slot_waktu_id' => $request->slot_waktu_id,
            'date' => $request->date,
            'status' => 'pending', // Status default
        ]);

        // Redirect kembali dengan pesan sukses
        return redirect()->route('user.pinjam.create')->with('success', 'Peminjaman berhasil diajukan. Menunggu persetujuan.');
    }
}
