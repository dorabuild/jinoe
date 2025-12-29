<h1>Riwayat Booking Saya</h1>
<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>Tempat</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($bookings as $b)
        <tr>
            <td>{{ $b->place->name }}</td>
            <td>{{ $b->date }}</td>
            <td>{{ $b->start_time }} - {{ $b->end_time }}</td>
            <td><strong>{{ strtoupper($b->status) }}</strong></td>
        </tr>
        @endforeach
    </tbody>
</table>
