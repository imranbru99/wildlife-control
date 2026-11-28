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

        return back()->with('success', 'Thanks! Trailmark will follow up within one business day — sooner for active animal emergencies.');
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
            'wildlife-inspection' => [
                'title' => 'Wildlife Inspection',
                'summary' => 'Entry-point survey with photo notes and a written exclusion plan.',
                'body' => 'Trailmark maps soffits, vents, chimneys, and ground-level gaps so the quote matches the real animal highway — not a guess from the driveway.',
                'image' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1600&q=80',
            ],
            'humane-exclusion' => [
                'title' => 'Humane Exclusion',
                'summary' => 'One-way doors and timed exit strategies for raccoons, squirrels, and bats.',
                'body' => 'We install exclusion devices matched to species behavior, then seal after activity clears so animals are not trapped inside walls.',
                'image' => 'https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1600&q=80',
            ],
            'attic-cleanup' => [
                'title' => 'Attic Cleanup',
                'summary' => 'Droppings removal, insulation decisions, and odor treatment after wildlife activity.',
                'body' => 'Cleanup scopes list contaminated materials, PPE needs, and insulation replace vs clean so buyers and insurers see a clear file.',
                'image' => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=1600&q=80',
            ],
            'animal-proofing' => [
                'title' => 'Animal Proofing',
                'summary' => 'Structural sealing, vent screens, and chimney caps that survive Front Range weather.',
                'body' => 'Proofing is the lasting fix. Trailmark uses materials suited to UV, wind, and freeze-thaw — not temporary foam alone.',
                'image' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1600&q=80',
            ],
            'emergency-board-up' => [
                'title' => 'Emergency Board-Up',
                'summary' => 'Same-day securing of openings after storm damage or active intrusion.',
                'body' => 'When animals or storms open a path overnight, we board and schedule proper exclusion so temporary plywood is not the final answer.',
                'image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1600&q=80',
            ],
            'follow-up-monitoring' => [
                'title' => 'Follow-up Monitoring',
                'summary' => 'Activity checks after exclusion until the site stays quiet.',
                'body' => 'Monitoring appointments confirm devices worked and sealing held before we close the job file.',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
