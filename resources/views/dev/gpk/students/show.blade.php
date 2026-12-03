<x-layouts.preview :role="$role" :roles="$previewRoles" active="students" title="Detail Siswa ABK">
    <x-preview.topbar title="Detail Siswa ABK" subtitle="Profil, data wali, pendamping, dan perkembangan terverifikasi siswa." :profile="$profile" />
    <x-preview.breadcrumbs :home="route('dev.gpk.dashboard')" :items="[['Data Siswa', route('dev.gpk.students.index')], [$siswa->nama_siswa, null]]" />
    <section class="abk-panel abk-gpk-student-hero">
        <div class="abk-student-identity"><x-preview.student-avatar :student="$siswa" /><div><h2>{{ $siswa->nama_siswa }}</h2><p>{{ $siswa->kelas?->nama_kelas ?: 'Tanpa kelas' }} · NIS {{ $siswa->nis }}</p><span class="abk-need-pill">{{ $siswa->kebutuhan_khusus ?: 'Belum dicatat' }}</span></div></div>
        <div class="abk-gpk-student-meta">
            <div><small>GPK</small><strong>{{ $gpk->nama }}</strong></div>
            <div><small>Tim Inklusi / Pendamping</small><strong>{{ $siswa->relasiPendampingSiswa->filter(fn ($relasi) => $relasi->pendamping?->role?->nama_role === 'Tim Inklusi')->pluck('pendamping.nama')->filter()->join(', ') ?: '—' }}</strong></div>
            <div><small>Orang Tua / Wali</small><strong>{{ $siswa->relasiOrangTuaSiswa->map(fn ($relasi) => $relasi->orangTua?->pengguna?->nama)->filter()->join(', ') ?: '—' }}</strong></div>
        </div>
    </section>
    @if (session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
    <div class="abk-gpk-page-actions"><a class="abk-button text-decoration-none" href="{{ route('dev.gpk.students.notes.create', $siswa) }}">Tambah Catatan Pendampingan</a></div>
    <h2 class="abk-section-heading">Catatan Pendampingan GPK</h2>
    <p class="abk-section-description">Catatan internal pendampingan yang dibuat oleh GPK siswa ini.</p>
    <section class="abk-panel abk-gpk-source-list mb-4">
        @forelse ($gpkNotes as $note)
            <article class="abk-gpk-source-item"><div><strong>{{ $note->tanggal_catatan->locale('id')->translatedFormat('d M Y') }} · {{ $note->gpk?->nama ?: 'GPK' }}</strong><p>{{ $note->catatan }}</p>@if ($note->tindak_lanjut)<small><strong>Tindak lanjut:</strong> {{ $note->tindak_lanjut }}</small>@endif</div></article>
        @empty
            <div class="abk-empty-state"><h3>Belum ada catatan pendampingan GPK</h3><p>Tambahkan catatan dari kegiatan pendampingan siswa ini.</p></div>
        @endforelse
    </section>
    <h2 class="abk-section-heading">Perkembangan terverifikasi</h2>
    <p class="abk-section-description">Catatan yang disetujui GPK langsung tersedia bagi Orang Tua/Wali.</p>
    <section class="abk-panel overflow-hidden"><div class="table-responsive"><table class="table abk-table align-middle">
        <thead><tr><th>Tanggal</th><th>Sumber</th><th>Ketersediaan</th><th>Aksi</th></tr></thead>
        <tbody>@forelse($history as $item)<tr>
            <td>{{ $item['date']->locale('id')->translatedFormat('d M Y') }}</td><td>{{ $item['source'] }}</td>
            <td>Tersedia untuk Orang Tua</td>
            <td><a class="abk-button text-decoration-none" href="{{ route('dev.gpk.notes.show', ['type'=>$item['type'],'id'=>$item['note']->getKey()]) }}">Lihat Catatan</a></td>
        </tr>@empty<tr><td colspan="4" class="abk-empty-cell">Belum ada perkembangan terverifikasi.</td></tr>@endforelse</tbody>
    </table></div></section>
    <x-preview.pagination :paginator="$history" />
</x-layouts.preview>
