@extends('layouts.app')

@section('title', 'Data Kunjungan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Kunjungan</h4>
    <a href="{{ route('kunjungan.create') }}" class="btn btn-primary btn-sm">+ Tambah Kunjungan</a>
</div>

@if(session('ok'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('ok') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-body border-bottom">
        <div class="row justify-content-end">
            <div class="col-12 col-md-4 col-lg-3">
                <input type="text" id="searchKunjungan" class="form-control form-control-sm" placeholder="Cari kunjungan...">
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="kunjunganTable">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Nama Pasien</th>
                    <th>Nama Dokter</th>
                    <th>Keluhan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kunjungan as $p)
                <tr>
                    <td><span class="badge bg-secondary">{{ $p->tanggal }}</span></td>
                    <td>{{ $p->pasien->nama ?? '-' }}</td>
                    <td>{{ $p->dokter->nama ?? '-' }}</td>
                    <td>{{ $p->keluhan ?? '-' }}</td>
                    <td>{{ $p->status ?? '-' }}</td>
                    <td class="text-end">
                        <a href="{{ url('/api/pasien/' . $p->id . '/kunjungan') }}" class="btn btn-info btn-sm" target="_blank" rel="noopener">Cek JSON</a>
                        <a href="{{ route('kunjungan.edit', $p) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('kunjungan.destroy', $p) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus kunjungan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Belum ada data kunjungan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $kunjungan->links() }}
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('searchKunjungan');
    const table = document.getElementById('kunjunganTable');
    if (!input || !table) return;

    const rows = Array.from(table.querySelectorAll('tbody tr'));

    input.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        let visibleCount = 0;

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            const isMatch = text.includes(keyword);
            row.style.display = isMatch ? '' : 'none';
            if (isMatch) visibleCount++;
        });

        const emptyRow = table.querySelector('tbody tr td[colspan]');
        if (emptyRow) {
            emptyRow.parentElement.style.display = visibleCount === 0 ? '' : 'none';
        }
    });
});
</script>
@endsection
