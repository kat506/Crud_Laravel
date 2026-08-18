<?php

use App\Http\Controllers\ProductController;

Route::redirect('/', '/products');

Route::resource('products', ProductController::class);
