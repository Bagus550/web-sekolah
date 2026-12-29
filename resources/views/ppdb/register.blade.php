@extends('layouts.app')

@section('title', 'Formulir Pendaftaran Siswa Baru - MTs Ma\'arif NU 01 Sidareja')

@section('content')
<div class="bg-gradient-to-r from-emerald-950 via-emerald-900 to-teal-950 text-white py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-2">
        <span class="text-xs font-bold text-amber-400 uppercase tracking-wider">Formulir Pendaftaran Online</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Pendaftaran Siswa Baru T.P 2026/2027</h1>
        <p class="text-xs sm:text-sm text-emerald-200/80">Silakan isi formulir dengan data yang valid dan sesuai dokumen resmi (KK / Akta).</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <form action="{{ route('ppdb.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/80 shadow-sm space-y-8">
        @csrf

        <!-- 1. Pilihan Program -->
        <div class="space-y-4">
            <h3 class="text-base font-bold text-slate-900 border-l-4 border-emerald-600 pl-3">1. Pilihan Program Pendidikan</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <label class="p-4 rounded-2xl border-2 border-slate-200 hover:border-emerald-600 cursor-pointer flex flex-col justify-between space-y-2 has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/50">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-sm text-slate-900">Program Reguler</span>
                        <input type="radio" name="program_choice" value="reguler" class="text-emerald-600 focus:ring-emerald-500" checked>
                    </div>
                    <span class="text-[11px] text-slate-500">Kurikulum Nasional & Kemenag (Pulang Siang)</span>
                </label>

                <label class="p-4 rounded-2xl border-2 border-slate-200 hover:border-emerald-600 cursor-pointer flex flex-col justify-between space-y-2 has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/50">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-sm text-slate-900">Full Day School</span>
                        <input type="radio" name="program_choice" value="full_day" class="text-emerald-600 focus:ring-emerald-500">
                    </div>
                    <span class="text-[11px] text-slate-500">Penguatan Tahfidz & Bimbel Terpadu (Sore)</span>
                </label>

                <label class="p-4 rounded-2xl border-2 border-slate-200 hover:border-emerald-600 cursor-pointer flex flex-col justify-between space-y-2 has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/50">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-sm text-slate-900">Integrasi Pesantren</span>
                        <input type="radio" name="program_choice" value="pesantren" class="text-emerald-600 focus:ring-emerald-500">
                    </div>
                    <span class="text-[11px] text-slate-500">Boarding School (PP. Hidayatul Mubtadi-in / El-Firdaus)</span>
                </label>
            </div>
        </div>

        <!-- 2. Data Calon Siswa -->
        <div class="space-y-4 pt-4 border-t border-slate-100">
            <h3 class="text-base font-bold text-slate-900 border-l-4 border-emerald-600 pl-3">2. Identitas Calon Siswa</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2 space-y-1">
                    <label class="block text-xs font-semibold text-slate-700">Nama Lengkap Siswa *</label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}" required placeholder="Sesuai akta kelahiran" class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-emerald-600">
                    @error('full_name')<p class="text-red-500 text-[11px]">{{ $message }}</p>@enderror
                </div>

                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-slate-700">NISN (Nomor Induk Siswa Nasional) *</label>
                    <input type="text" name="nisn" value="{{ old('nisn') }}" required placeholder="10 digit nomor NISN" class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-emerald-600">
                    @error('nisn')<p class="text-red-500 text-[11px]">{{ $message }}</p>@enderror
                </div>

                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-slate-700">NIK (Nomor Induk Kependudukan)</label>
                    <input type="text" name="nik" value="{{ old('nik') }}" placeholder="16 digit dari KK" class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-emerald-600">
                </div>

                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-slate-700">Jenis Kelamin *</label>
                    <select name="gender" required class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-emerald-600">
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>

                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-slate-700">Agama *</label>
                    <input type="text" name="religion" value="Islam" required class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-emerald-600">
                </div>

                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-slate-700">Tempat Lahir *</label>
                    <input type="text" name="birth_place" value="{{ old('birth_place') }}" required placeholder="Contoh: Cilacap" class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-emerald-600">
                </div>

                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-slate-700">Tanggal Lahir *</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date') }}" required class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-emerald-600">
                </div>

                <div class="sm:col-span-2 space-y-1">
                    <label class="block text-xs font-semibold text-slate-700">Asal Sekolah (SD/MI) *</label>
                    <input type="text" name="school_origin" value="{{ old('school_origin') }}" required placeholder="Contoh: MI Ma'arif Sudagaran / SD Negeri 1 Sidareja" class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-emerald-600">
                </div>

                <div class="sm:col-span-2 space-y-1">
                    <label class="block text-xs font-semibold text-slate-700">Alamat Tempat Tinggal Lengkap *</label>
                    <textarea name="address" rows="2" required placeholder="Dusun/Jalan, RT/RW, Desa, Kecamatan, Kabupaten" class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-emerald-600">{{ old('address') }}</textarea>
                </div>
            </div>
        </div>

        <!-- 3. Data Orang Tua / Wali -->
        <div class="space-y-4 pt-4 border-t border-slate-100">
            <h3 class="text-base font-bold text-slate-900 border-l-4 border-emerald-600 pl-3">3. Data Orang Tua / Wali</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-slate-700">Nama Orang Tua / Wali *</label>
                    <input type="text" name="parent_name" value="{{ old('parent_name') }}" required placeholder="Nama Ayah/Ibu/Wali" class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-emerald-600">
                </div>

                <div class="space-y-1">
                    <label class="block text-xs font-semibold text-slate-700">No. WhatsApp / HP Orang Tua *</label>
                    <input type="tel" name="parent_phone" value="{{ old('parent_phone') }}" required placeholder="Contoh: 085726123456" class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-emerald-600">
                    <p class="text-[10px] text-slate-400">Penting: Untuk konfirmasi dan pengumuman panitia.</p>
                </div>

                <div class="sm:col-span-2 space-y-1">
                    <label class="block text-xs font-semibold text-slate-700">Pekerjaan Orang Tua</label>
                    <input type="text" name="parent_job" value="{{ old('parent_job') }}" placeholder="Contoh: Wiraswasta / Petani / PNS" class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-300 focus:outline-none focus:border-emerald-600">
                </div>
            </div>
        </div>

        <!-- 4. Upload Berkas (Opsional Online) -->
        <div class="space-y-4 pt-4 border-t border-slate-100">
            <h3 class="text-base font-bold text-slate-900 border-l-4 border-emerald-600 pl-3">4. Upload Berkas Pendukung (Opsional)</h3>
            <p class="text-xs text-slate-500">Berkas dapat diunggah sekarang (PDF/Foto JPG maks. 2MB) atau diserahkan saat verifikasi langsung ke madrasah.</p>
            
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                    <label class="block text-xs font-bold text-slate-700">Foto / Scan Kartu Keluarga (KK)</label>
                    <input type="file" name="file_kk" accept=".pdf,image/*" class="text-[11px] text-slate-500">
                </div>

                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                    <label class="block text-xs font-bold text-slate-700">Foto / Scan Akta Kelahiran</label>
                    <input type="file" name="file_akta" accept=".pdf,image/*" class="text-[11px] text-slate-500">
                </div>

                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                    <label class="block text-xs font-bold text-slate-700">Surat Keterangan Lulus / Raport</label>
                    <input type="file" name="file_raport" accept=".pdf,image/*" class="text-[11px] text-slate-500">
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
            <span class="text-xs text-slate-500 text-center sm:text-left">
                Dengan menekan tombol di bawah, Anda menyatakan data yang diisi adalah benar.
            </span>
            <button type="submit" class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm shadow-md transition">
                <i class="fa-solid fa-paper-plane mr-2"></i>Kirim Pendaftaran
            </button>
        </div>
    </form>
</div>
@endsection
