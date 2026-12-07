<?php

use App\Http\Controllers\ContactformController;
use App\Models\AboutModel;
use App\Models\ClientReview;
use App\Models\ClientsModel;
use App\Models\CompanyModel;
use App\Models\Employee;
use App\Models\Gallery;
use App\Models\ProductModel;
use App\Models\ProjectModel;
use App\Models\ServiceModel;
use App\Models\SlidersModel;
use App\Support\ApiCache;
use Illuminate\Support\Facades\Route;

Route::get('/test', fn () => response()->json([
    'status' => 'success',
    'message' => 'API Working in Laravel 12!',
]));

// ---- Query builders (eager loaded => no N+1) ----
$queries = [
    'aboutss'   => fn () => AboutModel::all(),
    'clients'   => fn () => ClientsModel::all(),
    'sliders'   => fn () => SlidersModel::all(),
    'galleries' => fn () => Gallery::all(),
    'companies' => fn () => CompanyModel::all(),
    'services'  => fn () => ServiceModel::with('features')->get(),
    'products'  => fn () => ProductModel::with(['category', 'features'])->orderBy('id', 'desc')->get(),
    'reviews'   => fn () => ClientReview::latest()->get(),
    'employees' => fn () => Employee::latest()->get(),
    'projects'  => fn () => ProjectModel::all(),
];

foreach ($queries as $path => $query) {
    Route::get("/{$path}", fn () => ApiCache::json($path, $query));
}

// ---- One request for the whole Home page ----
Route::get('/home', function () use ($queries) {
    $keys = ['services', 'products', 'reviews', 'companies', 'clients', 'galleries', 'sliders'];

    $data = ApiCache::remember('home', function () use ($queries, $keys) {
        $out = [];
        foreach ($keys as $k) {
            $out[$k] = $queries[$k]()->toArray();
        }
        return $out;
    });

    return response()->json(['status' => 'success', 'data' => $data]);
});

Route::post('/contact', [ContactformController::class, 'store']);
