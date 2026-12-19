<?php

use Illuminate\Support\Facades\Route;

// Serve public-disk uploads & clean short URLs (/images/{file}, /documents/{file}, /videos/{file})
Route::get('uploaded-media/{path}', function (string $path) {
    $file = \App\Support\MediaResolver::findFile($path);
    abort_unless($file !== null, 404);

    return response()->file($file, [
        'Cache-Control' => 'public, max-age=31536000',
    ]);
})->where('path', '.*')->name('uploads.public');

Route::get('images/{path}', function (string $path) {
    $file = \App\Support\MediaResolver::findFile($path);
    abort_unless($file !== null, 404);

    return response()->file($file, [
        'Cache-Control' => 'public, max-age=31536000',
    ]);
})->where('path', '.*')->name('media.images');

Route::get('documents/{path}', function (string $path) {
    $file = \App\Support\MediaResolver::findFile($path);
    abort_unless($file !== null, 404);

    return response()->file($file, [
        'Cache-Control' => 'public, max-age=2592000',
    ]);
})->where('path', '.*')->name('media.documents');

Route::get('videos/{path}', function (string $path) {
    $file = \App\Support\MediaResolver::findFile($path);
    abort_unless($file !== null, 404);

    return response()->file($file, [
        'Cache-Control' => 'public, max-age=31536000',
    ]);
})->where('path', '.*')->name('media.videos');
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

use App\Models\Slider;
use App\Models\HomePage;
use App\Models\Testimonial;
use App\Models\Client;
use App\Models\Faq;
use App\Models\Blog;
use App\Models\TeamPartner;
use App\Models\AboutUs;
use App\Models\Product;
use App\Models\GeneralSetting;
use App\Models\Gallery;
use App\Models\User;

use App\Http\Controllers\Backend\CareerController;
use App\Http\Controllers\Backend\ClientController;
use App\Http\Controllers\Backend\JobApplicationController;
use App\Http\Controllers\Backend\ExhibitionController;
use App\Http\Controllers\Backend\TeamPartnerController;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| Utility Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');
    return "Cache is cleared successfully!";
});

Route::get('/storage-link', function () {
    Artisan::call('storage:link');
    return 'Storage linked successfully';
});

Route::get('/test-storage-link', function () {
    $storageDir = storage_path('app/public');
    $publicLink = public_path('storage');
    $output = [];

    // Check storage directory exists
    if (!file_exists($storageDir)) {
        @mkdir($storageDir, 0755, true);
        $output[] = "âœ“ Created storage/app/public directory";
    } else {
        $output[] = "âœ“ storage/app/public directory exists";
    }

    // Check if symlink already exists
    if (is_link($publicLink)) {
        @unlink($publicLink);
        $output[] = "âœ“ Removed existing symlink";
    }

    // Remove if it's a regular directory
    if (is_dir($publicLink) && !is_link($publicLink)) {
        $output[] = "âœ— Regular 'public/storage' directory exists (not a symlink). Remove it manually first.";
    }

    try {
        if (!is_link($publicLink)) {
            if (PHP_OS_FAMILY === 'Windows') {
                exec('mklink /D "' . $publicLink . '" "' . $storageDir . '"', $execOutput, $execReturn);
                if ($execReturn === 0) {
                    $output[] = "âœ“ Storage link created successfully (Windows)!";
                } else {
                    $output[] = "âœ— Failed to create symlink on Windows. Check permissions.";
                }
            } else {
                symlink($storageDir, $publicLink);
                $output[] = "âœ“ Storage link created successfully (Unix/Linux)!";
            }
        }

        if (is_link($publicLink)) {
            $target = readlink($publicLink);
            $output[] = "âœ“ Symlink verified! Points to: " . $target;
        }
    } catch (\Exception $e) {
        $output[] = "âœ— Error: " . $e->getMessage();
    }

    return implode("<br>", $output);
})->name('test-storage-link');

Route::get('/fix-storage-link', function () {
    $output = [];

    try {
        Artisan::call('storage:link');
        $output[] = "âœ“ Artisan storage:link executed";
    } catch (\Exception $e) {
        $output[] = "âœ— Artisan method failed: " . $e->getMessage();
    }

    $storageDir = storage_path('app/public');
    $publicLink = public_path('storage');

    if (!is_link($publicLink) && !is_dir($publicLink)) {
        try {
            if (!is_dir($storageDir)) {
                @mkdir($storageDir, 0755, true);
                @chmod($storageDir, 0755);
            }
            @symlink($storageDir, $publicLink);
            $output[] = "âœ“ Manual symlink created";
        } catch (\Exception $e) {
            $output[] = "âœ— Manual symlink failed: " . $e->getMessage();
        }
    }

    if (is_link($publicLink)) {
        $output[] = "âœ“ Storage link is active!";
    } else {
        $output[] = "âœ— Storage link still not working";
    }

    return implode("<br>", $output);
})->name('fix-storage-link');

