<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Modules\Admin\app\Http\ReportRequest;
use Modules\Admin\app\Http\Resources\AdminResource;
use Modules\Admin\app\Http\Resources\AdResource;
use Modules\Admin\app\Http\Resources\reportResource;
use Modules\Admin\app\Models\Ad;
use Modules\Admin\app\Models\Report;
use Spatie\QueryBuilder\QueryBuilder;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $columns = Schema::getColumnListing('admins');
        $admins = QueryBuilder::for(Ad::class)
            ->allowedFilters([
                ...$columns,
            ])
            ->allowedSorts([
                ...$columns
            ])
            ->paginate($request->items_per_page);
        return apiResponse(
            'All admins',
            AdminResource::collection($admins)
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'unique:admins,name|string',
            'email' => 'unique:admins,email|email',
            'password' => 'min:8|string'
        ]);
        $report = Admin::create($data);
        return apiResponse(
            'report added successfully',
            new AdminResource($report),
        );
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('admin::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('admin::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}
