<?php

use Illuminate\View\View;
use App\Http\Middleware\Authenticate;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostsController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\TicketsController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\Auth\VerifyController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ChangePasswordController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use Symfony\Component\HttpKernel\Exception\HttpException;

Route::fallback(fn () => throw new HttpException(404));
Route::get('up', fn () => throw new HttpException(404));

Route::middleware('throttle:unified')->group(
    function (): void {
        Route::get(null, fn (): View => view('dashboard.index'))->name('home');

        Route::middleware(Authenticate::class . ':0')->group(
            function (): void {
                Route::prefix('register')->name('register.')->group(
                    function (): void {
                        Route::get(null, [RegisterController::class, 'show',])->name('show');
                        Route::post(null, [RegisterController::class, 'perform',])->name('perform');
                    }
                );

                Route::prefix('login')->name('login.')->group(
                    function (): void {
                        Route::get(null, [LoginController::class, 'show',])->name('show');
                        Route::post(null, [LoginController::class, 'perform',])->name('perform');
                    }
                );

                Route::prefix('verify')->name('verify.')->group(
                    function (): void {
                        Route::post('resend', [VerifyController::class, 'resend',])->name('resend');

                        Route::get('{id}/{hash}', [VerifyController::class, 'perform',])
                            ->middleware('signed')
                            ->name('perform')
                            ->whereNumber('id');
                    }
                );

                Route::prefix('forgot-password')->name('forgot-password.')->group(
                    function (): void {
                        Route::get(null, [ForgotPasswordController::class, 'show',])->name('show');
                        Route::post(null, [ForgotPasswordController::class, 'send',])->name('send');

                        Route::get('{id}/{token}', [ForgotPasswordController::class, 'perform',])
                            ->whereNumber('id')
                            ->where('token', '[A-Za-z0-9]+')
                            ->name('perform');
                    }
                );
            }
        );

        Route::middleware(Authenticate::class . ':1')->group(
            function (): void {
                Route::prefix('change-password')->name('change-password.')->group(
                    function (): void {
                        Route::get(null, [ChangePasswordController::class, 'show',])->name('show');
                        Route::post(null, [ChangePasswordController::class, 'perform',])->name('perform');
                    }
                );

                Route::post('logout', [LoginController::class, 'destroy',])->name('logout.perform');

                Route::get('users/{user}', [UsersController::class, 'show',])->name('users.show');

                Route::prefix('users')->name('users.')->group(
                    function (): void {
                        Route::get(null, [UsersController::class, 'index',])->name('index');
                        Route::get('{user}/edit', [UsersController::class, 'edit',])->name('edit');
                        Route::match(['put', 'patch',], '{user}', [UsersController::class, 'update',])->name('update');
                        Route::delete('{user}', [UsersController::class, 'destroy',])->name('destroy');
                        Route::get('{user}/tickets', [UsersController::class, 'indexTickets',])->name('tickets.index');
                    }
                );

                Route::resource('tickets', TicketsController::class);
                Route::post('tickets/{ticket}/posts', [PostsController::class, 'store',])->name('posts.store');

                Route::prefix('posts')->name('posts.')->group(
                    function (): void {
                        Route::get('{post}/edit', [PostsController::class, 'edit',])->name('edit');
                        Route::match(['put', 'patch',], '{post}', [PostsController::class, 'update',])->name('update');
                        Route::delete('{post}', [PostsController::class, 'destroy',])->name('destroy');
                    }
                );

                Route::prefix('categories')->name('categories.')->group(
                    function (): void {
                        Route::get('manage', [CategoriesController::class, 'manage',])->name('manage');
                        Route::get('{category}', [CategoriesController::class, 'show',])->name('show');
                        Route::post(null, [CategoriesController::class, 'updateAll',])->name('update-all');
                    }
                );
            }
        );
    }
);
