<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/welcome', function () {
  return view('welcome');
});

Route::get('/clear-cache', function () {
  Artisan::call('config:clear');
  Artisan::call('cache:clear');
  Artisan::call('config:cache');
  return 'DONE';
});

Auth::routes();
Route::get('/login/cek_email/json', 'UserController@cek_email');
Route::get('/login/cek_password/json', 'UserController@cek_password');
Route::post('/cek-email', 'UserController@email')->name('cek-email')->middleware('guest');
Route::get('/reset/password/{id}', 'UserController@password')->name('reset.password')->middleware('guest');
Route::patch('/reset/password/update/{id}', 'UserController@update_password')->name('reset.password.update')->middleware('guest');

Route::middleware(['auth'])->group(function () {
  Route::get('/', 'HomeController@index')->name('home');
  Route::get('/home', 'HomeController@index')->name('home');
  Route::get('/absensi/siswa/scan', 'AbsensiSiswaController@scanner')->name('absensi.siswa.scan');
  Route::post('/absensi/siswa/simpan', 'AbsensiSiswaController@simpan')->name('absensi.siswa.simpan');
  Route::get('/absensi/siswa/face-data', 'AbsensiSiswaController@getFaceDataset')->name('absensi.siswa.face-data');
  Route::post('/absensi/siswa/save-face-descriptor', 'AbsensiSiswaController@saveFaceDescriptor')->name('absensi.siswa.save-face-descriptor');
  Route::post('/absensi/siswa/simpan-wajah', 'AbsensiSiswaController@simpanWajah')->name('absensi.siswa.simpan-wajah');
  Route::get('/absensi/siswa/rekap', 'AbsensiSiswaController@rekap')->name('absensi.siswa.rekap');
  Route::get('/absensi/siswa/rekap/export', 'AbsensiSiswaController@exportRekap')->name('absensi.siswa.rekap.export');
  Route::get('/rapot/cetak/{id}', 'RapotController@cetak_pdf')->name('rapot.cetak');
  Route::get('/jadwal/sekarang', 'JadwalController@jadwalSekarang');
  Route::get('/profile', 'UserController@profile')->name('profile');
  Route::get('/pengaturan/profile', 'UserController@edit_profile')->name('pengaturan.profile');
  Route::post('/pengaturan/ubah-profile', 'UserController@ubah_profile')->name('pengaturan.ubah-profile');
  Route::get('/pengaturan/edit-foto', 'UserController@edit_foto')->name('pengaturan.edit-foto');
  Route::post('/pengaturan/ubah-foto', 'UserController@ubah_foto')->name('pengaturan.ubah-foto');
  Route::get('/pengaturan/email', 'UserController@edit_email')->name('pengaturan.email');
  Route::post('/pengaturan/ubah-email', 'UserController@ubah_email')->name('pengaturan.ubah-email');
  Route::get('/pengaturan/password', 'UserController@edit_password')->name('pengaturan.password');
  Route::post('/pengaturan/ubah-password', 'UserController@ubah_password')->name('pengaturan.ubah-password');

  // Izin Routes
  Route::get('/izin', 'IzinSiswaController@index')->name('izin.index');
  Route::post('/izin', 'IzinSiswaController@store')->name('izin.store');
  Route::post('/izin/{id}/approve', 'IzinSiswaController@approve')->name('izin.approve');
  Route::post('/izin/{id}/reject', 'IzinSiswaController@reject')->name('izin.reject');
  Route::delete('/izin/{id}', 'IzinSiswaController@destroy')->name('izin.destroy');
  Route::get('/izin/{id}/print', 'IzinSiswaController@print')->name('izin.print');

  // Modul RPP & Perangkat Ajar (Guru & Pengelola)
  Route::get('/guru/rpp', 'RppController@index')->name('rpp.index');
  Route::get('/guru/rpp/create', 'RppController@create')->name('rpp.create');
  Route::post('/guru/rpp', 'RppController@store')->name('rpp.store');
  Route::post('/guru/rpp/upload', 'RppController@uploadFile')->name('rpp.upload');
  Route::get('/guru/rpp/{id}/edit', 'RppController@edit')->name('rpp.edit');
  Route::put('/guru/rpp/{id}', 'RppController@update')->name('rpp.update');
  Route::delete('/guru/rpp/{id}', 'RppController@destroy')->name('rpp.destroy');
  Route::get('/guru/rpp/{id}/download-pdf', 'RppController@downloadPdf')->name('rpp.download-pdf');
  Route::get('/guru/rpp/{id}/download-word', 'RppController@downloadWord')->name('rpp.download-word');
  Route::get('/guru/rpp/{id}', 'RppController@show')->name('rpp.show');

  // Generator RPP Routes (Guru & Pengelola)
  Route::get('/guru/rpp-generator', 'RppController@generator')->name('rpp.generator');
  Route::post('/guru/rpp-generator/generate', 'RppController@generate')->name('rpp.generate');
  Route::post('/guru/rpp-generator/export-pdf', 'RppController@exportPdf')->name('rpp.export-pdf');
  Route::post('/guru/rpp-generator/export-word', 'RppController@exportWord')->name('rpp.export-word');

  // CBT Siswa Routes
  Route::middleware(['siswa'])->group(function () {
    Route::get('/jadwal/siswa', 'JadwalController@siswa')->name('jadwal.siswa');
    Route::get('/ulangan/siswa', 'UlanganController@siswa')->name('ulangan.siswa');
    Route::get('/sikap/siswa', 'SikapController@siswa')->name('sikap.siswa');
    Route::get('/rapot/siswa', 'RapotController@siswa')->name('rapot.siswa');
    Route::get('/siswa/kartu', 'AbsensiSiswaController@kartuPelajar')->name('siswa.kartu');
    Route::get('/ujian', 'CbtController@index')->name('ujian.index');
    Route::post('/ujian/{id}/mulai', 'CbtController@mulai')->name('ujian.mulai');
    Route::get('/ujian/sesi/{sesi}', 'CbtController@soal')->name('ujian.soal');
    Route::post('/ujian/jawaban', 'CbtController@simpanJawaban')->name('ujian.jawaban');
    Route::post('/ujian/pelanggaran', 'CbtController@catatPelanggaran')->name('ujian.pelanggaran');
    Route::post('/ujian/sesi/{sesi}/selesai', 'CbtController@selesai')->name('ujian.selesai');
    Route::get('/ujian/hasil/{sesi}', 'CbtController@hasil')->name('ujian.hasil');

    // Siswa E-Learning Routes
    Route::get('/siswa/materi', 'ElearningController@siswaMateri')->name('siswa.materi');
    Route::post('/siswa/materi/{id}/tandai-dibaca', 'ElearningController@tandaiMateriDibaca')->name('siswa.materi.tandai_dibaca');
    Route::get('/siswa/tugas', 'ElearningController@siswaTugas')->name('siswa.tugas');
    Route::post('/siswa/tugas/{id}/submit', 'ElearningController@submitTugas')->name('siswa.tugas.submit');

    // Siswa Ekskul Routes
    Route::post('/siswa/ekskul', 'SiswaEkskulController@store')->name('siswa.ekskul.store');
    Route::delete('/siswa/ekskul/{id}', 'SiswaEkskulController@destroy')->name('siswa.ekskul.destroy');

    // AI Tutor Routes
    Route::get('/siswa/ai-tutor', 'AiTutorController@index')->name('ai.tutor');
    Route::post('/siswa/ai-tutor/chat', 'AiTutorController@chat')->name('ai.tutor.chat');
  });

  // CBT Pengelola (Admin, Operator, Guru) Routes
  Route::middleware(['cbt_pengelola'])->group(function () {
    Route::resource('/cbt', 'UjianController');
    Route::get('/cbt/{id}/soal/create', 'UjianController@addSoal')->name('cbt.soal.create');
    Route::post('/cbt/{id}/soal', 'UjianController@storeSoal')->name('cbt.soal.store');
    Route::get('/cbt/{id}/soal/template', 'UjianController@downloadTemplateSoal')->name('cbt.soal.template');
    Route::post('/cbt/{id}/soal/import', 'UjianController@importSoal')->name('cbt.soal.import');
    Route::get('/cbt/{ujian}/soal/{soal}/edit', 'UjianController@editSoal')->name('cbt.soal.edit');
    Route::put('/cbt/soal/{soal}', 'UjianController@updateSoal')->name('cbt.soal.update');
    Route::delete('/cbt/soal/{soal}', 'UjianController@destroySoal')->name('cbt.soal.destroy');
    Route::post('/cbt/{id}/ai-generate', 'UjianController@generateAI')->name('cbt.ai.generate');
    Route::post('/cbt/soal/{id}/generate-image-ai', 'UjianController@ajaxGenerateImage')->name('cbt.soal.generate_image_ai');
    Route::patch('/cbt/{id}/publish', 'UjianController@publish')->name('cbt.publish');
    Route::patch('/cbt/{id}/close', 'UjianController@close')->name('cbt.close');
    Route::get('/cbt/{id}/pantau', 'UjianController@pantau')->name('cbt.pantau');
    Route::get('/cbt/{id}/analisa', 'UjianController@analisa')->name('cbt.analisa');
    Route::patch('/cbt/sesi/{id}/unlock', 'UjianController@unlockSesi')->name('cbt.sesi.unlock');
    Route::post('/cbt/sesi/{id}/tambah-waktu', 'UjianController@tambahWaktu')->name('cbt.sesi.tambahWaktu');
    Route::delete('/cbt/sesi/{id}/reset', 'UjianController@resetSesi')->name('cbt.sesi.reset');
    Route::patch('/cbt/sesi/{id}/finish', 'UjianController@forceFinish')->name('cbt.sesi.finish');
    Route::get('/cbt/{id}/hasil', 'UjianController@hasil')->name('cbt.hasil');
    Route::get('/cbt/{ujian}/hasil/{siswa}', 'UjianController@nilaiDetail')->name('cbt.nilai.detail');
    Route::post('/cbt/grade-essay', 'UjianController@gradeEssay')->name('cbt.grade.essay');
    Route::get('/cbt/{id}/export-word', 'UjianController@exportWord')->name('cbt.export_word');
    Route::get('/cbt/{id}/export-pdf', 'UjianController@exportPdf')->name('cbt.export_pdf');
  });

  // Guru Routes
  Route::middleware(['guru'])->group(function () {
    Route::get('/absen/harian', 'GuruController@absen')->name('absen.harian');
    Route::post('/absen/simpan', 'GuruController@simpan')->name('absen.simpan');
    Route::get('/jadwal/guru', 'JadwalController@guru')->name('jadwal.guru');
    Route::resource('/nilai', 'NilaiController');
    Route::resource('/ulangan', 'UlanganController');
    Route::resource('/sikap', 'SikapController');
    Route::get('/nilai-ekskul', 'NilaiEkskulController@index')->name('nilai.ekskul.index');
    Route::patch('/nilai-ekskul/{id}', 'NilaiEkskulController@update')->name('nilai.ekskul.update');
    Route::get('/rapot/predikat', 'RapotController@predikat');
    Route::resource('/rapot', 'RapotController');

    // Guru E-Learning Routes
    Route::get('/elearning/materi', 'ElearningController@indexMateri')->name('elearning.materi.index');
    Route::post('/elearning/materi', 'ElearningController@storeMateri')->name('elearning.materi.store');
    Route::delete('/elearning/materi/{id}', 'ElearningController@destroyMateri')->name('elearning.materi.destroy');
    Route::get('/elearning/tugas', 'ElearningController@indexTugas')->name('elearning.tugas.index');
    Route::post('/elearning/tugas', 'ElearningController@storeTugas')->name('elearning.tugas.store');
    Route::delete('/elearning/tugas/{id}', 'ElearningController@destroyTugas')->name('elearning.tugas.destroy');
    Route::get('/elearning/tugas/{id}/submissions', 'ElearningController@submissions')->name('elearning.tugas.submissions');
    Route::post('/elearning/submission/{id}/grade', 'ElearningController@gradeSubmission')->name('elearning.submission.grade');

    // Guru Ekskul Routes
    Route::get('/absen-ekskul', 'AbsenEkskulController@index')->name('absen-ekskul.index');
    Route::get('/absen-ekskul/{id}/siswa', 'AbsenEkskulController@siswa')->name('absen-ekskul.siswa');
    Route::post('/absen-ekskul/simpan', 'AbsenEkskulController@simpan')->name('absen-ekskul.simpan');

    // Guru BK Routes
    Route::patch('/pelanggaran/mark-as-done/{id}', 'PelanggaranController@markAsDone')->name('pelanggaran.markAsDone');
    Route::get('/pelanggaran/cetak-sp/{id}', 'PelanggaranController@cetakSp')->name('pelanggaran.cetak-sp');
    Route::resource('/pelanggaran', 'PelanggaranController');
    
    Route::get('/konseling/cetak-pdf-masal', 'KonselingController@cetakPdfMasal')->name('konseling.cetak-pdf-masal');
    Route::get('/konseling/cetak-pdf/{id}', 'KonselingController@cetakPdf')->name('konseling.cetak-pdf');
    Route::resource('/konseling', 'KonselingController');
  });

  // Admin Routes
  Route::middleware(['admin'])->group(function () {
    Route::middleware(['trash'])->group(function () {
      Route::get('/jadwal/trash', 'JadwalController@trash')->name('jadwal.trash');
      Route::get('/jadwal/restore/{id}', 'JadwalController@restore')->name('jadwal.restore');
      Route::delete('/jadwal/kill/{id}', 'JadwalController@kill')->name('jadwal.kill');
      Route::get('/guru/trash', 'GuruController@trash')->name('guru.trash');
      Route::get('/guru/restore/{id}', 'GuruController@restore')->name('guru.restore');
      Route::delete('/guru/kill/{id}', 'GuruController@kill')->name('guru.kill');
      Route::get('/kelas/trash', 'KelasController@trash')->name('kelas.trash');
      Route::get('/kelas/restore/{id}', 'KelasController@restore')->name('kelas.restore');
      Route::delete('/kelas/kill/{id}', 'KelasController@kill')->name('kelas.kill');
      Route::get('/siswa/trash', 'SiswaController@trash')->name('siswa.trash');
      Route::get('/siswa/restore/{id}', 'SiswaController@restore')->name('siswa.restore');
      Route::delete('/siswa/kill/{id}', 'SiswaController@kill')->name('siswa.kill');
      Route::get('/mapel/trash', 'MapelController@trash')->name('mapel.trash');
      Route::get('/mapel/restore/{id}', 'MapelController@restore')->name('mapel.restore');
      Route::delete('/mapel/kill/{id}', 'MapelController@kill')->name('mapel.kill');
      Route::get('/tapel/trash', 'TapelController@trash')->name('tapel.trash');
      Route::get('/tapel/restore/{id}', 'TapelController@restore')->name('tapel.restore');
      Route::delete('/tapel/kill/{id}', 'TapelController@kill')->name('tapel.kill');
      Route::get('/user/trash', 'UserController@trash')->name('user.trash');
      Route::get('/user/restore/{id}', 'UserController@restore')->name('user.restore');
      Route::delete('/user/kill/{id}', 'UserController@kill')->name('user.kill');
    });
    Route::get('/admin/home', 'HomeController@admin')->name('admin.home');
    Route::resource('/sekolah', 'SekolahController')->except(['show', 'destroy']);
    Route::get('/admin/pengumuman', 'PengumumanController@index')->name('admin.pengumuman');
    Route::post('/admin/pengumuman/simpan', 'PengumumanController@simpan')->name('admin.pengumuman.simpan');
    Route::get('/guru/absensi', 'GuruController@absensi')->name('guru.absensi');
    Route::get('/guru/kehadiran/{id}', 'GuruController@kehadiran')->name('guru.kehadiran');
    Route::get('/absen/json', 'GuruController@json');
    Route::get('/guru/mapel/{id}', 'GuruController@mapel')->name('guru.mapel');
    Route::get('/guru/ubah-foto/{id}', 'GuruController@ubah_foto')->name('guru.ubah-foto');
    Route::post('/guru/update-foto/{id}', 'GuruController@update_foto')->name('guru.update-foto');
    Route::post('/guru/upload', 'GuruController@upload')->name('guru.upload');
    Route::get('/guru/export_excel', 'GuruController@export_excel')->name('guru.export_excel');
    Route::get('/guru/download_template', 'GuruController@download_template')->name('guru.download_template');
    Route::post('/guru/import_excel', 'GuruController@import_excel')->name('guru.import_excel');
    Route::delete('/guru/deleteAll', 'GuruController@deleteAll')->name('guru.deleteAll');
    Route::resource('/guru', 'GuruController');
    Route::get('/kelas/edit/json', 'KelasController@getEdit');
    Route::resource('/kelas', 'KelasController');
    Route::get('/siswa/kelas/{id}', 'SiswaController@kelas')->name('siswa.kelas');
    Route::get('/siswa/qr/{id}', 'AbsensiSiswaController@qr')->name('siswa.qr');
    Route::get('/siswa/kelas/{id}/cetak-kartu', 'AbsensiSiswaController@cetakKartuMasal')->name('siswa.kelas.cetak-kartu');
    Route::get('/siswa/view/json', 'SiswaController@view');
    Route::get('/listsiswapdf/{id}', 'SiswaController@cetak_pdf');
    Route::get('/siswa/ubah-foto/{id}', 'SiswaController@ubah_foto')->name('siswa.ubah-foto');
    Route::post('/siswa/update-foto/{id}', 'SiswaController@update_foto')->name('siswa.update-foto');
    Route::get('/siswa/export_excel', 'SiswaController@export_excel')->name('siswa.export_excel');
    Route::get('/siswa/download_template', 'SiswaController@download_template')->name('siswa.download_template');
    Route::post('/siswa/import_excel', 'SiswaController@import_excel')->name('siswa.import_excel');
    Route::delete('/siswa/deleteAll', 'SiswaController@deleteAll')->name('siswa.deleteAll');
    Route::resource('/siswa', 'SiswaController');
    Route::get('/mapel/getMapelJson', 'MapelController@getMapelJson');
    Route::resource('/mapel', 'MapelController');
    Route::get('/jadwal/view/json', 'JadwalController@view');
    Route::get('/jadwalkelaspdf/{id}', 'JadwalController@cetak_pdf');
    Route::get('/jadwal/export_excel', 'JadwalController@export_excel')->name('jadwal.export_excel');
    Route::post('/jadwal/import_excel', 'JadwalController@import_excel')->name('jadwal.import_excel');
    Route::delete('/jadwal/deleteAll', 'JadwalController@deleteAll')->name('jadwal.deleteAll');
    Route::resource('/jadwal', 'JadwalController');
    Route::get('/ulangan-kelas', 'UlanganController@create')->name('ulangan-kelas');
    Route::get('/ulangan-siswa/{id}', 'UlanganController@edit')->name('ulangan-siswa');
    Route::get('/ulangan-show/{id}', 'UlanganController@ulangan')->name('ulangan-show');
    Route::get('/sikap-kelas', 'SikapController@create')->name('sikap-kelas');
    Route::get('/sikap-siswa/{id}', 'SikapController@edit')->name('sikap-siswa');
    Route::get('/sikap-show/{id}', 'SikapController@sikap')->name('sikap-show');
    Route::get('/rapot-kelas', 'RapotController@create')->name('rapot-kelas');
    Route::get('/rapot-siswa/{id}', 'RapotController@edit')->name('rapot-siswa');
    Route::get('/rapot-show/{id}', 'RapotController@rapot')->name('rapot-show');
    Route::get('/predikat', 'NilaiController@create')->name('predikat');
    Route::resource('/tapel', 'TapelController');
    Route::post('/tapel/set-aktif/{id}', 'TapelController@setAktif')->name('tapel.set_aktif');
    Route::resource('/user', 'UserController');
    Route::resource('/ekstrakurikuler', 'EkstrakurikulerController');
    Route::put('/user/{id}/update-admin', 'UserController@updateAdmin')->name('user.updateAdmin');
    Route::resource('/prestasi', 'PrestasiController');
  });
});
