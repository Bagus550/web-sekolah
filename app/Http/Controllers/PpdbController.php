<?php

namespace App\Http\Controllers;

use App\Models\PpdbPeriod;
use App\Models\PpdbRegistration;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PpdbController extends Controller
{
    public function index()
    {
        $activePeriod = PpdbPeriod::where('is_active', true)->first();
        $settings = SiteSetting::all()->pluck('value', 'key');
        return view('ppdb.index', compact('activePeriod', 'settings'));
    }

    public function register()
    {
        $activePeriod = PpdbPeriod::where('is_active', true)->first();
        if (!$activePeriod) {
            return redirect()->route('ppdb.index')->with('warning', 'Pendaftaran PPDB saat ini sedang belum dibuka.');
        }

        return view('ppdb.register', compact('activePeriod'));
    }

    public function store(Request $request)
    {
        $activePeriod = PpdbPeriod::where('is_active', true)->firstOrFail();

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'nisn' => 'required|string|max:20',
            'nik' => 'nullable|string|max:20',
            'gender' => 'required|in:L,P',
            'birth_place' => 'required|string|max:100',
            'birth_date' => 'required|date',
            'religion' => 'required|string|max:50',
            'address' => 'required|string',
            'school_origin' => 'required|string|max:255',
            'program_choice' => 'required|in:reguler,full_day,pesantren',
            'parent_name' => 'required|string|max:255',
            'parent_phone' => 'required|string|max:25',
            'parent_job' => 'nullable|string|max:100',
            'parent_address' => 'nullable|string',
            'file_kk' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'file_akta' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'file_raport' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $year = (int) date('Y');
        $regNumber = PpdbRegistration::generateRegistrationNumber($year);

        $data = $validated;
        $data['period_id'] = $activePeriod->id;
        $data['registration_number'] = $regNumber;
        $data['status'] = 'pending';

        if ($request->hasFile('file_kk')) {
            $data['file_kk'] = $request->file('file_kk')->store('ppdb/kk', 'public');
        }
        if ($request->hasFile('file_akta')) {
            $data['file_akta'] = $request->file('file_akta')->store('ppdb/akta', 'public');
        }
        if ($request->hasFile('file_raport')) {
            $data['file_raport'] = $request->file('file_raport')->store('ppdb/raport', 'public');
        }

        $registration = PpdbRegistration::create($data);

        return redirect()->route('ppdb.success', ['number' => $registration->registration_number])
            ->with('success', 'Pendaftaran berhasil dikirim! Silakan simpan nomor pendaftaran Anda.');
    }

    public function success($number)
    {
        $registration = PpdbRegistration::where('registration_number', $number)->firstOrFail();
        return view('ppdb.success', compact('registration'));
    }

    public function check(Request $request)
    {
        $registration = null;
        if ($request->filled('search')) {
            $query = trim($request->search);
            $registration = PpdbRegistration::where('registration_number', $query)
                ->orWhere('nisn', $query)
                ->with('period')
                ->first();
        }

        return view('ppdb.check', compact('registration'));
    }

    public function printProof($number)
    {
        $registration = PpdbRegistration::where('registration_number', $number)->with('period')->firstOrFail();
        $settings = SiteSetting::all()->pluck('value', 'key');
        return view('ppdb.print', compact('registration', 'settings'));
    }
}
