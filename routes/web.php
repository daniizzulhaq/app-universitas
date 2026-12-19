<?php

use App\Http\Controllers\Site\AcademicCalendarController;
use App\Http\Controllers\Site\AchievementController;
use App\Http\Controllers\Site\AgendaController;
use App\Http\Controllers\Site\AnnouncementController;
use App\Http\Controllers\Site\ContactController;
use App\Http\Controllers\Site\DownloadController;
use App\Http\Controllers\Site\GalleryController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\LeaderController;
use App\Http\Controllers\Site\LecturerController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\PmbController;
use App\Http\Controllers\Site\PostController;
use App\Http\Controllers\Site\SearchController;
use App\Http\Controllers\Site\SitemapController;
use App\Http\Controllers\Site\StudyProgramController;
use App\Services\NavigationService;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

// Profil
Route::get('/profil/pimpinan', LeaderController::class)->name('leaders.index');

// Akademik
Route::get('/akademik/program-studi', [StudyProgramController::class, 'index'])->name('programs.index');
Route::get('/akademik/program-studi/{studyProgram}', [StudyProgramController::class, 'show'])->name('programs.show');
Route::get('/akademik/kalender-akademik', AcademicCalendarController::class)->name('calendar.index');
Route::get('/akademik/dosen', LecturerController::class)->name('lecturers.index');

// Kemahasiswaan
Route::get('/kemahasiswaan/prestasi', [AchievementController::class, 'index'])->name('achievements.index');
Route::get('/kemahasiswaan/prestasi/{achievement}', [AchievementController::class, 'show'])->name('achievements.show');

// Informasi
Route::prefix('informasi')->group(function () {
    Route::get('/berita', [PostController::class, 'index'])->name('posts.index');
    Route::get('/berita/kategori/{category}', [PostController::class, 'index'])->name('posts.category');
    Route::get('/berita/{post}', [PostController::class, 'show'])->name('posts.show');
    Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/pengumuman/{announcement}', [AnnouncementController::class, 'show'])->name('announcements.show');
    Route::get('/agenda', [AgendaController::class, 'index'])->name('agendas.index');
    Route::get('/agenda/{agenda}', [AgendaController::class, 'show'])->name('agendas.show');
    Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');
    Route::get('/galeri/{album}', [GalleryController::class, 'show'])->name('gallery.show');
    Route::get('/download', [DownloadController::class, 'index'])->name('downloads.index');
    Route::get('/download/{download}/unduh', [DownloadController::class, 'file'])->name('downloads.file');
});

Route::get('/pmb', PmbController::class)->name('pmb');
Route::get('/kontak', [ContactController::class, 'show'])->name('contact');
Route::post('/kontak', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');
Route::get('/cari', SearchController::class)->name('search');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// Halaman statis: /profil/sejarah, /akademik/kurikulum, dst. (harus paling akhir)
Route::get('/{section}/{slug}', PageController::class)
    ->where('section', implode('|', array_keys(NavigationService::sections())))
    ->where('slug', '[a-z0-9\-]+')
    ->name('page.show');
