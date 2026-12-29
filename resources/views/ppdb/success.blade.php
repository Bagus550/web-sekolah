@extends('layouts.app')

@section('title', 'Pendaftaran Berhasil - MTs Ma\'arif NU 01 Sidareja')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-16">
    <div class="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200 text-center space-y-6 shadow-sm">
        
        <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-3xl mx-auto shadow-sm">
            <i class="fa-solid fa-check"></i>
        </div>

        <div class="space-y-2">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Alhamdulillah, Pendaftaran Berhasil!</h1>
            <p class="text-xs sm:text-sm text-slate-600 max-w-md mx-auto">
                Data calon siswa telah tersimpan dalam sistem Penerimaan Peserta Didik Baru (PPDB) MTs Ma'arif NU 01 Sidareja.
            </p>
        </div>

        <!-- No Registrasi Badge -->
        <div class="p-6 rounded-2xl bg-emerald-50 border-2 border-dashed border-emerald-300 space-y-2">
            <span class="text-xs text-emerald-800 font-bold uppercase tracking-wider">Nomor Pendaftaran Resmi</span>
            <div class="text-2xl sm:text-3xl font-extrabold text-emerald-950 font-mono tracking-wider">
                {{ $registration->registration_number }}
            </div>
            <p class="text-[11px] text-emerald-700">Simpan nomor ini untuk melakukan pengecekan status dan verifikasi berkas.</p>
        </div>

        <!-- Ringkasan Data -->
        <div class="text-left text-xs bg-slate-50 p-4 rounded-xl border border-slate-100 space-y-2">
            <div class="flex justify-between">
                <span class="text-slate-500">Nama Siswa:</span>
                <span class="font-bold text-slate-800">{{ $registration->full_name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">NISN:</span>
                <span class="font-bold text-slate-800">{{ $registration->nisn }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Pilihan Program:</span>
                <span class="font-bold text-emerald-700 capitalize">{{ $registration->program_choice }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Asal SD/MI:</span>
                <span class="font-bold text-slate-800">{{ $registration->school_origin }}</span>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
            <a href="{{ route('ppdb.print', $registration->registration_number) }}" target="_blank" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow transition">
                <i class="fa-solid fa-print mr-2"></i>Cetak Bukti Pendaftaran
            </a>
            <a href="https://wa.me/6285726123456?text=Assalamu'alaikum%20Panitia%20PPDB%20MTs%20NU%201%20Sidareja,%20saya%20sudah%20mendaftar%20dengan%20nomor%20{{ $registration->registration_number }}%20atas%20nama%20{{ urlencode($registration->full_name) }}." target="_blank" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-300 font-bold text-xs hover:bg-emerald-100 transition">
                <i class="fa-brands fa-whatsapp mr-1.5 text-emerald-600"></i>Konfirmasi via WA
            </a>
        </div>

    </div>
</div>
@endsection
