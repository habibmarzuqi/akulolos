<?php

namespace App\Http\Controllers\MasterData;

use App\Domain\MasterData\Queries\MasterDataOverviewQuery;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class MasterDataPageController extends Controller
{
    public function index(Request $request, MasterDataOverviewQuery $query): Response
    {
        Gate::authorize('master_data.viewAny');

        $user = $request->user();

        return Inertia::render('admin/master-data', [
            ...$query->summary(),
            'abilities' => [
                'canManagePrograms' => $user?->can('m03.program') ?? false,
            ],
            'status' => $request->session()->get('status'),
        ]);
    }
}
