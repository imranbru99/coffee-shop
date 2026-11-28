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

        return back()->with('success', 'Thanks! Copperfinch will follow up within one business day.');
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
            'espresso-bar' => [
                'title' => 'Espresso Bar',
                'summary' => 'Milk drinks and straight shots with dial-in notes each shift.',
                'body' => 'Copperfinch logs grind and recipe changes so morning and afternoon bars stay consistent.',
                'image' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1600&q=80',
            ],
            'pour-over-flights' => [
                'title' => 'Pour-Over Flights',
                'summary' => 'Single-origin pours with water recipes on the ticket.',
                'body' => 'Flights sell against roasted lot inventory — not empty canisters.',
                'image' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=1600&q=80',
            ],
            'pastry-pairings' => [
                'title' => 'Pastry Pairings',
                'summary' => 'Local pastry drops with morning par sheets.',
                'body' => 'Pastry pars expire daily so waste and sellouts stay visible.',
                'image' => 'https://images.unsplash.com/photo-1442512595331-e89e73839903?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-beans' => [
                'title' => 'Wholesale Beans',
                'summary' => 'Roasted bags for cafes and offices with delivery routes.',
                'body' => 'Wholesale jobs store roast dates, bag sizes, and invoice terms.',
                'image' => 'https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=1600&q=80',
            ],
            'cafe-catering' => [
                'title' => 'Cafe Catering Kits',
                'summary' => 'Airpots, cups, and pastry trays for meetings.',
                'body' => 'Catering kits include pickup windows and equipment return notes.',
                'image' => 'https://images.unsplash.com/photo-1498804103079-a6351b050096?auto=format&fit=crop&w=1600&q=80',
            ],
            'cupping-workshops' => [
                'title' => 'Cupping Workshops',
                'summary' => 'Small-group tastings with ticketed seats.',
                'body' => 'Workshops book against roast inventory and table capacity.',
                'image' => 'https://images.unsplash.com/photo-1459755486867-b5540a510b37?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