Route::get('/convert-images-webp', function (Request $request, \App\Support\UploadedImageWebpConverter $converter) {
    $quality = (int) $request->query('quality', 82);
    $deleteOriginals = !$request->boolean('keep_originals', false);
    $dryRun = $request->boolean('dry_run', false);

    $result = $converter->run(
        quality: $quality,
        deleteOriginals: $deleteOriginals,
        dryRun: $dryRun
    );

    return response()->json($result, 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
})->name('convert-images-webp');

Route::get('/run-backup', function (Request $request, \App\Support\ProjectBackupRunner $runner) {
    $type = (string) $request->query('type', 'daily');
    $result = $runner->run($type);

    return response()->json($result, !empty($result['success']) ? 200 : 500, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
})->name('run-backup');

Route::get('/run-backup-15days', function (\App\Support\ProjectBackupRunner $runner) {
    $result = $runner->run('15days');

    return response()->json($result, !empty($result['success']) ? 200 : 500, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
})->name('run-backup.15days');

Route::get('/run-backup-monthly', function (\App\Support\ProjectBackupRunner $runner) {
    $result = $runner->run('monthly');

    return response()->json($result, !empty($result['success']) ? 200 : 500, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
})->name('run-backup.monthly');

Route::get('/run-scheduler', function (Request $request) {
    @set_time_limit(0);
    Artisan::call('schedule:run');
    $scheduleOutput = trim(Artisan::output());

    return response()->json([
        'success' => true,
        'ran_at' => now('Asia/Kolkata')->toDateTimeString(),
        'schedule_output' => $scheduleOutput,
    ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
})->name('run-scheduler');

Route::get('/npm-install', function (Request $request) {
    @set_time_limit(0);

    if (!is_file(base_path('package.json'))) {
        return response()->json([
            'success' => false,
            'message' => 'package.json not found in project root.',
        ], 404, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    $command = $request->boolean('prod', false)
        ? ['npm', 'install', '--omit=dev']
        : ['npm', 'install'];

    $result = \Illuminate\Support\Facades\Process::path(base_path())
        ->timeout(600)
        ->run($command);

    return response()->json([
        'success' => $result->successful(),
        'exit_code' => $result->exitCode(),
        'command' => implode(' ', $command),
        'node_modules_exists' => is_dir(base_path('node_modules')),
        'output' => array_values(array_filter(explode("\n", trim($result->output())))),
        'error_output' => trim($result->errorOutput()),
    ], $result->successful() ? 200 : 500, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
})->name('npm-install');
});

Route::get('/cron/scheduler', function (Request $request) {
    $expectedToken = (string) env('BACKUP_CRON_TOKEN', '');
    $providedToken = (string) $request->query('token', '');

    if ($expectedToken === '' || !hash_equals($expectedToken, $providedToken)) {
        abort(403, 'Invalid or missing cron token.');
    }

    @set_time_limit(0);
    Artisan::call('schedule:run');

    return response()->json([
        'success' => true,
        'ran_at' => now('Asia/Kolkata')->toDateTimeString(),
        'schedule_output' => trim(Artisan::output()),
    ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
})->name('cron.scheduler');

Route::get('/captcha/refresh/{key}', function (string $key) {
    $allowed = ['contact', 'career', 'admin_login', 'default'];
    $safeKey = in_array($key, $allowed, true) ? $key : 'default';
    return response()->json(\App\Support\MathCaptcha::generate($safeKey));
})->middleware('throttle:30,1')->name('captcha.refresh');


/*
|--------------------------------------------------------------------------
| Livewire Frontend Routes
|--------------------------------------------------------------------------
| Note: Some of these routes might be overridden by Standard Frontend Routes below.
*/

Route::get('/about-us', [\App\Http\Controllers\Frontend\PageController::class, 'aboutUs'])->name('frontend.about-us');
Route::get('/career', [\App\Http\Controllers\Frontend\PageController::class, 'career'])->name('frontend.career');
Route::post('/career/apply', [\App\Http\Controllers\Frontend\PageController::class, 'jobApplicationSubmit'])->middleware('throttle:10,1')->name('frontend.career.submit');
Route::get('/exhibition', [\App\Http\Controllers\Frontend\PageController::class, 'exhibition'])->name('frontend.exhibition');
Route::get('/exhibition-details/{id}', [\App\Http\Controllers\Frontend\PageController::class, 'exhibitionDetails'])->name('frontend.exhibition-details');
Route::get('/certificates', [\App\Http\Controllers\Frontend\PageController::class, 'certificates'])->name('frontend.certificates');
Route::get('/gallery', [\App\Http\Controllers\Frontend\PageController::class, 'gallery'])->name('frontend.gallery');
Route::get('/blogs', [\App\Http\Controllers\Frontend\PageController::class, 'blogs'])->name('frontend.blog-grid-col-3');
Route::get('/blog/{slug}', [\App\Http\Controllers\Frontend\PageController::class, 'blogDetail'])->name('frontend.blog-single-details');
    // Contact Us Page
    Route::get('/contact-us', [\App\Http\Controllers\Frontend\PageController::class, 'contactUs'])->name('frontend.contact-us');
    Route::post('/contact-us', [\App\Http\Controllers\Frontend\PageController::class, 'contactSubmit'])->middleware('throttle:10,1')->name('frontend.contact-us.submit');
Route::get('/home', [\App\Http\Controllers\Frontend\HomeController::class, 'index'])->name('frontend.home');
Route::get('/index-2', [\App\Http\Controllers\Frontend\HomeController::class, 'index'])->name('frontend.index-2');
Route::get('/our-history', [\App\Http\Controllers\Frontend\PageController::class, 'ourHistory'])->name('frontend.our-history');


/*
|--------------------------------------------------------------------------
| Standard Frontend Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [\App\Http\Controllers\Frontend\HomeController::class, 'index'])->name('frontend.index');

Route::get('/sitemap.xml', function () {
    $urls = [];
    $addUrl = static function (string $loc, ?string $lastmod = null, string $changefreq = 'weekly', string $priority = '0.8') use (&$urls) {
        $urls[] = [
            'loc' => $loc,
            'lastmod' => $lastmod,
            'changefreq' => $changefreq,
            'priority' => $priority,
        ];
    };

    $addUrl(url('/'), now()->toAtomString(), 'daily', '1.0');
    foreach ([
        '/about-us' => '0.8',
        '/our-history' => '0.7',
        '/products' => '0.9',
        '/gallery' => '0.8',
        '/exhibition' => '0.7',
        '/certificates' => '0.7',
        '/blogs' => '0.8',
        '/career' => '0.6',
        '/contact-us' => '0.8',
    ] as $path => $priority) {
        $addUrl(url($path), null, 'weekly', $priority);
    }

    foreach (Product::where('status', 'Active')->get(['slug', 'is_parent', 'updated_at']) as $product) {
        if (!empty($product->slug)) {
            $routePath = $product->is_parent
                ? '/our-product/' . $product->slug . '/category'
                : '/our-product/' . $product->slug;
            $addUrl(url($routePath), optional($product->updated_at)->toAtomString(), 'weekly', '0.9');
        }
    }

    foreach (Blog::where('status', 'Active')->get(['slug', 'updated_at']) as $blog) {
        if (!empty($blog->slug)) {
            $addUrl(url('/blog/' . $blog->slug), optional($blog->updated_at)->toAtomString(), 'monthly', '0.7');
        }
    }

    foreach (\App\Models\Exhibition::where('status', 'Active')->get(['id', 'updated_at']) as $exhibition) {
        $addUrl(url('/exhibition-details/' . $exhibition->id), optional($exhibition->updated_at)->toAtomString(), 'monthly', '0.6');
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($urls as $item) {
        $xml .= "  <url>\n";
        $xml .= '    <loc>' . e($item['loc']) . "</loc>\n";
        if (!empty($item['lastmod'])) {
            $xml .= '    <lastmod>' . e($item['lastmod']) . "</lastmod>\n";
        }
        $xml .= '    <changefreq>' . e($item['changefreq']) . "</changefreq>\n";
        $xml .= '    <priority>' . e($item['priority']) . "</priority>\n";
        $xml .= "  </url>\n";
    }
    $xml .= '</urlset>';

    return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
})->name('sitemap');

// about-us is now handled by frontend.about-us route above (PageController)

Route::get('/company-profile', function () {
    $mainSection = HomePage::where('section_type', 'about_us')->first();
    $mission = AboutUs::find(1);
    $vision = AboutUs::find(2);
    $goal = AboutUs::find(3);
    $teamMembers = TeamPartner::where('type', 'Member')->where('status', 'Active')->get();
    $testimonials = Testimonial::where('status', 'Active')->get();
    
    return view('frontend.company-profile', compact('mainSection', 'mission', 'vision', 'goal', 'teamMembers', 'testimonials'));
})->name('company-profile');

Route::get('/our-clients', function () {
    $videoSection = HomePage::where('section_type', 'our_clients')->first();
    $clients = Client::where('status', 'Active')->orderBy('id', 'asc')->get();
    $pageBannerImage = asset('frontend/images/bg/titlebar-bg.jpg');
    
    return view('frontend.our-clients', compact('videoSection', 'clients', 'pageBannerImage'));
})->name('our-clients');

Route::get('/certificate', function () {
    return view('frontend.certificate');
})->name('certificate');

Route::get('/products', function () {
    $products = Product::where(function ($q) {
        $q->whereNull('parent_id')->orWhere('parent_id', 0);
    })->where('status', 'Active')->where('is_visible', 1)->get();
    
    $headerSettings = \Illuminate\Support\Facades\Storage::disk('local')->exists('header_settings.json') ? json_decode(\Illuminate\Support\Facades\Storage::disk('local')->get('header_settings.json'), true) : [];
    $headerProductIds = $headerSettings['all_machines'] ?? [];
    if (!empty($headerProductIds)) {
        $products = $products->sortBy(function($model) use ($headerProductIds) {
            $pos = array_search($model->id, $headerProductIds);
            return $pos === false ? 99999 : $pos;
        })->values();
    }
    
    return view('frontend.services', compact('products'));
})->name('products');

Route::get('/our-product/{slug?}', function ($slug = null) {
    if ($slug) {
        $product = Product::where('slug', $slug)->firstOrFail();
    } else {
        $product = Product::where('status', 'Active')->first();
        if (!$product) {
            abort(404, 'No products found.');
        }
    }

    // If the product is a category (parent), show its children
    if ($product->is_parent || Product::where('parent_id', $product->id)->exists()) {
        $parent = $product;
        $products = Product::where('parent_id', $parent->id)->where('status', 'Active')->where('is_visible', 1)->get();
        return view('frontend.services', compact('products', 'parent'));
    }

    // Fetch related products: Only show if explicitly selected in backend
    $relatedProducts = collect();
    $relatedIds = $product->related_products;
    if (!empty($relatedIds) && is_array($relatedIds)) {
        $relatedProducts = \App\Models\Product::whereIn('id', $relatedIds)
                                  ->where('status', 'Active')
                                  ->where('is_visible', 1)
                                  ->get();
    }

    // Otherwise, show the single product details
    return view('frontend.product-details', compact('product', 'relatedProducts'));
})->name('product-details');

// Keep the name alias for backward compatibility in blade files if any missed
Route::get('/our-product/{slug}/category', function ($slug) {
    return redirect()->route('product-details', ['slug' => $slug]);
})->name('products.children');


/*
|--------------------------------------------------------------------------
| Backend View Routes (Admin Panel)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    
    // ==========================================
    // Auth Routes (Public)
    // ==========================================
    Route::get('login', [\App\Http\Controllers\Backend\LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [\App\Http\Controllers\Backend\LoginController::class, 'login'])->middleware('throttle:10,1')->name('login.post');
    Route::match(['get', 'post'], 'logout', [\App\Http\Controllers\Backend\LoginController::class, 'logout'])->name('logout');

    // ==========================================
    // Protected Admin Routes
    // ==========================================
    Route::middleware(['auth'])->group(function () {

    Route::get('/', [\App\Http\Controllers\Backend\DashboardController::class, 'index'])->name('dashboard');
    Route::get('dashboard', [\App\Http\Controllers\Backend\DashboardController::class, 'index'])->name('dashboard.alt');
    
    Route::view('forgot-password', 'backend.auth-forgot-password-basic')->name('forgot-password');
    Route::view('reset-password', 'backend.auth-reset-password-basic')->name('reset-password');
    Route::view('change-password', 'backend.change-password')->name('change-password');
    
    // ==========================================
    // Default Data for Views
    // ==========================================
    $dummyObj = new class {
        public function __get($name) { return null; }
    };

    $defaults = [
        'type' => 'original',
        'totalOriginal' => 0,
        'totalCopies' => 0,
        'content' => $dummyObj,
        'settings' => class_exists('App\Models\GeneralSetting') ? (GeneralSetting::first() ?: $dummyObj) : $dummyObj,
        'footer_settings' => class_exists('App\Models\FooterSetting') ? (App\Models\FooterSetting::first() ?: $dummyObj) : $dummyObj,
        'mainSection' => $dummyObj,
        'mission' => $dummyObj,
        'vision' => $dummyObj,
        'goal' => $dummyObj,
        'homePage' => $dummyObj,
        'homePageAbout' => $dummyObj,
        'user' => class_exists('App\Models\User') ? User::first() : $dummyObj,
        'products' => class_exists('App\Models\Product') ? Product::orderBy('id', 'desc')->get() : [],
        'blogs' => class_exists('App\Models\Blog') ? Blog::orderBy('id', 'desc')->get() : [],
        'careers' => [],
        'clients' => class_exists('App\Models\Client') ? Client::orderBy('id', 'desc')->get() : [],
        'contacts' => [],
        'dealers' => [],
        'inquiries' => [],
        'faqs' => class_exists('App\Models\Faq') ? Faq::orderBy('id', 'desc')->get() : [],
        'gallery' => [],
        'galleries' => [],
        'job_applications' => [],
        'applications' => [],
        'page_banners' => [],
        'banners' => [],
        'testimonials' => class_exists('App\Models\Testimonial') ? Testimonial::orderBy('id', 'desc')->get() : [],
        'items' => class_exists('App\Models\TeamPartner') ? TeamPartner::orderBy('id', 'desc')->get() : [],
        'sliders' => class_exists('App\Models\Slider') ? Slider::orderBy('id', 'desc')->get() : [],
        'industries' => [],
        'defaultQuickLinks' => [],
        'exhibitions' => [],
        'defaultSpecs' => [],
        'parent_products' => class_exists('App\Models\Product') ? Product::orderBy('id', 'desc')->get() : [],
        'roles' => [],
        'users' => class_exists('App\Models\User') ? User::orderBy('id', 'desc')->get() : []
    ];

    // ==========================================
    // Profile Management
    // ==========================================
    Route::get('profile', function () use ($defaults) {
        return view('backend.pages-profile-user', $defaults);
    })->name('profile');
    
    Route::post('profile', function (Request $request) {
        $user = auth()->user();
        if ($user) {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:users,email,' . $user->id,
                'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            ]);
            $data = [
                'name' => $validated['name'],
                'email' => $validated['email'],
            ];
            if ($request->hasFile('profile_image')) {
                $data['profile_image'] = \App\Support\UploadedImageWebpConverter::moveAsWebp($request->file('profile_image'), 'uploads/profile_images');
            }
            $user->update($data);
        }
        return redirect()->route('admin.profile', ['tab' => 'profile'])->with('success', 'Profile updated successfully!');
    })->name('profile.update');
    
    Route::post('profile/password', function (Request $request) {
        $user = auth()->user();
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);
        if ($user) {
            $user->update([
                'password' => bcrypt($request->password),
                'remember_token' => \Illuminate\Support\Str::random(60),
            ]);
            $request->session()->regenerate();
        }
        return redirect()->route('admin.profile', ['tab' => 'password'])->with('success', 'Password changed successfully!');
    })->name('profile.password');

    // ==========================================
    // Blogs Management
    // ==========================================
    Route::get('blogs', function () use ($defaults) {
        return view('backend.blogs.index', $defaults);
    })->name('blogs.index');
    
    Route::get('blogs/create', function () use ($defaults) {
        return view('backend.blogs.create', $defaults);
    })->name('blogs.create');
    
    Route::get('blogs/{id}/edit', function ($id) use ($defaults) {
        $defaults['blog'] = class_exists('App\Models\Blog') ? Blog::find($id) : null;
        return view('backend.blogs.edit', $defaults);
    })->name('blogs.edit');
    
    Route::put('blogs/{id}', function (Request $request, $id) {
        if (class_exists('App\Models\Blog')) {
            $blog = Blog::find($id);
            if ($blog) {
                $data = $request->except(['_token', '_method', 'image']);
                if ($request->hasFile('image')) {
                    $path = \App\Support\UploadedImageWebpConverter::storeAsWebp($request->file('image'), 'blogs', 'public');
                    $data['image'] = $path;
                }
                $blog->update($data);
            }
        }
        return redirect()->route('admin.blogs.index')->with('success', 'Blog updated successfully!');
    })->name('blogs.update');
    
    Route::delete('blogs/{id}', function ($id) {
        if (class_exists('App\Models\Blog')) {
            $blog = \App\Models\Blog::find($id);
            if ($blog) {
                if ($blog->image) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($blog->image);
                }
                $blog->delete();
            }
        }
        return redirect()->route('admin.blogs.index')->with('success', 'Blog deleted successfully!');
    })->name('blogs.destroy');

    // ==========================================
    // Gallery Management
    // ==========================================
    Route::get('gallery', function () use ($defaults) {
        $defaults['galleries'] = Gallery::all();
        return view('backend.gallery.index', $defaults);
    })->name('gallery.index');

    Route::post('gallery/set-default', function (Request $request) {
        $id = $request->input('id');
        
        Gallery::query()->update(['is_default' => false]);
        
        if ($id && $id !== 'all') {
            $gallery = Gallery::findOrFail($id);
            $gallery->update(['is_default' => true]);
            $tabName = $gallery->tab_name;
        } else {
            $tabName = 'All';
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "'{$tabName}' is now set as the default active tab!",
                'default_id' => $id
            ]);
        }
        
        return back()->with('success', "'{$tabName}' is now set as the default active tab!");
    })->name('gallery.set-default');
    
    Route::post('gallery', function (Request $request) {
        Gallery::create([
            'tab_name' => $request->tab_name,
            'status' => $request->status ?? 'inactive',
            'images' => []
        ]);
        return back()->with('success', 'Gallery tab created successfully!');
    })->name('gallery.store');
    
    Route::put('gallery/{id?}', function (Request $request, $id) {
        Gallery::findOrFail($id)->update([
            'tab_name' => $request->tab_name,
            'status' => $request->status ?? 'inactive'
        ]);
        return back()->with('success', 'Gallery tab updated successfully!');
    })->name('gallery.update');
    
    Route::delete('gallery/{id?}', function ($id) {
        Gallery::findOrFail($id)->delete();
        return back()->with('success', 'Gallery tab deleted successfully!');
    })->name('gallery.destroy');
    
    Route::get('gallery/{id}', function ($id) use ($defaults) {
        $defaults['gallery'] = Gallery::findOrFail($id);
        return view('backend.gallery.show', $defaults);
    })->name('gallery.show');
    
    Route::post('gallery/{id}/upload', function (Request $request, $id) {
        $request->validate([
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ]);
        $gallery = Gallery::findOrFail($id);
        $images = $gallery->images ?? [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = \App\Support\UploadedImageWebpConverter::storeAsWebp($file, 'gallery', 'public');
                $images[] = $path;
            }
            $gallery->update(['images' => $images]);
        }
        return back()->with('success', 'Images uploaded successfully!');
    })->name('gallery.upload');
    
    Route::post('gallery/{id}/delete-image', function (Request $request, $id) {
        $request->validate([
            'image_path' => 'required|string|max:500',
        ]);
        $gallery = Gallery::findOrFail($id);
        $images = $gallery->images ?? [];
        $pathToRemove = $request->input('image_path');
        if (!in_array($pathToRemove, $images, true)) {
            abort(403, 'Invalid image path.');
        }
        $images = array_values(array_filter($images, function ($img) use ($pathToRemove) {
            return $img !== $pathToRemove;
        }));
        $gallery->update(['images' => $images]);
        Storage::disk('public')->delete($pathToRemove);
        return back()->with('success', 'Image deleted successfully!');
    })->name('gallery.delete_image');

    // ==========================================
    // Other Resources & Simple Views
    // ==========================================
    Route::resource('careers', CareerController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('job-applications', JobApplicationController::class)->only(['index', 'show', 'destroy']);
    
    Route::resource('contacts', \App\Http\Controllers\Backend\ContactController::class)->only(['index', 'show', 'destroy']);
    Route::get('dealers', function () use ($defaults) { return view('backend.dealers.index', $defaults); })->name('dealers.index');
    Route::post('faqs/update-section', [\App\Http\Controllers\Backend\FaqController::class, 'updateSection'])->name('faqs.update-section');
    Route::resource('faqs', \App\Http\Controllers\Backend\FaqController::class);
    // Route::get('page-banners', function () use ($defaults) { return view('backend.page_banners.index', $defaults); })->name('page-banners.index');
    Route::get('roles', function () use ($defaults) { return view('backend.roles.index', $defaults); })->name('roles.index');
    Route::resource('users', \App\Http\Controllers\Backend\UserController::class);

    Route::resource('products', ProductController::class);
    Route::post('products/{product}/copy', [ProductController::class, 'copy'])->name('products.copy');

    // ==========================================
    // Website Pages Settings
    // ==========================================
    Route::prefix('website-pages')->name('website-pages.')->group(function () use ($defaults) {
        Route::get('header-settings', function () use ($defaults) { 
            $headerSettings = \Illuminate\Support\Facades\Storage::disk('local')->exists('header_settings.json') ? json_decode(\Illuminate\Support\Facades\Storage::disk('local')->get('header_settings.json'), true) : [];
            $defaults['selectedAll'] = $headerSettings['all_machines'] ?? [];
            $defaults['headerSettings'] = $headerSettings;
            return view('backend.website-pages.header-settings', $defaults); 
        })->name('header-settings');
        
        Route::post('header-settings', function (Illuminate\Http\Request $request) {
            $request->validate([
                'brochure_file' => 'nullable|file|mimes:pdf,doc,docx|max:51200',
                'video_file' => 'nullable|file|mimes:mp4,webm,ogg,mov|max:102400',
                'video_link' => 'nullable|string|max:500',
                'brochure_title' => 'nullable|string|max:100',
                'video_title' => 'nullable|string|max:100',
            ]);

            $headerSettings = \Illuminate\Support\Facades\Storage::disk('local')->exists('header_settings.json') ? json_decode(\Illuminate\Support\Facades\Storage::disk('local')->get('header_settings.json'), true) : [];

            $headerSettings['all_machines'] = $request->input('all_machines', []);
            $headerSettings['brochure_title'] = $request->input('brochure_title', 'Brochure');
            $headerSettings['video_title'] = $request->input('video_title', 'Watch Video');
            $headerSettings['video_link'] = $request->input('video_link', null);

            // Handle brochure file upload
            if ($request->hasFile('brochure_file')) {
                if (!empty($headerSettings['brochure_file']) && \Illuminate\Support\Facades\Storage::disk('public')->exists($headerSettings['brochure_file'])) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($headerSettings['brochure_file']);
                }
                $headerSettings['brochure_file'] = $request->file('brochure_file')->store('header/brochures', 'public');
            } elseif ($request->boolean('remove_brochure')) {
                if (!empty($headerSettings['brochure_file']) && \Illuminate\Support\Facades\Storage::disk('public')->exists($headerSettings['brochure_file'])) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($headerSettings['brochure_file']);
                }
                $headerSettings['brochure_file'] = null;
            }

            // Handle video file upload
            if ($request->hasFile('video_file')) {
                if (!empty($headerSettings['video_file']) && \Illuminate\Support\Facades\Storage::disk('public')->exists($headerSettings['video_file'])) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($headerSettings['video_file']);
                }
                $headerSettings['video_file'] = $request->file('video_file')->store('header/videos', 'public');
            } elseif ($request->boolean('remove_video')) {
                if (!empty($headerSettings['video_file']) && \Illuminate\Support\Facades\Storage::disk('public')->exists($headerSettings['video_file'])) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($headerSettings['video_file']);
                }
                $headerSettings['video_file'] = null;
            }

            \Illuminate\Support\Facades\Storage::disk('local')->put('header_settings.json', json_encode($headerSettings, JSON_PRETTY_PRINT));
            return redirect()->back()->with('success', 'Header Settings saved successfully!');
        })->name('header-settings.post');
        
        Route::get('footer-settings', function () use ($defaults) { 
            // Use FooterSetting for this view
            $defaults['settings'] = class_exists('App\Models\FooterSetting') ? (\App\Models\FooterSetting::first() ?: clone $defaults['settings']) : clone $defaults['settings'];
            return view('backend.website-pages.footer-settings', $defaults); 
        })->name('footer-settings');
        Route::post('footer-settings', function (Illuminate\Http\Request $request) {
            $settings = \App\Models\FooterSetting::first();
            if (!$settings) {
                $settings = new \App\Models\FooterSetting();
            }
            $data = $request->except(['_token', '_method']);
            
            // Transform quick_links
            if (isset($data['quick_links']) && is_array($data['quick_links'])) {
                $formattedQuickLinks = [];
                if (isset($data['quick_links']['title']) && is_array($data['quick_links']['title'])) {
                    foreach ($data['quick_links']['title'] as $key => $title) {
                        if (!empty($title)) {
                            $formattedQuickLinks[] = [
                                'title' => $title,
                                'url' => $data['quick_links']['url'][$key] ?? '#'
                            ];
                        }
                    }
                }
                $data['quick_links'] = json_encode($formattedQuickLinks);
            }
            
            // Transform other_links
            if (isset($data['other_links']) && is_array($data['other_links'])) {
                $formattedOtherLinks = [];
                if (isset($data['other_links']['title']) && is_array($data['other_links']['title'])) {
                    foreach ($data['other_links']['title'] as $key => $title) {
                        if (!empty($title)) {
                            $formattedOtherLinks[] = [
                                'title' => $title,
                                'url' => $data['other_links']['url'][$key] ?? '#'
                            ];
                        }
                    }
                }
                $data['other_links'] = json_encode($formattedOtherLinks);
            }

            $settings->fill($data);
            $settings->save();
            return redirect()->route('admin.website-pages.footer-settings')->with('success', 'Footer Settings updated successfully!');
        })->name('footer-settings.post');

        Route::get('default-image-settings', function () use ($defaults) { return view('backend.website-pages.default-image-settings', $defaults); })->name('default-image-settings');
        Route::post('default-image-settings', function (\Illuminate\Http\Request $request) {
            $request->validate([
                'default_banner_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
                'default_product_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
                'default_application_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
                'default_industry_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
                'default_icon_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            ]);
            $settings = \App\Models\GeneralSetting::first() ?? new \App\Models\GeneralSetting();
            $fields = ['default_banner_image', 'default_product_image', 'default_application_image', 'default_industry_image', 'default_icon_image'];
            foreach ($fields as $field) {
                if ($request->hasFile($field)) {
                    if ($settings->$field) \Illuminate\Support\Facades\Storage::disk('public')->delete($settings->$field);
                    $settings->$field = \App\Support\UploadedImageWebpConverter::storeAsWebp($request->file($field), 'defaults', 'public');
                }
            }
            $settings->save();
            return redirect()->route('admin.website-pages.default-image-settings')->with('success', 'Default Images updated successfully!');
        })->name('default-image-settings.post');
        
        Route::get('general-settings', function () use ($defaults) { return view('backend.website-pages.general-settings', $defaults); })->name('general-settings');
        Route::post('general-settings', function (Request $request) {
            $settings = GeneralSetting::first();
            if (!$settings) {
                $settings = new GeneralSetting();
            }
            $settings->fill($request->except(['_token', '_method']));
            $settings->save();
            return redirect()->route('admin.website-pages.general-settings')->with('success', 'General Settings updated successfully!');
        });
        
        Route::resource('sliders', \App\Http\Controllers\Backend\SliderController::class)->except('show');
        
        Route::get('about-us', function () use ($defaults) {
            $defaults['mainSection'] = HomePage::firstOrCreate(['section_type' => 'about_us'], ['title' => '']);
            $defaults['mission'] = AboutUs::firstOrCreate(['id' => 1], ['sub_content_title' => 'Mission']);
            $defaults['vision'] = AboutUs::firstOrCreate(['id' => 2], ['sub_content_title' => 'Vision']);
            $defaults['goal'] = AboutUs::firstOrCreate(['id' => 3], ['sub_content_title' => 'Goal']);
            $defaults['missionCheckpoints'] = json_decode($defaults['mission']->checkpoints ?? '[]');
            $defaults['visionCheckpoints'] = json_decode($defaults['vision']->checkpoints ?? '[]');
            $defaults['goalCheckpoints'] = json_decode($defaults['goal']->checkpoints ?? '[]');
            return view('backend.website-pages.about-us.index', $defaults);
        })->name('about-us.index');

        Route::post('about-us', function (Request $request) {
            $mainSection = HomePage::firstOrCreate(['section_type' => 'about_us']);
            $mainData = $request->except([
                '_token', '_method', 
                'mission_title', 'mission_description', 'mission_checkpoints', 
                'vision_title', 'vision_description', 'vision_checkpoints', 
                'goal_title', 'goal_description', 'goal_checkpoints', 
                'photo', 'about_page_photo', 'sub_title'
            ]);
            $mainData['subtitle'] = $request->sub_title;

            if ($request->hasFile('photo')) {
                $mainData['photo'] = \App\Support\UploadedImageWebpConverter::storeAsWebp($request->file('photo'), 'about_us', 'public');
            }
            if ($request->hasFile('about_page_photo')) {
                $mainData['about_page_photo'] = \App\Support\UploadedImageWebpConverter::storeAsWebp($request->file('about_page_photo'), 'about_us', 'public');
            }
            $mainSection->update($mainData);

            $missionCheckpoints = array_map(function ($title) { return ['title' => $title]; }, array_filter($request->mission_checkpoints ?? []));
            AboutUs::updateOrCreate(['id' => 1], [
                'sub_content_title' => $request->mission_title,
                'sub_content_description' => $request->mission_description,
                'checkpoints' => json_encode($missionCheckpoints)
            ]);

            $visionCheckpoints = array_map(function ($title) { return ['title' => $title]; }, array_filter($request->vision_checkpoints ?? []));
            AboutUs::updateOrCreate(['id' => 2], [
                'sub_content_title' => $request->vision_title,
                'sub_content_description' => $request->vision_description,
                'checkpoints' => json_encode($visionCheckpoints)
            ]);

            $goalCheckpoints = array_map(function ($title) { return ['title' => $title]; }, array_filter($request->goal_checkpoints ?? []));
            AboutUs::updateOrCreate(['id' => 3], [
                'sub_content_title' => $request->goal_title,
                'sub_content_description' => $request->goal_description,
                'checkpoints' => json_encode($goalCheckpoints)
            ]);

            return redirect()->route('admin.website-pages.about-us.index')->with('success', 'About Us updated successfully!');
        });
        
        // Video Section
        Route::get('video-section', function () use ($defaults) { 
            $defaults['content'] = HomePage::firstOrCreate(['section_type' => 'video_section']);
            return view('backend.website-pages.video-section.index', $defaults); 
        })->name('video-section.index');

        Route::post('video-section', function (Request $request) {
            $request->validate([
                'title' => 'nullable|string|max:255',
                'video_link' => 'nullable|string|max:500',
                'video_file' => 'nullable|file|mimes:mp4,webm,ogg,mov|max:102400',
                'background_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            ]);
            $content = HomePage::firstOrCreate(['section_type' => 'video_section']);
            $data = [
                'title' => $request->input('title'),
                'btn_link' => $request->input('video_link'),
            ];

            if ($request->hasFile('video_file')) {
                if ($content->video_file && Storage::disk('public')->exists($content->video_file)) {
                    Storage::disk('public')->delete($content->video_file);
                }
                $data['video_file'] = $request->file('video_file')->store('video_section', 'public');
            }

            if ($request->hasFile('background_photo')) {
                if ($content->background_photo && Storage::disk('public')->exists($content->background_photo)) {
                    Storage::disk('public')->delete($content->background_photo);
                }
                $data['background_photo'] = \App\Support\UploadedImageWebpConverter::storeAsWebp($request->file('background_photo'), 'video_section', 'public');
            }

            $content->update($data);

            return redirect()->back()->with('success', 'Video Section updated successfully!');
        })->name('video-section.update');

        // Our Clients Page Section
        Route::get('our-clients', function () use ($defaults) { 
            $defaults['content'] = HomePage::firstOrCreate(['section_type' => 'our_clients']);
            return view('backend.website-pages.our-clients.index', $defaults); 
        })->name('our-clients.index');

        Route::post('our-clients', function (Request $request) {
            $request->validate([
                'title' => 'nullable|string|max:255',
                'video_link' => 'nullable|string|max:500',
                'video_file' => 'nullable|file|mimes:mp4,webm,ogg,mov|max:102400',
                'background_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            ]);
            $content = HomePage::firstOrCreate(['section_type' => 'our_clients']);
            $data = [
                'title' => $request->input('title'),
                'btn_link' => $request->input('video_link'),
            ];

            if ($request->hasFile('video_file')) {
                if ($content->video_file && Storage::disk('public')->exists($content->video_file)) {
                    Storage::disk('public')->delete($content->video_file);
                }
                $data['video_file'] = $request->file('video_file')->store('our_clients', 'public');
            }

            if ($request->hasFile('background_photo')) {
                if ($content->background_photo && Storage::disk('public')->exists($content->background_photo)) {
                    Storage::disk('public')->delete($content->background_photo);
                }
                $data['background_photo'] = \App\Support\UploadedImageWebpConverter::storeAsWebp($request->file('background_photo'), 'our_clients', 'public');
            }

            $content->update($data);

            return redirect()->back()->with('success', 'Our Clients section updated successfully!');
        })->name('our-clients.update');

        // Product Section
        Route::get('product-section', function () use ($defaults) { 
            $defaults['content'] = HomePage::firstOrCreate(['section_type' => 'product_section']);
            $defaults['products'] = Product::where('status', 'Active')->orderBy('title', 'asc')->get();
            return view('backend.website-pages.product-section.index', $defaults); 
        })->name('product-section.index');

        Route::post('product-section', function (Request $request) {
            $content = HomePage::firstOrCreate(['section_type' => 'product_section']);
            $data = [
                'title' => $request->input('title'),
                'subtitle' => $request->input('subtitle'),
            ];
            for ($i = 1; $i <= 9; $i++) {
                $data['subtitle_text' . $i] = $request->input('product_id' . $i);
            }
            $content->update($data);

            return redirect()->back()->with('success', 'Product Section updated successfully!');
        })->name('product-section.update');
        Route::get('page-banners', [\App\Http\Controllers\PageBannerController::class, 'index'])->name('page-banners.index');
        Route::post('page-banners', [\App\Http\Controllers\PageBannerController::class, 'update'])->name('page-banners.update');
        Route::resource('testimonials', \App\Http\Controllers\Backend\TestimonialController::class)->except('show');
        Route::resource('exhibitions', ExhibitionController::class);
        Route::resource('team-partners', TeamPartnerController::class);
        Route::get('welcome-popup', [\App\Http\Controllers\Backend\WelcomePopupController::class, 'index'])->name('welcome-popup');
        Route::post('welcome-popup', [\App\Http\Controllers\Backend\WelcomePopupController::class, 'store'])->name('welcome-popup.store');
        Route::get('brochure-page', function () use ($defaults) { return view('backend.website-pages.brochure-page', $defaults); })->name('brochure-page.index');
        Route::resource('country-contacts', \App\Http\Controllers\Backend\CountryContactController::class)->except('show');
    });
    }); // end auth middleware
});
