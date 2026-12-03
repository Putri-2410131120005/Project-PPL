<x-layouts.preview :role="$role" :roles="$previewRoles" active="students" title="Tambah Catatan Pendampingan">
    <x-preview.topbar title="Tambah Catatan Pendampingan" subtitle="Catat pendampingan untuk siswa yang menjadi dampingan Anda." :profile="$profile" />
    <x-preview.breadcrumbs :home="route('dev.gpk.dashboard')" :items="[['Data Siswa', route('dev.gpk.students.index')], [$siswa->nama_siswa, route('dev.gpk.students.show', $siswa)], ['Tambah Catatan Pendampingan', null]]" />
    <section class="abk-panel abk-gpk-editor">
        <div class="mb-3"><strong>{{ $siswa->nama_siswa }}</strong><div class="text-muted small">{{ $siswa->kelas?->nama_kelas ?: 'Tanpa kelas' }}</div></div>
        <form method="POST" action="{{ route('dev.gpk.students.notes.store', $siswa) }}">
            @csrf
            <div class="mb-3"><label class="form-label" for="tanggal_catatan">Tanggal pendampingan</label><input class="form-control" type="date" id="tanggal_catatan" name="tanggal_catatan" value="{{ old('tanggal_catatan', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required>@error('tanggal_catatan')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label" for="catatan">Catatan pendampingan</label><textarea class="form-control" id="catatan" name="catatan" rows="6" maxlength="10000" required>{{ old('catatan') }}</textarea>@error('catatan')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label" for="tindak_lanjut">Tindak lanjut (opsional)</label><textarea class="form-control" id="tindak_lanjut" name="tindak_lanjut" rows="4" maxlength="5000">{{ old('tindak_lanjut') }}</textarea>@error('tindak_lanjut')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <div class="d-flex gap-2"><button class="abk-button" type="submit">Simpan Catatan</button><a class="abk-filter" href="{{ route('dev.gpk.students.show', $siswa) }}">Batal</a></div>
        </form>
    </section>
</x-layouts.preview>
