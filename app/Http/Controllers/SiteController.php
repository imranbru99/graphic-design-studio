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

        return back()->with('success', 'Thanks! Glyphmesa will follow up within one business day.');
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
            'brand-identity' => [
                'title' => 'Brand Identity',
                'summary' => 'Logo, type, color, and usage guidelines for growing brands.',
                'body' => 'Glyphmesa delivers identity kits with file formats printers and web teams can actually use.',
                'image' => 'https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&w=1600&q=80',
            ],
            'packaging-design' => [
                'title' => 'Packaging Design',
                'summary' => 'Structural-aware packaging with dielines and print specs.',
                'body' => 'Packaging projects include substrate notes and press-ready exports stored on the job.',
                'image' => 'https://images.unsplash.com/photo-1626785774573-4b7993143493?auto=format&fit=crop&w=1600&q=80',
            ],
            'print-collateral' => [
                'title' => 'Print Collateral',
                'summary' => 'Brochures, stationery, and sales sheets with production-ready files.',
                'body' => 'Collateral work locks bleed, color profiles, and revision history before print.',
                'image' => 'https://images.unsplash.com/photo-1572044162444-ad60f128bdea?auto=format&fit=crop&w=1600&q=80',
            ],
            'illustration-system' => [
                'title' => 'Illustration System',
                'summary' => 'Custom illustration languages that scale across campaigns.',
                'body' => 'Systems include style rules so future assets stay on-brand without reinventing.',
                'image' => 'https://images.unsplash.com/photo-1609921212029-bb5a28e60960?auto=format&fit=crop&w=1600&q=80',
            ],
            'environmental-graphics' => [
                'title' => 'Environmental Graphics',
                'summary' => 'Signage and space graphics coordinated with fabricators.',
                'body' => 'We design with install constraints in mind and hand off measured files.',
                'image' => 'https://images.unsplash.com/photo-1611162617213-7d7a39e9b1d7?auto=format&fit=crop&w=1600&q=80',
            ],
            'design-retainer' => [
                'title' => 'Design Retainer',
                'summary' => 'Monthly design capacity for ongoing asset needs.',
                'body' => 'Retainers track hours and deliverables so scope stays honest.',
                'image' => 'https://images.unsplash.com/photo-1634942537034-2531766767d1?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
