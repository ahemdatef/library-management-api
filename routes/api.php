<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\MemberController;
use App\Models\Author;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    // authentication routes
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);
});

Route::middleware('auth:sanctum')->group(function () {

    Route::prefix('v1')->group(function () {

        // Users
        Route::get('/auth/user', [AuthController::class, 'user']);
        Route::get('/auth/logout', [AuthController::class, 'logout']);

        // Author routes
        Route::apiResource('authors', AuthorController::class);

        // Book routes
        Route::apiResource('books', BookController::class);

        // Member routes
        Route::apiResource('members', MemberController::class);

        // Borrowing routes
        Route::apiResource('borrowings', BorrowingController::class)->only(['index', 'store', 'show']);

        // return & overdue
        Route::get('/borrowings/overdue/list', [BorrowingController::class, 'overdue']);
        Route::post('/borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook']);

        // statisticis
        Route::get('statistics', function () {
            return response()->json([
                'total_books' => Book::count(),
                'total_authors' => Author::count(),
                'total_members' => Member::count(),
                'books_borrowed' => Borrowing::where('status', 'borrowed')->count(),
                'overdue_borrowings' => Borrowing::where('status', 'overdue')->count(),
            ]);
        });
    });
});


