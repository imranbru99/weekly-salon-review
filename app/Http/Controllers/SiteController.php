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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Weekly Salon Review',
                'category' => 'Salon and wellness',
                'blurb' => 'Service, Stylist, Retail added, Opened, Due, External reference',
                'body' => 'Northloft records Weekly Salon Review for Weekly Salon Review in Buenos Aires.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Weekly Salon Review',
                'category' => 'Salon and wellness',
                'blurb' => 'Account, Contact, Opened, Priority, Location, Approved',
                'body' => 'Northloft records Accounts · Weekly Salon Review for Weekly Salon Review in Buenos Aires.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Northloft',
                'category' => 'Salon and wellness',
                'blurb' => 'Payer, Due, Money state, Reference, Currency, Money note',
                'body' => 'Northloft records Money · Northloft for Weekly Salon Review in Buenos Aires.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Buenos Aires',
                'category' => 'Salon and wellness',
                'blurb' => 'Role title, Phone, Hired, Station, Review, Crew note',
                'body' => 'Northloft records Crew · Buenos Aires for Weekly Salon Review in Buenos Aires.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Weekly Salon Review',
                'category' => 'Salon and wellness',
                'blurb' => 'Item, Last cost, Next delivery, Supply note, Tax number, Currency',
                'body' => 'Northloft records Suppliers · Weekly Salon Review for Weekly Salon Review in Buenos Aires.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Northloft',
                'category' => 'Salon and wellness',
                'blurb' => 'Witness, Next step, Happened, Follow up, Closed, What happened',
                'body' => 'Northloft records Diary · Northloft for Weekly Salon Review in Buenos Aires.',
                'image' => '',
            ],
        ];
    }
}
