<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Doctor;
use App\Models\Polyclinic;
use App\Models\Queue;
use App\Models\Schedule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $todayIsoDay = now()->dayOfWeekIso; // 1 = Senin, 7 = Minggu

        $polyclinics = Polyclinic::withCount('doctors')->orderBy('name')->get();
        $todaySchedules = Schedule::with(['doctor.user', 'doctor.polyclinic'])
            ->where('day', $todayIsoDay)
            ->orderBy('start_time')
            ->get();

        $stats = [
            'polyclinics' => $polyclinics->count(),
            'doctors' => Doctor::count(),
            'today_queues' => Queue::whereDate('visit_date', today())->count(),
        ];

        return view('public.home', compact('polyclinics', 'todaySchedules', 'stats'));
    }

    public function edukasi(Request $request): View
    {
        $categories = ArticleCategory::orderBy('name')->get();

        $articles = Article::with(['category', 'author'])
            ->published()
            ->when($request->filled('kategori'), function ($query) use ($request) {
                $query->whereHas('category', fn ($q) => $q->where('slug', $request->string('kategori')));
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = trim((string) $request->string('q'));
                $query->where(function ($q) use ($keyword) {
                    $q->where('title', 'like', "%{$keyword}%")
                        ->orWhere('body', 'like', "%{$keyword}%");
                });
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('public.edukasi', compact('categories', 'articles'));
    }

    public function edukasiDetail(string $slug): View
    {
        $article = Article::with(['category', 'author'])
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Article::published()
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('public.edukasi', compact('article', 'related'));
    }

    public function ruangTunggu(): View
    {
        $queuesByPoli = $this->getWaitingRoomData();

        return view('public.ruang-tunggu', compact('queuesByPoli'));
    }

    public function ruangTungguStatus(): JsonResponse
    {
        return response()->json([
            'updated_at' => now()->format('H:i:s'),
            'data' => $this->getWaitingRoomData(),
        ]);
    }

    protected function getWaitingRoomData(): array
    {
        $polyclinics = Polyclinic::orderBy('name')->get();

        $todayQueues = Queue::with(['schedule.doctor.polyclinic', 'schedule.doctor.user'])
            ->whereDate('visit_date', today())
            ->whereIn('status', ['dipanggil', 'menunggu'])
            ->whereNotNull('number')
            ->orderBy('number')
            ->get();

        return $polyclinics->map(function (Polyclinic $poli) use ($todayQueues) {
            $poliQueues = $todayQueues->filter(
                fn (Queue $q) => $q->schedule?->doctor?->polyclinic_id === $poli->id
            );

            $current = $poliQueues->firstWhere('status', 'dipanggil');
            $next = $poliQueues->where('status', 'menunggu')->take(3)->values();

            return [
                'polyclinic' => $poli->name,
                'code' => $poli->code,
                'current_number' => $current ? sprintf('%s-%03d', $poli->code, $current->number) : '-',
                'doctor' => $current?->schedule?->doctor?->user?->name ?? '-',
                'waiting_count' => $poliQueues->where('status', 'menunggu')->count(),
                'next_numbers' => $next->map(fn (Queue $q) => sprintf('%s-%03d', $poli->code, $q->number))->all(),
            ];
        })->all();
    }
}
