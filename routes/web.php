<?php

use App\Http\Controllers\AppSettingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\JadwalMadingController;
use App\Http\Controllers\KurikulumController;
use App\Http\Controllers\LabelUjianController;
use App\Http\Controllers\MappingController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\PengawasUjianController;
use App\Http\Controllers\PeriodeAkademikController;
use App\Http\Controllers\RekapDosenController;
use App\Http\Controllers\RoomFinderController;
use App\Http\Controllers\RpsConverterController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SuratTugasController;
use App\Http\Controllers\TimetableController;
use Illuminate\Support\Facades\Route;

// Public Form: Pencatatan Kehadiran Pengawas Ujian (UTS & UAS)
Route::get('/form-pengawas', [PengawasUjianController::class, 'publicForm'])->name('pengawas-ujian.public');
Route::post('/form-pengawas', [PengawasUjianController::class, 'publicStore'])
    ->middleware('throttle:15,1')
    ->name('pengawas-ujian.public.store');

// Authentication (Guest Only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('login.attempt');
});

// Logout (Authenticated Only)
Route::post('/logout', [AuthController::class, 'destroy'])->name('logout')->middleware('auth');

// Protected Application Routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Room Availability Finder
    Route::get('/room-finder', [RoomFinderController::class, 'index'])->name('room-finder.index');

    // Schedule Editor
    Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
    Route::get('/schedules/check-conflict', [ScheduleController::class, 'checkConflict'])->name('schedules.check-conflict');
    Route::post('/schedules', [ScheduleController::class, 'store'])->name('schedules.store');
    Route::put('/schedules/{jadwal}', [ScheduleController::class, 'update'])->name('schedules.update');
    Route::delete('/schedules/{jadwal}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');
    Route::post('/schedules/bulk-update', [ScheduleController::class, 'bulkUpdate'])->name('schedules.bulk-update');
    Route::post('/schedules/bulk-delete', [ScheduleController::class, 'bulkDelete'])->name('schedules.bulk-delete');
    Route::post('/schedules/bulk-store', [ScheduleController::class, 'bulkStore'])->name('schedules.bulk-store');
    Route::post('/schedules/sync', [ScheduleController::class, 'sync'])->name('schedules.sync');

    // Timetable Visual Matrix
    Route::get('/timetable', [TimetableController::class, 'index'])->name('timetable.index');

    // Cetak Jadwal Kuliah Siap Mading (A4 Landscape Print)
    Route::get('/jadwal-mading', [JadwalMadingController::class, 'index'])->name('jadwal-mading.index');

    // Cetak Label Amplop Ujian UTS & UAS
    Route::get('/label-ujian', [LabelUjianController::class, 'index'])->name('label-ujian.index');

    // Pencatatan & Rekap Pengawas Ujian (UTS & UAS)
    Route::get('/pengawas-ujian', [PengawasUjianController::class, 'index'])->name('pengawas-ujian.index');
    Route::post('/pengawas-ujian', [PengawasUjianController::class, 'store'])->name('pengawas-ujian.store');
    Route::delete('/pengawas-ujian/{pengawasUjian}', [PengawasUjianController::class, 'destroy'])->name('pengawas-ujian.destroy');
    Route::get('/pengawas-ujian/export', [PengawasUjianController::class, 'exportCsv'])->name('pengawas-ujian.export');

    // Rekap Beban Mengajar Dosen
    Route::get('/rekap-dosen', [RekapDosenController::class, 'index'])->name('rekap-dosen.index');

    // Surat Tugas Mengajar Dosen (Print / PDF)
    Route::get('/surat-tugas', [SuratTugasController::class, 'index'])->name('surat-tugas.index');
    Route::get('/surat-tugas/dosen/{dosen}', [SuratTugasController::class, 'show'])->name('surat-tugas.show');

    // Smart Mapping Center
    Route::get('/mapping', [MappingController::class, 'index'])->name('mapping.index');
    Route::post('/mapping/synonyms', [MappingController::class, 'storeSynonym'])->name('mapping.synonyms.store');
    Route::delete('/mapping/synonyms/{synonym}', [MappingController::class, 'destroySynonym'])->name('mapping.synonyms.destroy');

    // Master Dosen (Legacy & quick drawer API)
    Route::post('/dosens', [DosenController::class, 'store'])->name('dosens.store');
    Route::post('/dosens/alias', [DosenController::class, 'storeAlias'])->name('dosens.alias.store');

    // Master Data Hub (Dosen, Ruangan, Slot Waktu)
    Route::get('/master-data', [MasterDataController::class, 'index'])->name('master.index');

    // Master Dosen Management
    Route::post('/master/dosen', [MasterDataController::class, 'storeDosen'])->name('master.dosen.store');
    Route::put('/master/dosen/{dosen}', [MasterDataController::class, 'updateDosen'])->name('master.dosen.update');
    Route::delete('/master/dosen/{dosen}', [MasterDataController::class, 'destroyDosen'])->name('master.dosen.destroy');
    Route::post('/master/dosen/{dosen}/alias', [MasterDataController::class, 'storeDosenAlias'])->name('master.dosen.alias.store');
    Route::delete('/master/dosen/alias/{alias}', [MasterDataController::class, 'destroyDosenAlias'])->name('master.dosen.alias.destroy');

    // Master Ruangan Management
    Route::post('/master/ruangan', [MasterDataController::class, 'storeRuangan'])->name('master.ruangan.store');
    Route::put('/master/ruangan/{ruangan}', [MasterDataController::class, 'updateRuangan'])->name('master.ruangan.update');
    Route::delete('/master/ruangan/{ruangan}', [MasterDataController::class, 'destroyRuangan'])->name('master.ruangan.destroy');

    // Master Slot Waktu (Sesi Kuliah) Management
    Route::post('/master/slot-waktu', [MasterDataController::class, 'storeSlot'])->name('master.slot.store');
    Route::put('/master/slot-waktu/{slot}', [MasterDataController::class, 'updateSlot'])->name('master.slot.update');
    Route::delete('/master/slot-waktu/{slot}', [MasterDataController::class, 'destroySlot'])->name('master.slot.destroy');
    Route::patch('/master/slot-waktu/{slot}/toggle', [MasterDataController::class, 'toggleSlot'])->name('master.slot.toggle');

    // Master Program Studi (Prodi) Management
    Route::post('/master/prodi', [MasterDataController::class, 'storeProdi'])->name('master.prodi.store');
    Route::put('/master/prodi/{prodi}', [MasterDataController::class, 'updateProdi'])->name('master.prodi.update');
    Route::delete('/master/prodi/{prodi}', [MasterDataController::class, 'destroyProdi'])->name('master.prodi.destroy');

    // Master Kelas Kuliah (Rombongan Belajar) Management
    Route::post('/master/kelas', [MasterDataController::class, 'storeKelas'])->name('master.kelas.store');
    Route::put('/master/kelas/{kelas}', [MasterDataController::class, 'updateKelas'])->name('master.kelas.update');
    Route::delete('/master/kelas/{kelas}', [MasterDataController::class, 'destroyKelas'])->name('master.kelas.destroy');

    // Periode Akademik & Tahun Ajaran (Dedicated Page & Global Settings)
    Route::get('/periode-akademik', [PeriodeAkademikController::class, 'index'])->name('periode.index');
    Route::post('/periode-akademik', [PeriodeAkademikController::class, 'store'])->name('periode.store');
    Route::put('/periode-akademik/{periode}', [PeriodeAkademikController::class, 'update'])->name('periode.update');
    Route::delete('/periode-akademik/{periode}', [PeriodeAkademikController::class, 'destroy'])->name('periode.destroy');
    Route::patch('/periode-akademik/{periode}/set-active', [PeriodeAkademikController::class, 'setActive'])->name('periode.set-active');
    Route::patch('/periode-akademik/{periode}/toggle-lock', [PeriodeAkademikController::class, 'toggleLock'])->name('periode.toggle-lock');

    // Backward-compatible alias for master.periode routes
    Route::post('/master/periode', [PeriodeAkademikController::class, 'store'])->name('master.periode.store');
    Route::put('/master/periode/{periode}', [PeriodeAkademikController::class, 'update'])->name('master.periode.update');
    Route::delete('/master/periode/{periode}', [PeriodeAkademikController::class, 'destroy'])->name('master.periode.destroy');
    Route::patch('/master/periode/{periode}/set-active', [PeriodeAkademikController::class, 'setActive'])->name('master.periode.set-active');
    Route::patch('/master/periode/{periode}/toggle-lock', [PeriodeAkademikController::class, 'toggleLock'])->name('master.periode.toggle-lock');

    // Kurikulum & Mata Kuliah Management
    Route::get('/kurikulum', [KurikulumController::class, 'index'])->name('kurikulum.index');
    Route::get('/kurikulum/template', [KurikulumController::class, 'downloadTemplate'])->name('kurikulum.template');
    Route::post('/kurikulum/import', [KurikulumController::class, 'import'])->name('kurikulum.import');
    Route::post('/kurikulum', [KurikulumController::class, 'store'])->name('kurikulum.store');
    Route::put('/kurikulum/{mataKuliah}', [KurikulumController::class, 'update'])->name('kurikulum.update');
    Route::delete('/kurikulum/{mataKuliah}', [KurikulumController::class, 'destroy'])->name('kurikulum.destroy');
    Route::post('/kurikulum/bulk-set', [KurikulumController::class, 'bulkSetKurikulum'])->name('kurikulum.bulk-set');
    Route::post('/kurikulum/rps/extract', [RpsConverterController::class, 'extract'])->name('kurikulum.rps.extract');
    Route::get('/kurikulum/{mataKuliah}/rps', [RpsConverterController::class, 'show'])->name('kurikulum.rps.show');
    Route::post('/kurikulum/rps/save', [RpsConverterController::class, 'save'])->name('kurikulum.rps.save');
    Route::post('/kurikulum/rps/export-excel', [RpsConverterController::class, 'exportExcel'])->name('kurikulum.rps.export-excel');
    Route::post('/kurikulum/rps/export-header-excel', [RpsConverterController::class, 'exportHeaderExcel'])->name('kurikulum.rps.export-header-excel');
    Route::post('/kurikulum/rps/export-docx', [RpsConverterController::class, 'exportDocx'])->name('kurikulum.rps.export-docx');

    // Export SIAKAD
    Route::get('/export/{prodi}', [ExportController::class, 'download'])->name('export.download');
    Route::get('/export-all', [ExportController::class, 'downloadAll'])->name('export.download-all');

    // Pengaturan Aplikasi (Logo & Nama PT)
    Route::get('/pengaturan', [AppSettingController::class, 'index'])->name('pengaturan.index');
    Route::post('/pengaturan', [AppSettingController::class, 'update'])->name('pengaturan.update');
    Route::post('/pengaturan/reset-logo', [AppSettingController::class, 'resetLogo'])->name('pengaturan.reset-logo');
});
