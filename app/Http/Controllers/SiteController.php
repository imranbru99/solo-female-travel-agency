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

        return back()->with('success', 'Thanks! Solevia will follow up within one business day.');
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
            'solo-travel-brief' => [
                'title' => 'Solo Travel Brief',
                'summary' => 'Dates, pace, and safety priorities.',
                'body' => 'Solevia stores arrival windows, budget bands, and the first lodging hold on one board.',
                'image' => 'https://images.unsplash.com/photo-1473341302522-7419d805ecad?auto=format&fit=crop&w=1600&q=80',
            ],
            'women-welcoming-lodging-desk' => [
                'title' => 'Women-Welcoming Lodging Desk',
                'summary' => 'Vetted hotels and neighborhoods.',
                'body' => 'Lodging jobs publish safety notes and cancellation windows.',
                'image' => 'https://images.unsplash.com/photo-1486406146922-c52d6a029eba?auto=format&fit=crop&w=1600&q=80',
            ],
            'safety-aware-itinerary' => [
                'title' => 'Safety-Aware Itinerary',
                'summary' => 'Day plans with transit and lighting notes.',
                'body' => 'Itinerary jobs attach neighborhood guidance and rest blocks.',
                'image' => 'https://images.unsplash.com/photo-1600210492490-eebdd14d4e15?auto=format&fit=crop&w=1600&q=80',
            ],
            'small-group-meetup-add-on' => [
                'title' => 'Small-Group Meetup Add-On',
                'summary' => 'Optional hosted dinners and walks.',
                'body' => 'Meetup jobs store host contacts and RSVP windows.',
                'image' => 'https://images.unsplash.com/photo-1610890716171-6b1bb98ffd09?auto=format&fit=crop&w=1600&q=80',
            ],
            'destination-workshop' => [
                'title' => 'Destination Workshop',
                'summary' => 'Pre-trip briefings with packing lists.',
                'body' => 'Workshop jobs publish checklists and Q&A notes.',
                'image' => 'https://images.unsplash.com/photo-1606167668584-78701c57f13d?auto=format&fit=crop&w=1600&q=80',
            ],
            'trip-week-support' => [
                'title' => 'Trip-Week Support',
                'summary' => 'Day-of changes with status boards.',
                'body' => 'Support jobs flag urgency and the next supplier callback.',
                'image' => 'https://images.unsplash.com/photo-1513467535987-fd81bc7c7f8d?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
