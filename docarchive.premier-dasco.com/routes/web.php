<?php

use App\Http\Controllers\PipelineDocumentController;
use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::⚡home')->name('home');
Route::livewire('/login', 'pages::auth.⚡login')->name('login')->middleware('guest');

// Pipeline
Route::middleware('auth')->group(function () {
    Route::livewire('/pipeline', 'pages::⚡pipeline')->name('pipeline');
    Route::livewire('/pipeline/{pipeline}/docs', 'pages::⚡pipeline-docs')->name('pipeline.docs');

    // Upload, download, delete document
    Route::post('/pipeline/{pipeline}/docs',              [PipelineDocumentController::class, 'store'])  ->name('pipeline.docs.upload');
    Route::get('/pipeline/{pipeline}/docs/{doc}/download',[PipelineDocumentController::class, 'download'])->name('pipeline.docs.download');
    Route::delete('/pipeline/{pipeline}/docs/{doc}',      [PipelineDocumentController::class, 'destroy'])->name('pipeline.docs.destroy');
});

// Dashboard (admin only)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::livewire('/activity-log', 'pages::⚡activity-log')->name('activity.log');
    Route::livewire('/dashboard',                'pages::dashboard')->name('dashboard');
    Route::livewire('/dashboard/divisions',      'pages::dashboard.⚡divisi')->name('dashboard.divisions');
    Route::livewire('/dashboard/documents',      'pages::dashboard.⚡document')->name('dashboard.documents');
    Route::livewire('/dashboard/users',          'pages::dashboard.⚡user')->name('dashboard.users');
    Route::livewire('/dashboard/documentaccess', 'pages::dashboard.⚡document-access')->name('dashboard.documentaccess');
});
