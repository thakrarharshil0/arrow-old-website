<?php

namespace App\Http\Controllers;

use App\Models\HeroSlide;
use App\Models\Project;
use App\Models\Client;
use App\Models\Testimonial;
use App\Models\CareerJob;
use App\Models\JobApplication;
use App\Models\ContactInquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ApiController extends Controller
{
    // Helper to format full image URL
    protected function formatImageUrl(?string $path): ?string
    {
        if (!$path) return null;
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }
        return url('storage/' . $path);
    }

    // 1. Home Page Hero Slides
    public function getHeroSlides()
    {
        $slides = HeroSlide::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($slide) {
                return [
                    'id' => $slide->id,
                    'title' => $slide->title,
                    'subtitle' => $slide->subtitle,
                    'tagline' => $slide->tagline,
                    'location' => $slide->location,
                    'image' => $this->formatImageUrl($slide->image),
                    'video_url' => $slide->video_url,
                    'cta_text' => $slide->cta_text,
                    'cta_link' => $slide->cta_link,
                ];
            });

        return response()->json(['success' => true, 'data' => $slides]);
    }

    // 2. Home Page Featured Projects
    public function getFeaturedProjects()
    {
        $projects = Project::where('is_active', true)
            ->where('is_featured_home', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($project, $index) {
                return [
                    'id' => str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT),
                    'project_id' => $project->id,
                    'title' => $project->title,
                    'subtitle' => $project->subtitle,
                    'category' => $project->category ?? 'ARCHITECTURE',
                    'tag' => $project->category ?? 'ARCHITECTURE',
                    'location' => $project->location,
                    'image' => $this->formatImageUrl($project->image),
                    'year' => $project->year,
                    'description' => $project->description,
                ];
            });

        return response()->json(['success' => true, 'data' => $projects]);
    }

    // 3. All Projects (for /projects page)
    public function getAllProjects(Request $request)
    {
        $query = Project::where('is_active', true);

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        $projects = $query->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($project, $index) {
                return [
                    'id' => $project->id,
                    'title' => $project->title,
                    'subtitle' => $project->subtitle,
                    'category' => $project->category,
                    'location' => $project->location,
                    'image' => $this->formatImageUrl($project->image),
                    'description' => $project->description,
                    'client_name' => $project->client_name,
                    'year' => $project->year,
                ];
            });

        return response()->json(['success' => true, 'data' => $projects]);
    }

    // 4. Clients (Unified for Home page & Client page)
    public function getClients()
    {
        $clients = Client::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($client) {
                return [
                    'id' => $client->id,
                    'name' => $client->name,
                    'logo' => $this->formatImageUrl($client->logo),
                    'website' => $client->website,
                    'location' => $client->location,
                ];
            });

        return response()->json(['success' => true, 'data' => $clients]);
    }

    // 5. Testimonials (for Home page)
    public function getTestimonials()
    {
        $testimonials = Testimonial::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'client_name' => $item->name,
                    'role' => $item->role,
                    'designation' => $item->role,
                    'company' => $item->company,
                    'avatar' => $this->formatImageUrl($item->avatar),
                    'quote' => $item->quote,
                    'feedback' => $item->quote,
                    'rating' => $item->rating,
                ];
            });

        return response()->json(['success' => true, 'data' => $testimonials]);
    }

    // 6. Career Openings (for /career page)
    public function getCareerJobs()
    {
        $jobs = CareerJob::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($job) {
                return [
                    'id' => $job->id,
                    'title' => $job->title,
                    'department' => $job->department,
                    'jobType' => $job->job_type,
                    'workplaceType' => $job->workplace_type,
                    'location' => $job->location,
                    'experience' => $job->experience,
                    'salaryRange' => $job->salary_range,
                    'description' => $job->description,
                    'responsibilities' => is_array($job->responsibilities) ? $job->responsibilities : [],
                    'requirements' => is_array($job->requirements) ? $job->requirements : [],
                ];
            });

        return response()->json(['success' => true, 'data' => $jobs]);
    }

    // 7. Submit Job Application (from /career modal)
    public function submitJobApplication(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'career_job_id' => 'nullable|exists:career_jobs,id',
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:30',
            'current_location' => 'nullable|string|max:255',
            'total_experience' => 'nullable|string|max:50',
            'current_company' => 'nullable|string|max:255',
            'current_ctc' => 'nullable|string|max:50',
            'expected_ctc' => 'nullable|string|max:50',
            'notice_period' => 'nullable|string|max:50',
            'linkedin_url' => 'nullable|url|max:255',
            'cover_letter' => 'nullable|string',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();

        if ($request->hasFile('resume')) {
            $data['resume_path'] = $request->file('resume')->store('resumes', 'public');
            unset($data['resume']);
        } else {
            $data['resume_path'] = '';
        }

        if (empty($data['job_title_applied'])) {
            if (!empty($data['career_job_id'])) {
                $job = CareerJob::find($data['career_job_id']);
                $data['job_title_applied'] = $job?->title ?? 'General Application';
            } else {
                $data['job_title_applied'] = $request->input('job_title_applied', 'General Application');
            }
        }

        if (isset($data['cover_letter']) && empty($data['cover_note'])) {
            $data['cover_note'] = $data['cover_letter'];
        }

        $application = JobApplication::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Job application submitted successfully.',
            'id' => $application->id
        ], 201);
    }

    // 8. Submit Contact Inquiry / Slot Booking (from /contact page & Home CTA)
    public function submitContactInquiry(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:30',
            'company' => 'nullable|string|max:255',
            'project_type' => 'nullable|string|max:100',
            'preferred_date' => 'nullable|string|max:50',
            'preferred_time' => 'nullable|string|max:50',
            'message' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $inquiry = ContactInquiry::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Your inquiry has been received. Our team will contact you shortly.',
            'id' => $inquiry->id
        ], 201);
    }

    // 9. Track Page Visit for Analytics
    public function trackPageVisit(Request $request)
    {
        $request->validate([
            'page_path' => 'required|string|max:255',
            'page_title' => 'nullable|string|max:255',
            'visitor_id' => 'required|string|max:100',
        ]);

        $visit = \App\Models\PageVisit::create([
            'page_path' => $request->page_path,
            'page_title' => $request->page_title,
            'visitor_id' => $request->visitor_id,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string)$request->userAgent(), 0, 250),
            'referrer' => substr((string)$request->header('referer'), 0, 250),
        ]);

        return response()->json(['success' => true, 'id' => $visit->id]);
    }
}
