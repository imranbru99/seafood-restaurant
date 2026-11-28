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

        return back()->with('success', 'Thanks! Saltkeel will follow up within one business day.');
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
            'raw-bar' => [
                'title' => 'Raw Bar',
                'summary' => 'Oysters and chilled shellfish with receiving notes.',
                'body' => 'We shuck to seat time and keep cold-chain notes on the ticket — not a tray that sat too long.',
                'image' => 'https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=1600&q=80',
            ],
            'catch-of-day' => [
                'title' => 'Catch of Day',
                'summary' => 'Grilled or pan-seared fish matched to what landed.',
                'body' => 'Specials follow the receiving log so the board is honest.',
                'image' => 'https://images.unsplash.com/photo-1615141982883-c7ad0e69fd62?auto=format&fit=crop&w=1600&q=80',
            ],
            'shrimp-boil' => [
                'title' => 'Shrimp Boil',
                'summary' => 'Lowcountry boils paced for tables and backyard packs.',
                'body' => 'Seasoning and timing are logged so catering packs match the dining room.',
                'image' => 'https://images.unsplash.com/photo-1565557623262-b51c2513a641?auto=format&fit=crop&w=1600&q=80',
            ],
            'lowcountry-platters' => [
                'title' => 'Lowcountry Platters',
                'summary' => 'Shared trays of shrimp, fish, and sides.',
                'body' => 'Platters are portioned for real tables — not stadium leftovers.',
                'image' => 'https://images.unsplash.com/photo-1534604973900-c43ab4c2e0bf?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-dining' => [
                'title' => 'Private Dining',
                'summary' => 'Room blocks with allergen and timing sheets.',
                'body' => 'Private events get cover counts, course timing, and invoice clarity upfront.',
                'image' => 'https://images.unsplash.com/photo-1579631542720-3a88824aef17?auto=format&fit=crop&w=1600&q=80',
            ],
            'seafood-catering' => [
                'title' => 'Seafood Catering',
                'summary' => 'Off-site trays and oyster stations for Lowcountry events.',
                'body' => 'Catering tickets include ice plans, hold times, and guest estimates.',
                'image' => 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
