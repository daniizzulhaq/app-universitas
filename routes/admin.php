<?php

use App\Http\Controllers\Admin\AcademicCalendarController;
use App\Http\Controllers\Admin\AchievementController;
use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\AlbumController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DownloadController;
use App\Http\Controllers\Admin\EditorUploadController;
use App\Http\Controllers\Admin\LeaderController;
use App\Http\Controllers\Admin\LecturerController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PhotoController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'create'])->name('login');
        Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:login')->name('login.store');
    });

    Route::middleware(['auth', 'active'])->group(function () {
        Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

        Route::get('/pengaturan/{group?}', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/pengaturan/{group}', [SettingController::class, 'update'])->name('settings.update');

        Route::post('/editor-upload', EditorUploadController::class)->name('editor.upload');

        Route::resource('pages', PageController::class)->except('show');
        Route::resource('posts', PostController::class)->except('show');
        Route::resource('categories', CategoryController::class)->except(['show', 'create', 'edit']);
        Route::resource('announcements', AnnouncementController::class)->except('show');
        Route::resource('agendas', AgendaController::class)->except('show');
        Route::resource('albums', AlbumController::class)->except('show');
        Route::post('/albums/{album}/photos', [PhotoController::class, 'store'])->name('albums.photos.store');
        Route::put('/photos/{photo}', [PhotoController::class, 'update'])->name('photos.update');
        Route::delete('/photos/{photo}', [PhotoController::class, 'destroy'])->name('photos.destroy');
        Route::resource('downloads', DownloadController::class)->except('show');
        Route::resource('study-programs', StudyProgramController::class)->except('show')->parameters(['study-programs' => 'studyProgram']);
        Route::resource('lecturers', LecturerController::class)->except('show');
        Route::resource('leaders', LeaderController::class)->except('show');
        Route::resource('calendars', AcademicCalendarController::class)->except('show')->parameters(['calendars' => 'calendar']);
        Route::resource('achievements', AchievementController::class)->except('show');
        Route::resource('messages', ContactMessageController::class)->only(['index', 'show', 'destroy']);
        Route::resource('users', UserController::class)->except('show');
    });
});
