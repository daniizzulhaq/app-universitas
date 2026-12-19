<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\ContactMessage;
use App\Models\Download;
use App\Models\Lecturer;
use App\Models\Photo;
use App\Models\Post;
use App\Models\Setting;
use App\Models\StudyProgram;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            ['label' => 'Berita', 'value' => Post::count(), 'icon' => 'newspaper', 'route' => 'admin.posts.index'],
            ['label' => 'Pengumuman aktif', 'value' => Announcement::active()->count(), 'icon' => 'megaphone', 'route' => 'admin.announcements.index'],
            ['label' => 'Agenda mendatang', 'value' => Agenda::upcoming()->count(), 'icon' => 'calendar-days', 'route' => 'admin.agendas.index'],
            ['label' => 'Program studi', 'value' => StudyProgram::active()->count(), 'icon' => 'academic-cap', 'route' => 'admin.study-programs.index'],
            ['label' => 'Dosen', 'value' => Lecturer::active()->count(), 'icon' => 'users', 'route' => 'admin.lecturers.index'],
            ['label' => 'Foto galeri', 'value' => Photo::count(), 'icon' => 'photo', 'route' => 'admin.albums.index'],
            ['label' => 'Dokumen', 'value' => Download::count(), 'icon' => 'document-arrow-down', 'route' => 'admin.downloads.index'],
            ['label' => 'Pesan belum dibaca', 'value' => ContactMessage::unread()->count(), 'icon' => 'envelope', 'route' => 'admin.messages.index'],
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'needsSetup' => ! Setting::query()->where('key', 'site_name')->whereNotNull('value')->where('value', '!=', '')->exists(),
            'latestPosts' => Post::query()->with('category')->latest()->take(5)->get(),
            'latestMessages' => ContactMessage::query()->latest()->take(5)->get(),
            'upcomingAgendas' => Agenda::upcoming()->take(4)->get(),
        ]);
    }
}
