@extends('layouts.app')

@section('title','Tambah Jadwal Booking')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">➕ Tambah Jadwal Booking</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            {{-- FORM --}}
            <form action="{{ route('jadwal.store') }}" method="POST">
                @csrf

                {{-- Nama Penyewa --}}
                <div class="mb-3">
                    <label class="form-label">Nama Penyewa</label>
                    <input type="text" name="customer_name" class="form-control" placeholder="Masukkan nama penyewa" required>
                </div>

                <div class="form-group mb-3">
                    <label for="field_id">Jenis Lapangan</label>
                    <select id="field_id" class="form-control">
                        <option value="">-- Pilih Lapangan --</option>
                        @foreach($fields as $field)
                        <option value="{{ $field->id }}" data-price="{{ $field->price_per_hour }}">
                            {{ $field->name }} - Rp {{ number_format($field->price_per_hour,0,',','.') }}/jam
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Pilih Sub Lapangan --}}
                <div class="mb-3">
                    <label for="sub_field_id" class="form-label">Lokasi Lapangan</label>
                    <select name="sub_field_id" id="sub_field_id" class="form-select" required>
                        <option value="">-- Pilih Lokasi Lapangan --</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga per Jam</label>
                    <input type="text" id="price_display" class="form-control" readonly>
                </div>



                {{-- Tanggal & Jam Booking --}}
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="booking_date" id="booking_date" class="form-control" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jam Mulai</label>
                        <input type="time" name="start_time" id="start_time" class="form-control" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jam Selesai</label>
                        <input type="time" name="end_time" id="end_time" class="form-control" required>
                    </div>
                </div>

                {{-- Total Jam Booking --}}
                <div class="mb-3">
                    <label class="form-label">Total Jam Booking</label>
                    <input type="text" id="total_hours" class="form-control" readonly>
                </div>

                {{-- Total Harga --}}
                <div class="mb-3">
                    <label class="form-label">Total Harga (Rp)</label>
                    <input type="text" id="total_price" class="form-control" readonly>
                </div>


                {{-- Status Pembayaran --}}
                <div class="mb-3">
                    <label class="form-label">Status Pembayaran</label>
                    <input type="text" id="payment_status" name="payment_status" class="form-control" readonly>
                </div>

                {{-- Status Booking --}}
                <div class="mb-3">
                    <label class="form-label">Status Booking</label>
                    <input type="text" id="booking_status" name="booking_status" class="form-control" readonly>
                </div>


                {{-- Jumlah Pembayaran --}}
                <div class="mb-3">
                    <label class="form-label">Jumlah Pembayaran (Rp)</label>
                    <input type="number" id="payment_amount" name="payment_amount" class="form-control" min="0" placeholder="Masukkan jumlah pembayaran">
                </div>



                <div class="mb-3">
                    <label class="form-label">Metode Pembayaran</label>
                    <input type="text" name="payment_method" class="form-control" placeholder="Contoh: Transfer Bank / Cash">
                </div>

                <div class="mb-3">
                    <label class="form-label">No. Referensi Pembayaran</label>
                    <input type="text" name="payment_reference" class="form-control" placeholder="Masukkan referensi pembayaran">
                </div>

                {{-- Tombol Simpan --}}
                <button type="submit" class="btn btn-primary">💾 Simpan</button>
            </form>
        </div>
    </div>
</div>

{{-- Script untuk Load Sub Field Dinamis --}}
<script>
    document.getElementById('field_id').addEventListener('change', function() {
        let fieldId = this.value;

        fetch(`/api/sub-fields/${fieldId}`)
            .then(res => res.json())
            .then(data => {
                let subSelect = document.getElementById('sub_field_id');
                subSelect.innerHTML = '<option value="">-- Pilih Lokasi Lapangan --</option>';
                data.forEach(sub => {
                    subSelect.innerHTML += `<option value="${sub.id}">${sub.name}</option>`;
                });
            });
    });

    document.getElementById('field_id').addEventListener('change', function() {
        let selectedOption = this.options[this.selectedIndex];
        let price = selectedOption.getAttribute('data-price') || 0;

        document.getElementById('price_display').value =
            'Rp ' + parseInt(price).toLocaleString('id-ID');
    });

    const startTimeInput = document.getElementById('start_time');
    const endTimeInput = document.getElementById('end_time');
    const totalHoursInput = document.getElementById('total_hours');
    const totalPriceInput = document.getElementById('total_price');
    const fieldSelect = document.getElementById('field_id');

    const paymentAmountInput = document.getElementById('payment_amount');
    const paymentStatusInput = document.getElementById('payment_status');
    const bookingStatusInput = document.getElementById('booking_status');

    let totalBookingPrice = 0;

    function calculateBooking() {
        const start = startTimeInput.value;
        const end = endTimeInput.value;
        const pricePerHour = fieldSelect.options[fieldSelect.selectedIndex]?.dataset.price || 0;

        if (start && end) {
            // Hitung selisih jam
            const [sh, sm] = start.split(':').map(Number);
            const [eh, em] = end.split(':').map(Number);

            const startDate = new Date(0, 0, 0, sh, sm);
            const endDate = new Date(0, 0, 0, eh, em);

            let diff = (endDate - startDate) / (1000 * 60 * 60); // dalam jam
            if (diff < 0) diff = 0;

            totalHoursInput.value = diff.toFixed(1) + ' Jam';

            // Hitung total harga
            totalBookingPrice = diff * pricePerHour;
            totalPriceInput.value = 'Rp ' + totalBookingPrice.toLocaleString('id-ID');

            // Update status pembayaran dan booking
            updateStatus();
        } else {
            totalHoursInput.value = '';
            totalPriceInput.value = '';
            totalBookingPrice = 0;
            updateStatus();
        }
    }

    function updateStatus() {
        const paid = parseFloat(paymentAmountInput.value) || 0;

        // Status pembayaran
        if (paid >= totalBookingPrice && totalBookingPrice > 0) {
            paymentStatusInput.value = 'Paid';
        } else if (paid > 0 && paid < totalBookingPrice) {
            paymentStatusInput.value = 'Partial';
        } else {
            paymentStatusInput.value = 'Unpaid';
        }

        // Status booking
        if (paid >= totalBookingPrice && totalBookingPrice > 0) {
            bookingStatusInput.value = 'Confirmed';
        } else if (paid > 0 && paid < totalBookingPrice) {
            bookingStatusInput.value = 'Pending';
        } else {
            bookingStatusInput.value = 'Unpaid';
        }
    }

    startTimeInput.addEventListener('change', calculateBooking);
    endTimeInput.addEventListener('change', calculateBooking);
    fieldSelect.addEventListener('change', calculateBooking);
    paymentAmountInput.addEventListener('input', updateStatus);
</script>
@endsection