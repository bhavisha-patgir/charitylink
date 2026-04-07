<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donation;
use App\Models\NgoRequest;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminReportController extends Controller
{
    public function index()
    {
        // 1. Donation Stats
        $donationsByType = Donation::select('resource_type', DB::raw('count(*) as total'))
                                   ->groupBy('resource_type')
                                   ->get();
                                   
        $donationsByStatus = Donation::select('donation_status', DB::raw('count(*) as total'))
                                     ->groupBy('donation_status')
                                     ->get();

        // 2. NGO Stats
        $ngoFulfillment = NgoRequest::select('request_status', DB::raw('count(*) as total'))
                                    ->groupBy('request_status')
                                    ->get();
                                    
        $topNgos = NgoRequest::select('ngo_id', DB::raw('count(*) as requests'))
                             ->with('ngo')
                             ->groupBy('ngo_id')
                             ->orderByDesc('requests')
                             ->limit(5)
                             ->get();

        // 3. Logistics Stats
        $taskStatus = Task::select('task_status', DB::raw('count(*) as total'))
                          ->groupBy('task_status')
                          ->get();

        $activeVolunteers = Task::select('volunteer_id', DB::raw('count(*) as tasks'))
                                ->where('task_status', 'completed')
                                ->with('volunteer.user')
                                ->groupBy('volunteer_id')
                                ->orderByDesc('tasks')
                                ->limit(5)
                                ->get();

        // 4. Intelligence Hub Stats
        $kpis = [
            'total_impact' => Donation::count(),
            'active_partners' => User::where('role', 'ngo')->where('status', 'active')->count(),
            'mission_success' => Donation::where('donation_status', 'received')->count(),
            'community_reach' => User::where('role', 'donor')->count(),
        ];

        // 5. Monthly Trend
        $donationsThisYear = Donation::whereYear('created_at', date('Y'))->get();
        $monthlyTrend = collect();
        
        $monthsOrder = ['January'=>1,'February'=>2,'March'=>3,'April'=>4,'May'=>5,'June'=>6,'July'=>7,'August'=>8,'September'=>9,'October'=>10,'November'=>11,'December'=>12];
        
        $grouped = $donationsThisYear->groupBy(function($d) {
            return $d->created_at->format('F');
        })->sortBy(function($items, $key) use ($monthsOrder) {
            return $monthsOrder[$key] ?? 13;
        });
        
        foreach ($grouped as $month => $items) {
            $monthlyTrend->push((object)['month' => $month, 'total' => $items->count()]);
        }

        return view('admin.reports.index', compact(
            'donationsByType', 
            'donationsByStatus', 
            'ngoFulfillment', 
            'topNgos', 
            'taskStatus', 
            'activeVolunteers',
            'kpis',
            'monthlyTrend'
        ));
    }
}
