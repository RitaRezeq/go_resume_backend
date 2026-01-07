<?php

namespace Modules\Applicant\app\Http\Controllers;

use App\Actions\UpdateImageAction;
use App\Actions\UploadImageAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Modules\Applicant\app\Http\Requests\AddSkillRequest;
use Modules\Applicant\app\Http\Requests\UpdateSkillRequest;
use Modules\Applicant\app\Http\Resources\ExperienceResource;
use Modules\Applicant\app\Http\Resources\SkillResource;
use Modules\Applicant\app\Models\Experience;
use Modules\Applicant\app\Models\Skill;
use Spatie\QueryBuilder\QueryBuilder;

class SkillController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $columns = Schema::getColumnListing('skills');
        $skills = QueryBuilder::for(Skill::class)
            ->allowedFilters([
                ...$columns
            ])
            ->allowedSorts([
                ...$columns
            ])
            ->paginate($request->items_per_page);
        return apiResponse(
            'All skills',
            SkillResource::collection($skills)
        );
    }

    public function applicantSkills(Request $request): JsonResponse
    {
        $applicant = auth()->user()->applicant;
        $skills = $applicant->skills()
            ->paginate($request->items_per_page);
        return apiResponse(
            'All applicant skills',
            SkillResource::collection($skills),
        );
    }


    public function show(Skill $skill): JsonResponse
    {
        return apiResponse(
            'Skill details',
            new SkillResource($skill)
        );
    }

    public function store(AddSkillRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['icon'] = UploadImageAction::execute($data['icon'], 'skills_icons');
        $skill = Skill::create($data);
        return apiResponse(
            'Skill added successfully',
            new SkillResource($skill),
            201
        );
    }


    public function update(UpdateSkillRequest $request, Skill $skill): JsonResponse
    {
        $data = $request->validated();
        if (isset($data['icon']))
            $data['icon'] = UpdateImageAction::execute($data, 'icon', $skill->icon, 'skills_icons');

        $skill->update(array_filter($data));
        return apiResponse(
            'Skill updated successfully',
            new SkillResource($skill),
        );
    }

    public function destroy(Skill $skill): JsonResponse
    {
        $skill->delete();
        return apiResponse('Skill deleted successfully');
    }
}
