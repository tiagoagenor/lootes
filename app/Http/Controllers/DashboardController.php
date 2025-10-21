<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Project;
use App\Models\Lot;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $company = $user->company;

        if (!$company) {
            return redirect()->route('companies.create')
                ->with('error', 'Você precisa criar ou ser associado a uma empresa primeiro.');
        }

        // Estatísticas gerais
        $stats = [
            'total_projects' => $company->projects()->count(),
            'total_lots' => $company->lots()->count(),
            'available_lots' => $company->lots()->where('lots.status', 'available')->count(),
            'reserved_lots' => $company->lots()->where('lots.status', 'reserved')->count(),
            'sold_lots' => $company->lots()->where('lots.status', 'sold')->count(),
            'total_sales' => $company->sales()->where('sales.status', 'completed')->count(),
            'total_sales_value' => $company->sales()->where('sales.status', 'completed')->sum('sale_value'),
        ];

        // Projetos recentes
        $recent_projects = $company->projects()
            ->latest()
            ->limit(5)
            ->get();

        // Vendas recentes
        $recent_sales = $company->sales()
            ->with(['lot.project', 'broker'])
            ->latest()
            ->limit(5)
            ->get();

        // Top corretores
        $top_brokers = $company->users()
            ->where('role', 'broker')
            ->withCount(['sales as completed_sales_count' => function ($query) {
                $query->where('sales.status', 'completed');
            }])
            ->withSum(['sales as total_sales_value' => function ($query) {
                $query->where('sales.status', 'completed');
            }], 'sale_value')
            ->orderBy('total_sales_value', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact('stats', 'recent_projects', 'recent_sales', 'top_brokers', 'company'));
    }
}
