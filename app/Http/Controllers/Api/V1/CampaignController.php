<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\AttachCampaignLocationsRequest;
use App\Http\Requests\StoreCampaignRequest;
use App\Http\Requests\UpdateCampaignRequest;
use App\Http\Resources\CampaignResource;
use App\Models\Campaign;
use App\Models\Location;
use App\Http\Resources\CampaignLocationResource;
use App\Http\Requests\UpdateCampaignLocationPivotRequest;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::latest()->paginate(10);

        return CampaignResource::collection($campaigns);
    }

    public function store(StoreCampaignRequest $request)
    {
        $campaign = Campaign::create($request->validated());

        return (new CampaignResource($campaign))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Campaign $campaign)
    {
        return new CampaignResource($campaign);
    }

    public function update(UpdateCampaignRequest $request, Campaign $campaign)
    {
        $campaign->update($request->validated());

        return new CampaignResource($campaign);
    }

    public function destroy(Campaign $campaign)
    {
        $campaign->delete();

        return response()->json([
            'message' => 'Campaign deleted',
        ]);
    }

   public function locations(Campaign $campaign)
{
    $campaign->load('locations');

    return CampaignLocationResource::collection($campaign->locations);
}

   public function attachLocations(AttachCampaignLocationsRequest $request, Campaign $campaign)
{
    $payload = collect($request->validated()['locations'])
        ->mapWithKeys(fn ($item) => [
            $item['id'] => [
                'slots_per_day' => $item['slots_per_day'] ?? 1,
            ],
        ])
        ->all();

    $campaign->locations()->syncWithoutDetaching($payload);

    $campaign->load('locations');

    return response()->json([
        'message' => 'Locations attached',
        'data' => CampaignLocationResource::collection($campaign->locations),
    ]);
}

    public function detachLocation(Campaign $campaign, Location $location)
    {
        $campaign->locations()->detach($location->id);

        return response()->json(['message' => 'Location detached'], 200);
    }
    public function updateLocationPivot(UpdateCampaignLocationPivotRequest $request, Campaign $campaign, Location $location)
{
    $campaign->locations()->updateExistingPivot(
        $location->id,
        ['slots_per_day' => $request->validated()['slots_per_day']]
    );

    return response()->json(['message' => 'Pivot updated'], 200);
}
}
