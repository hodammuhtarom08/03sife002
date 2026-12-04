<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Schema;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'projects' => Schema::hasTable('projects') ? Project::count() : 0,
            'users' => Schema::hasTable('users') ? User::count() : 0,
            'articles' => Schema::hasTable('articles') ? Article::count() : 0,
            'products' => Schema::hasTable('products') ? Product::count() : 0,
            'galleries' => Schema::hasTable('galleries') ? Gallery::count() : 0,
            'company_profiles' => Schema::hasTable('company_profiles') ? CompanyProfile::count() : 0,
        ];

        return view('admin.home', compact('stats'));
    }
}
