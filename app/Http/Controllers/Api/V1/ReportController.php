<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Campaign;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\CampaignReportRequest;


class ReportController extends Controller
{


public function campaigns(CampaignReportRequest $request)
{
    $filters = $request->validated();

    $query = Campaign::query()
        ->select([
            'campaigns.id',
            'campaigns.name',
            DB::raw('COUNT(campaign_location.location_id) as locations_count'),
            DB::raw('COALESCE(SUM(campaign_location.slots_per_day), 0) as total_slots_per_day'),
        ])
        ->leftJoin('campaign_location', 'campaigns.id', '=', 'campaign_location.campaign_id')
        ->groupBy('campaigns.id', 'campaigns.name');

    // Filter: status
    if (!empty($filters['status'])) {
        $query->where('campaigns.status', $filters['status']);
    }

    // Filter: date range (wir filtern nach start_date)
    if (!empty($filters['date_from'])) {
        $query->whereDate('campaigns.start_date', '>=', $filters['date_from']);
    }

    if (!empty($filters['date_to'])) {
        $query->whereDate('campaigns.start_date', '<=', $filters['date_to']);
    }

    // Pagination
    $perPage = $filters['per_page'] ?? 10;

    $report = $query->paginate($perPage);

    return response()->json($report);
}

}
