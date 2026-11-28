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

        return back()->with('success', 'Thanks! PropForge will follow up within one business day.');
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
            'diagnostics-tune-ups' => [
                'title' => 'Diagnostics & Tune-Ups',
                'summary' => 'Compression checks, spark, fuel delivery, and idle quality before the season starts.',
                'body' => 'PropForge techs baseline compression, plugs, filters, and throttle response so Tampa Bay captains know whether a rough idle is fuel, ignition, or timing — then leave a written punch list before any parts go on the bench.',
                'image' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1600&q=80',
            ],
            'lower-unit-rebuilds' => [
                'title' => 'Lower Unit Rebuilds',
                'summary' => 'Seal kits, gear oil analysis, and prop-shaft alignment that stop the drip.',
                'body' => 'We pull lower units, pressure-test housings, replace seals and bearings, and set gear mesh to factory specs. Clearwater trailering and salt exposure get extra attention on shift dogs and anode condition.',
                'image' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1600&q=80',
            ],
            'winterization-storage' => [
                'title' => 'Winterization & Storage Prep',
                'summary' => 'Fogging, fuel stabilizer, and drain-downs for Florida cold snaps and haul-outs.',
                'body' => 'Even in Florida, overnight fronts and long sit periods wreck carbs and raw-water passages. We fog cylinders, stabilize fuel, drain blocks where required, and tag batteries for storage.',
                'image' => 'https://images.unsplash.com/photo-1505118380757-91f5f5632de0?auto=format&fit=crop&w=1600&q=80',
            ],
            'impeller-cooling' => [
                'title' => 'Impeller & Cooling Service',
                'summary' => 'Water-pump kits, thermostat checks, and overheat alarm verification.',
                'body' => 'Overheat alarms on Tampa Bay weekends usually mean a chewed impeller or clogged intake. We replace pump kits, flush salt, verify thermostats, and road-test at idle and cruise RPM.',
                'image' => 'https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1600&q=80',
            ],
            'electrical-charging' => [
                'title' => 'Electrical & Charging Systems',
                'summary' => 'Stators, regulators, batteries, and kill-switch circuits that keep you starting.',
                'body' => 'We diagnose charging output under load, replace tired batteries, chase intermittent kill circuits, and leave voltage logs so you know the system is solid before a weekend run.',
                'image' => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?auto=format&fit=crop&w=1600&q=80',
            ],
            'dockside-pickup' => [
                'title' => 'Dockside Pickup & Delivery',
                'summary' => 'Trailer-to-shop logistics across Tampa Bay marinas and dry stacks.',
                'body' => 'Cannot pull the boat yourself? PropForge coordinates marina pickup, shop intake photos, and return delivery so repairs do not stall waiting on a trailer hitch.',
                'image' => 'https://images.unsplash.com/photo-1567899378494-47b22a754b4c?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
