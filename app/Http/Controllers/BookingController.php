<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Field;
use App\Models\SubField;   // Tambahkan untuk ambil data sub-lapangan
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Menampilkan daftar jadwal booking
     */
    public function index()
    {
        // Ambil semua jadwal booking dengan relasi sub lapangan & field
        $jadwal = Booking::with('subField.field')
            ->orderBy('booking_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->get();

        return view('dashboard', compact('jadwal'));
    }

    /**
     * Menampilkan form buat booking baru
     */
    public function create()
    {
        // Ambil semua sub-lapangan untuk ditampilkan di dropdown
        $fields = Field::all();

        return view('booking-create', compact('fields'));
    }

    /**
     * Simpan data booking
     */
    public function store(Request $request)
    {
        $request->validate([
            'sub_field_id'     => 'required|exists:sub_fields,id',
            'customer_name'    => 'required|string|max:255',
            'booking_date'     => 'required|date',
            'start_time'       => 'required',
            'end_time'         => 'required|after:start_time',
            'payment_amount'   => 'nullable|numeric|min:0',
        ]);

        // Hitung total jam
        $start  = strtotime($request->start_time);
        $end    = strtotime($request->end_time);
        $hours  = ($end - $start) / 3600;

        // Ambil harga per jam dari field terkait
        $pricePerHour = $request->subField->field->price_per_hour ?? 0;
        $totalPrice   = $hours * $pricePerHour;

        // Tentukan status pembayaran & booking
        if ($request->payment_amount >= $totalPrice) {
            $paymentStatus = 'paid';
            $bookingStatus = 'confirmed';
        } elseif ($request->payment_amount > 0 && $request->payment_amount < $totalPrice) {
            $paymentStatus = 'partial';
            $bookingStatus = 'pending';
        } else {
            $paymentStatus = 'unpaid';
            $bookingStatus = 'unpaid';
        }

        Booking::create([
            'sub_field_id'     => $request->sub_field_id,
            'customer_name'    => $request->customer_name,
            'booking_date'     => $request->booking_date,
            'start_time'       => $request->start_time,
            'end_time'         => $request->end_time,
            'payment_status'   => $paymentStatus,
            'status'           => $bookingStatus,
            'payment_amount'   => $request->payment_amount,
        ]);

        return redirect()->route('dashboard')->with('success', 'Jadwal booking berhasil ditambahkan!');
    }
}
