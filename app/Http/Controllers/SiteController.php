<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Gearnest will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'robotics-skills-intake' => [
                'title' => 'Robotics Skills Intake',
                'summary' => 'Robotics Skills Intake with ERP-tracked enrollments.',
                'body' => 'Gearnest robotics skills intake desks log skills maps, coach notes, and billing on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1485827783510-2d378205007f?auto=format&fit=crop&w=1600&q=80',
            ],
            'coding-logic-blocks' => [
                'title' => 'Coding & Logic Blocks',
                'summary' => 'Coding & Logic Blocks with ERP-tracked enrollments.',
                'body' => 'Gearnest coding logic blocks desks log skills maps, coach notes, and billing on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1600&q=80',
            ],
            'engineering-docs-lab' => [
                'title' => 'Engineering Docs Lab',
                'summary' => 'Engineering Docs Lab with ERP-tracked enrollments.',
                'body' => 'Gearnest engineering docs lab desks log skills maps, coach notes, and billing on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee302?auto=format&fit=crop&w=1600&q=80',
            ],
            'build-test-lab' => [
                'title' => 'Build & Test Lab',
                'summary' => 'Build & Test Lab with ERP-tracked enrollments.',
                'body' => 'Gearnest build test lab desks log skills maps, coach notes, and billing on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538e?auto=format&fit=crop&w=1600&q=80',
            ],
            'team-robotics-cohort' => [
                'title' => 'Team Robotics Cohort',
                'summary' => 'Team Robotics Cohort with ERP-tracked enrollments.',
                'body' => 'Gearnest team robotics cohort desks log skills maps, coach notes, and billing on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1516145408915-62cbb6f9210b?auto=format&fit=crop&w=1600&q=80',
            ],
            'showcase-review' => [
                'title' => 'Showcase Review',
                'summary' => 'Showcase Review with ERP-tracked enrollments.',
                'body' => 'Gearnest showcase review desks log skills maps, coach notes, and billing on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1535224328700-b1bf72997593?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
