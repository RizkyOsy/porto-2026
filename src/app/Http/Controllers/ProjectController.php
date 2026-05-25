<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Project;
use App\Models\ProjectProgress;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Skill;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $siteSetting = SiteSetting::query()->first();

        if (! $siteSetting) {
            $siteSetting = SiteSetting::query()->create(
                SiteSetting::defaultData()
            );
        }

        $skills = Skill::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->latest()
            ->get();

        $projects = Project::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->latest()
            ->get();

        $contacts = Contact::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->latest()
            ->get();

        $projectProgresses = ProjectProgress::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->latest()
            ->get();

        $services = Service::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->latest()
            ->get();

        return view('welcome', compact(
            'siteSetting',
            'skills',
            'projects',
            'contacts',
            'projectProgresses',
            'services',
        ));
    }
}