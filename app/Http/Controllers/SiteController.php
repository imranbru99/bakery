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

        return back()->with('success', 'Thanks! Ovenlane will follow up within one business day.');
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
            'laminated-pastries' => [
                'title' => 'Laminated Pastries',
                'summary' => 'Croissants, kouign-amann, and morning Danish with bake slots.',
                'body' => 'Ovenlane assigns laminate batches to oven windows so case counts match reality.',
                'image' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=1600&q=80',
            ],
            'sourdough-loaves' => [
                'title' => 'Sourdough Loaves',
                'summary' => 'Country and seeded loaves for retail and cafe wholesale.',
                'body' => 'Loaves proof against scheduled bake times — not rush guesses.',
                'image' => 'https://images.unsplash.com/photo-1517433670267-08bbd4be890f?auto=format&fit=crop&w=1600&q=80',
            ],
            'celebration-cakes' => [
                'title' => 'Celebration Cakes',
                'summary' => 'Custom cakes with design approvals and deposit holds.',
                'body' => 'Cake jobs store flavor, servings, and pickup windows in ERP.',
                'image' => 'https://images.unsplash.com/photo-1486427944299-d1955d23e34d?auto=format&fit=crop&w=1600&q=80',
            ],
            'cookie-boxes' => [
                'title' => 'Cookie Boxes',
                'summary' => 'Assorted boxes for offices and gifts.',
                'body' => 'Boxes sell against bake pars so flavors do not vanish mid-order.',
                'image' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-trays' => [
                'title' => 'Wholesale Cafe Trays',
                'summary' => 'Morning pastry trays for partner cafes.',
                'body' => 'Wholesale manifests list counts, SKUs, and delivery slots.',
                'image' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=1600&q=80',
            ],
            'dessert-bars' => [
                'title' => 'Custom Dessert Bars',
                'summary' => 'Event dessert spreads with staffing notes.',
                'body' => 'Dessert bars include setup timelines and invoice schedules.',
                'image' => 'https://images.unsplash.com/photo-1464349095439-e68fc7a2d4a0?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
