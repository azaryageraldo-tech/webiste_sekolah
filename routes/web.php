<?php

// Import semua Controller Publik
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DocumentController as PublicDocumentController;
use App\Http\Controllers\ExtracurricularController as PublicExtracurricularController;
use App\Http\Controllers\FaqController as PublicFaqController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController as PublicPostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\SchoolProfileController;
use App\Http\Controllers\TestimonialController as PublicTestimonialController;
use Illuminate\Support\Facades\Route;

// Import semua Controller Admin
use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\AlbumController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DocumentController as AdminDocumentController;
use App\Http\Controllers\Admin\ExtracurricularController as AdminExtracurricularController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\FeedbackController as AdminFeedbackController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PhotoController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StudentRegistrationController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\WebsiteSettingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- RUTE PUBLIK (FRONTEND) ---
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/berita', [PublicPostController::class, 'index'])->name('public.posts.index');
Route::get('/berita/{post:slug}', [PublicPostController::class, 'show'])->name('public.posts.show');
Route::get('/profil/visi-misi-sejarah', [SchoolProfileController::class, 'visionMission'])->name('school-profile.vision-mission');
Route::get('/profil/guru-dan-staf', [SchoolProfileController::class, 'teachers'])->name('school-profile.teachers');
Route::get('/profil/fasilitas', [SchoolProfileController::class, 'facilities'])->name('school-profile.facilities');
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/galeri/{album}', [GalleryController::class, 'show'])->name('gallery.show');
Route::get('/pendaftaran', [RegistrationController::class, 'create'])->name('registration.create');
Route::post('/pendaftaran', [RegistrationController::class, 'store'])->name('registration.store');
Route::get('/pendaftaran/berhasil', [RegistrationController::class, 'success'])->name('registration.success');
Route::get('/kontak', [ContactController::class, 'index'])->name('contact.index');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');
Route::get('/ekstrakurikuler', [PublicExtracurricularController::class, 'index'])->name('public.extracurriculars.index');
Route::get('/testimoni', [PublicTestimonialController::class, 'index'])->name('public.testimonials.index');
Route::get('/download', [PublicDocumentController::class, 'index'])->name('public.documents.index');
Route::get('/faq', [PublicFaqController::class, 'index'])->name('public.faqs.index');


// --- RUTE AUTENTIKASI BAWAAN LARAVEL BREEZE ---
Route::get('/dashboard', function () {
    if (auth()->check() && auth()->user()->is_admin) {
        return redirect()->route('admin.dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// --- GRUP RUTE UNTUK PANEL ADMIN ---
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    
    Route::resource('/posts', AdminPostController::class);
    Route::resource('/agendas', AgendaController::class);
    Route::resource('/teachers', TeacherController::class);
    Route::resource('/albums', AlbumController::class);
    Route::resource('/pages', PageController::class);
    Route::resource('/banners', BannerController::class);
    Route::resource('/facilities', FacilityController::class);
    Route::resource('/extracurriculars', AdminExtracurricularController::class);
    Route::resource('/testimonials', AdminTestimonialController::class);
    Route::resource('/documents', AdminDocumentController::class);
    Route::resource('/faqs', AdminFaqController::class);
    Route::resource('/feedbacks', AdminFeedbackController::class)->only(['index', 'show', 'destroy']);

    Route::post('/albums/{album}/photos', [PhotoController::class, 'store'])->name('photos.store');
    Route::delete('/photos/{photo}', [PhotoController::class, 'destroy'])->name('photos.destroy');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

    Route::get('/website-settings', [WebsiteSettingController::class, 'index'])->name('website-settings.index');
    Route::post('/website-settings', [WebsiteSettingController::class, 'update'])->name('website-settings.update');

    Route::get('/registrations', [StudentRegistrationController::class, 'index'])->name('registrations.index');
    Route::get('/registrations/{registration}', [StudentRegistrationController::class, 'show'])->name('registrations.show');
    Route::patch('/registrations/{registration}/status', [StudentRegistrationController::class, 'updateStatus'])->name('registrations.updateStatus');
});

require __DIR__.'/auth.php';
