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
                'title' => 'Retail Inventory Manager',
                'category' => 'Retail',
                'blurb' => 'SKU, Bin, On hand, Reorder at, Unit cost, Expiry',
                'body' => 'Northlane records Retail Inventory Manager for Retail Inventory Manager in Dhaka.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Retail Inventory Manager',
                'category' => 'Retail',
                'blurb' => 'Shopper, Loyalty code, Visits, Spend, Account, Location',
                'body' => 'Northlane records Accounts · Retail Inventory Manager for Retail Inventory Manager in Dhaka.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Northlane',
                'category' => 'Retail',
                'blurb' => 'Money record, Payer, Issued, Reference, Currency, Money note',
                'body' => 'Northlane records Money · Northlane for Retail Inventory Manager in Dhaka.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Dhaka',
                'category' => 'Retail',
                'blurb' => 'Person, Role title, Hourly rate, Hours this week, Active, Language',
                'body' => 'Northlane records Crew · Dhaka for Retail Inventory Manager in Dhaka.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Retail Inventory Manager',
                'category' => 'Retail',
                'blurb' => 'Supplier, Item, Last cost, Lead days, Supplier contact, Contract until',
                'body' => 'Northlane records Suppliers · Retail Inventory Manager for Retail Inventory Manager in Dhaka.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Northlane',
                'category' => 'Retail',
                'blurb' => 'Entry, Happened, Location, File reference, Cost impact, Visible to the team',
                'body' => 'Northlane records Diary · Northlane for Retail Inventory Manager in Dhaka.',
                'image' => '',
            ],
        ];
    }
}
