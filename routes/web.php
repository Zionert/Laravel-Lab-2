<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    HomeController,
    GalleryController,
    ScheduleController,
    EditorController,
    ContactController,
    MessageController,
    DirectoryController
};
use App\Http\Controllers\Auth\{
    LoginController,
    RegisterController,
    PasswordResetController
};

Route::get('/', [HomeController::class,'index'])->name('home');

Route::get('/gallery', [GalleryController::class,'showGallery'])->name('gallery.twig');
Route::post('/gallery/upload', [GalleryController::class,'handleUpload'])->name('gallery.upload');
Route::get('/storage/uploads/photos/{filename}', [GalleryController::class,'serveImage'])->name('gallery.image');

Route::get('/gallery/blade', [GalleryController::class,'index'])->name('gallery');
Route::post('/gallery/upload-blade', [GalleryController::class,'upload'])->name('gallery.upload.blade');

Route::get('/schedule', [ScheduleController::class,'index'])->name('schedule');

Route::get('/editor', [EditorController::class,'showEditorPage'])->name('editor.twig');
Route::post('/editor/save', [EditorController::class,'saveDocument'])->name('editor.save');

Route::get('/editor/blade', [EditorController::class,'index'])->name('editor');
Route::post('/editor/upload', [EditorController::class,'upload'])->name('editor.upload');
Route::get('/editor/load', [EditorController::class,'load'])->name('editor.load');
Route::post('/editor/save-blade', [EditorController::class,'save'])->name('editor.save.blade');
Route::post('/editor/delete', [EditorController::class,'delete'])->name('editor.delete');

Route::get('/contact', [ContactController::class,'showContactPage'])->name('contact.twig');
Route::post('/contact/send', [ContactController::class,'handleForm'])->name('contact.send');

Route::get('/contact/blade', [ContactController::class,'index'])->name('contact');
Route::post('/contact/send-blade', [ContactController::class,'send'])->name('contact.send.blade');

Route::get('/login', [LoginController::class,'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class,'login']);
Route::get('/logout', [LoginController::class,'logout'])->name('logout');
Route::post('/logout', [LoginController::class,'logout']);

Route::get('/register', [RegisterController::class,'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class,'register']);

Route::get('/password/reset', [PasswordResetController::class,'showLinkRequestForm'])->name('password.request');
Route::post('/password/email', [PasswordResetController::class,'sendResetLinkEmail'])->name('password.email');
Route::get('/password/reset/{token}', [PasswordResetController::class,'showResetForm'])->name('password.reset');
Route::post('/password/reset', [PasswordResetController::class,'reset'])->name('password.update');

Route::get('/messages/notification', [MessageController::class,'notification'])->name('messages.notification');
Route::get('/messages/access-link', [MessageController::class,'accessLink'])->name('messages.access-link');

Route::get('/directory', [DirectoryController::class,'index'])->name('directory');

Route::get('/test', [\App\Http\Controllers\TestController::class,'index'])->name('test');
