<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pasien</title>
</head>
<body>

<h1>Daftar Pasien</h1>

<a href="/patients/create">Tambah Pasien</a>

<hr>

@foreach($patients as $p)
    <h3>{{ $p->name }}</h3>
    <p>No HP: {{ $p->phone }}</p>

    <h4>Detail Pasien</h4>
    @if($p->detail)
        <p>Alamat: {{ $p->detail->address }}</p>
        <p>Tanggal Lahir: {{ $p->detail->birth_date }}</p>
        <p>No BPJS: {{ $p->detail->bpjs_number }}</p>
    @else
        <form method="POST" action="/patients/{{ $p->id }}/detail">
            @csrf
            <input type="text" name="address" placeholder="Alamat" required>
            <input type="date" name="birth_date" required>
            <input type="text" name="bpjs_number" placeholder="BPJS" required>
            <button type="submit">Tambah Detail</button>
        </form>
    @endif

    <h4>Rekam Medis</h4>
    <ul>
        @foreach($p->medicalRecords as $m)
            <li>
                {{ $m->checkup_date }} —
                {{ $m->diagnosis }} —
                {{ $m->treatment }}
            </li>
        @endforeach
    </ul>

    <form method="POST" action="/patients/{{ $p->id }}/medical">
        @csrf
        <input type="date" name="checkup_date" required>
        <input type="text" name="diagnosis" placeholder="Diagnosa" required>
        <input type="text" name="treatment" placeholder="Tindakan" required>
        <button type="submit">Tambah Rekam Medis</button>
    </form>

    <hr>
@endforeach

</body>
</html>
