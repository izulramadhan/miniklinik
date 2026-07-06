
<div class="mb-3">
        <label class="form-label fw-semibold">Tanggal Daftar</label>
        <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror"
               value="{{ old('tanggal', $kunjungan->tanggal ?? '') }}">
        @error('tanggal')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

<div class="mb-3">
    <label class="form-label fw-semibold">Pasien <span class="text-danger">*</span></label>
    <select name="pasien_id" class="form-select @error('pasien_id') is-invalid @enderror">
        <option value="">-- Pilih Pasien --</option>
        @foreach($pasienList as $p)
            <option value="{{ $p->id }}" {{ old('pasien_id', $kunjungan->pasien_id ?? '') == $p->id ? 'selected' : '' }}>
                {{ $p->nama }} ({{ $p->no_rm }})
            </option>
        @endforeach
    </select>
    @error('pasien_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Dokter <span class="text-danger">*</span></label>
    <select name="dokter_id" class="form-select @error('dokter_id') is-invalid @enderror">
        <option value="">-- Pilih Dokter --</option>
        @foreach($dokterList as $d)
            <option value="{{ $d->id }}" {{ old('dokter_id', $kunjungan->dokter_id ?? '') == $d->id ? 'selected' : '' }}>
                {{ $d->nama }}
            </option>
        @endforeach
    </select>
    @error('dokter_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Diagnosa / ICD 10</label>
    <select name="diagnosis" class="form-select @error('diagnosis') is-invalid @enderror">
        <option value="">-- Pilih Diagnosa --</option>
        @foreach($diagnosisList as $diagnosis)
            <option value="{{ $diagnosis->id }}" {{ old('diagnosis', $kunjungan->diagnosis ?? '') == $diagnosis->id ? 'selected' : '' }}>
                {{ $diagnosis->nama }} ({{ $diagnosis->kode }})
            </option>
        @endforeach
    </select>
    @error('diagnosis')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Keluhan</label>
    <textarea name="keluhan" class="form-control @error('keluhan') is-invalid @enderror"
              rows="2" placeholder="Keluhan pasien">{{ old('keluhan', $kunjungan->keluhan ?? '') }}</textarea>
    @error('keluhan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Biaya</label>
    <input type="number" name="biaya" class="form-control @error('biaya') is-invalid @enderror"
           value="{{ old('biaya', $kunjungan->biaya ?? '') }}" placeholder="Biaya kunjungan">
    @error('biaya')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Status</label>
    <select name="status" class="form-select @error('status') is-invalid @enderror">
        <option value="">-- Pilih Status --</option>
        <option value="pending" {{ old('status', $kunjungan->status ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="completed" {{ old('status', $kunjungan->status ?? '') == 'completed' ? 'selected' : '' }}>Completed</option>
        <option value="cancelled" {{ old('status', $kunjungan->status ?? '') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

