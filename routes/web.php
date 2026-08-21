<?php

use App\Http\Controllers\Admin\LoginController;
use App\Livewire\Admin\Departments\Create;
use App\Livewire\Admin\Departments\Edit;
use App\Livewire\Admin\Navigations\Create as NavigationCreate;
use App\Livewire\Admin\Navigations\Edit as NavigationEdit;
use App\Livewire\Cms\PageBuilder;
use App\Livewire\Website\Blog\Index;
use App\Livewire\Website\Blog\Show;
use App\Livewire\Website\Careers;
use App\Livewire\Website\CareerShow;
use App\Livewire\Website\Contact;
use App\Livewire\Website\Departments;
use App\Livewire\Website\DepartmentShow;
use App\Livewire\Website\Doctors;
use App\Livewire\Website\DoctorShow;
use App\Livewire\Website\Home;
use App\Livewire\Website\Packages;
use App\Livewire\Website\Services;
use Illuminate\Support\Facades\Route;

Route::get('/', Home::class)->name('home');
Route::get('/doctors', Doctors::class)->name('doctors');
Route::get('/doctors/{doctor}', DoctorShow::class)->name('doctors.show');
Route::get('/departments', Departments::class)->name('departments');
Route::get('/departments/{department:slug}', DepartmentShow::class)->name('departments.show');
Route::get('/services', Services::class)->name('services');
Route::get('/blog', Index::class)->name('blog.index');
Route::get('/blog/{post:slug}', Show::class)->name('blog.show');
Route::get('/contact', Contact::class)->name('contact');
Route::get('/careers', Careers::class)->name('careers');
Route::get('/careers/{career}', CareerShow::class)->name('careers.show');
Route::get('/packages', Packages::class)->name('packages');

// Admin authentication
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [LoginController::class, 'create'])->name('admin.login');
    Route::post('/admin/login', [LoginController::class, 'store'])->name('admin.login.store');
});

Route::post('/admin/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('admin.logout');

// Admin panel
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', App\Livewire\Admin\Dashboard\Index::class)->name('dashboard');

    Route::get('/settings', App\Livewire\Admin\Settings\Index::class)->name('settings');
    Route::get('/pages', PageBuilder::class)->name('pages');

    Route::get('/departments', App\Livewire\Admin\Departments\Index::class)->name('departments.index');
    Route::get('/departments/create', Create::class)->name('departments.create');
    Route::get('/departments/{record}/edit', Edit::class)->name('departments.edit');

    Route::get('/navigations', App\Livewire\Admin\Navigations\Index::class)->name('navigations.index');
    Route::get('/navigations/create', NavigationCreate::class)->name('navigations.create');
    Route::get('/navigations/{record}/edit', NavigationEdit::class)->name('navigations.edit');

    Route::get('/services', App\Livewire\Admin\Services\Index::class)->name('services.index');
    Route::get('/services/create', App\Livewire\Admin\Services\Create::class)->name('services.create');
    Route::get('/services/{record}/edit', App\Livewire\Admin\Services\Edit::class)->name('services.edit');

    Route::get('/doctors', App\Livewire\Admin\Doctors\Index::class)->name('doctors.index');
    Route::get('/doctors/create', App\Livewire\Admin\Doctors\Create::class)->name('doctors.create');
    Route::get('/doctors/{record}/edit', App\Livewire\Admin\Doctors\Edit::class)->name('doctors.edit');

    Route::get('/testimonials', App\Livewire\Admin\Testimonials\Index::class)->name('testimonials.index');
    Route::get('/testimonials/create', App\Livewire\Admin\Testimonials\Create::class)->name('testimonials.create');
    Route::get('/testimonials/{record}/edit', App\Livewire\Admin\Testimonials\Edit::class)->name('testimonials.edit');

    Route::get('/posts', App\Livewire\Admin\Posts\Index::class)->name('posts.index');
    Route::get('/posts/create', App\Livewire\Admin\Posts\Create::class)->name('posts.create');
    Route::get('/posts/{record}/edit', App\Livewire\Admin\Posts\Edit::class)->name('posts.edit');

    Route::get('/media', App\Livewire\Admin\Media\Index::class)->name('media.index');
    Route::get('/messages', App\Livewire\Admin\Messages\Index::class)->name('messages.index');

    Route::get('/notifications', App\Livewire\Admin\Notifications\Index::class)->name('notifications.index');
    Route::get('/notifications/create', App\Livewire\Admin\Notifications\Create::class)->name('notifications.create');
    Route::get('/notifications/{record}/edit', App\Livewire\Admin\Notifications\Edit::class)->name('notifications.edit');

    Route::get('/careers', App\Livewire\Admin\Careers\Index::class)->name('careers.index');
    Route::get('/careers/create', App\Livewire\Admin\Careers\Create::class)->name('careers.create');
    Route::get('/careers/{record}/edit', App\Livewire\Admin\Careers\Edit::class)->name('careers.edit');

    Route::get('/packages', App\Livewire\Admin\Packages\Index::class)->name('packages.index');
    Route::get('/packages/create', App\Livewire\Admin\Packages\Create::class)->name('packages.create');
    Route::get('/packages/{record}/edit', App\Livewire\Admin\Packages\Edit::class)->name('packages.edit');
});
