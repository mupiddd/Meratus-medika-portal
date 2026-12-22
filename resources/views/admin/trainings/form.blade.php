@extends('layouts.admin')

@section('title', $isEdit ? 'Edit Jadwal Pelatihan' : 'Tambah Jadwal Pelatihan')
@section('page_title', $isEdit ? 'Edit Jadwal Pelatihan & Sertifikasi' : 'Tambah Jadwal Pelatihan & Sertifikasi')

@section('content')
    <div class="bg-white rounded-3xl border border-obsidian/10 p-6 sm:p-8 max-w-4xl">
        @if($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1">
                @foreach($errors->all() as $error)
                    <p>&bull; {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ $isEdit ? route('admin.trainings.update', $training) : route('admin.trainings.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @if($isEdit) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Judul Pelatihan / Sertifikasi *</label>
                    <input id="title" name="title" type="text" value="{{ old('title', $training->title) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label for="certification_type" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Jenis Sertifikasi *</label>
                    <input id="certification_type" name="certification_type" type="text" value="{{ old('certification_type', $training->certification_type) }}" placeholder="Sertifikasi Nasional / Uji Kompetensi BNSP" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label for="study_program_id" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Program Studi Terkait</label>
                    <select id="study_program_id" name="study_program_id" class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                        <option value="">Lintas Program Studi</option>
                        @foreach($studyPrograms as $prog)
                            <option value="{{ $prog->id }}" @selected(old('study_program_id', $training->study_program_id) == $prog->id)>{{ $prog->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="organizer" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Penyelenggara *</label>
                    <input id="organizer" name="organizer" type="text" value="{{ old('organizer', $training->organizer) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label for="instructor" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Instruktur Utama *</label>
                    <input id="instructor" name="instructor" type="text" value="{{ old('instructor', $training->instructor) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label for="start_date" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Tanggal Mulai *</label>
                    <input id="start_date" name="start_date" type="date" value="{{ old('start_date', optional($training->start_date)->format('Y-m-d')) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label for="end_date" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Tanggal Selesai *</label>
                    <input id="end_date" name="end_date" type="date" value="{{ old('end_date', optional($training->end_date)->format('Y-m-d')) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label for="schedule_time" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Jam Pelaksanaan *</label>
                    <input id="schedule_time" name="schedule_time" type="text" value="{{ old('schedule_time', $training->schedule_time ?: '08.00 - 16.00 WITA') }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label for="location" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Lokasi / Platform *</label>
                    <input id="location" name="location" type="text" value="{{ old('location', $training->location) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label for="mode" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Metode *</label>
                    <select id="mode" name="mode" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                        <option value="offline" @selected(old('mode', $training->mode) === 'offline')>Tatap Muka (Offline)</option>
                        <option value="hybrid" @selected(old('mode', $training->mode) === 'hybrid')>Hybrid</option>
                        <option value="online" @selected(old('mode', $training->mode) === 'online')>Daring (Online)</option>
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Status *</label>
                    <select id="status" name="status" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                        <option value="open" @selected(old('status', $training->status) === 'open')>Pendaftaran Dibuka</option>
                        <option value="ongoing" @selected(old('status', $training->status) === 'ongoing')>Sedang Berlangsung</option>
                        <option value="closed" @selected(old('status', $training->status) === 'closed')>Pendaftaran Ditutup</option>
                        <option value="completed" @selected(old('status', $training->status) === 'completed')>Selesai</option>
                    </select>
                </div>

                <div>
                    <label for="quota" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Kuota Peserta *</label>
                    <input id="quota" name="quota" type="number" min="1" value="{{ old('quota', $training->quota) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label for="fee" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Biaya (Rp, isi 0 jika Gratis) *</label>
                    <input id="fee" name="fee" type="number" min="0" value="{{ old('fee', $training->fee) }}" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>

                <div class="md:col-span-2">
                    <label for="registration_link" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Tautan Pendaftaran (Opsional)</label>
                    <input id="registration_link" name="registration_link" type="url" value="{{ old('registration_link', $training->registration_link) }}" placeholder="https://..." class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Deskripsi Lengkap *</label>
                    <textarea id="description" name="description" rows="4" required class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">{{ old('description', $training->description) }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label for="syllabus" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Silabus / Materi Pelatihan</label>
                    <textarea id="syllabus" name="syllabus" rows="4" class="w-full rounded-xl border border-obsidian/15 bg-alabaster px-4 py-2.5 text-sm">{{ old('syllabus', $training->syllabus) }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label for="poster" class="block text-xs font-semibold uppercase tracking-wider text-muted mb-1.5">Poster / Gambar Pelatihan (JPG/PNG/WebP, maks 2MB)</label>
                    <input id="poster" name="poster" type="file" accept="image/*" class="block w-full text-sm text-muted">
                    @if($training->poster_url)
                        <img src="{{ $training->poster_url }}" alt="Poster saat ini" class="mt-3 h-28 rounded-xl border border-obsidian/10 object-cover">
                    @endif
                </div>

                <div class="md:col-span-2">
                    <label class="inline-flex items-center gap-2 text-sm text-ink">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $training->is_featured)) class="rounded border-obsidian/20">
                        <span>Tampilkan sebagai Pelatihan Unggulan di Beranda</span>
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-obsidian/10 flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 rounded-full bg-obsidian text-alabaster text-sm font-semibold hover:bg-obsidian-soft transition">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Jadwal' }}
                </button>
                <a href="{{ route('admin.trainings.index') }}" class="px-5 py-2.5 rounded-full border border-obsidian/15 text-sm font-semibold text-muted hover:text-obsidian">Batal</a>
            </div>
        </form>
    </div>
@endsection
