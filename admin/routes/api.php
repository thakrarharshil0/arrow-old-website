<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

// Public Endpoints for Next.js Frontend
Route::get('/hero-slides', [ApiController::class, 'getHeroSlides']);
Route::get('/featured-projects', [ApiController::class, 'getFeaturedProjects']);
Route::get('/projects', [ApiController::class, 'getAllProjects']);
Route::get('/clients', [ApiController::class, 'getClients']);
Route::get('/testimonials', [ApiController::class, 'getTestimonials']);
Route::get('/career-jobs', [ApiController::class, 'getCareerJobs']);

// Submission Endpoints
Route::post('/job-applications', [ApiController::class, 'submitJobApplication']);
Route::post('/contact-inquiries', [ApiController::class, 'submitContactInquiry']);
Route::post('/track-visit', [ApiController::class, 'trackPageVisit']);
