<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Category;
use App\Models\Claim;
use App\Models\FoundItem;
use App\Models\LostReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'q' => 'nullable|string|max:100', 'category' => 'nullable|integer', 'location' => 'nullable|string|max:150',
            'date' => 'nullable|date_format:Y-m-d', 'status' => 'nullable|in:Hilang,Ditemukan,Dikembalikan',
            'sort' => 'nullable|in:baru,lama,az',
        ]);
        $categories = Category::orderBy('name')->get();
        $items = $this->reports($request);

        return view('home', compact('items', 'categories'));
    }

    private function reports(Request $request, ?int $owner = null, bool $dashboard = false)
    {
        // Normalisasi dua jenis laporan sehingga filter, urutan, dan paginasi konsisten.
        $queries = [];
        foreach ([LostReport::class, FoundItem::class] as $model) {
            $query = $model::query()->select(['id', 'category_id', 'item_name', 'status', 'photo', 'created_at', 'user_id',
                $model::DATE.' as event_date', $model::LOCATION.' as location'])
                ->selectRaw("'".$model::TYPE."' as kind");
            if ($owner) {
                $query->where('user_id', $owner);
            }
            if (! $dashboard) {
                if ($request->filled('q')) {
                    $term = '%'.$request->q.'%';
                    $query->where(fn ($q) => $q->where('item_name', 'like', $term)->orWhere('description', 'like', $term)
                        ->orWhere($model::LOCATION, 'like', $term)->orWhereHas('category', fn ($cat) => $cat->where('name', 'like', $term)));
                }
                if ($request->filled('category')) {
                    $query->where('category_id', $request->category);
                }
                if ($request->filled('location')) {
                    $query->where($model::LOCATION, 'like', '%'.$request->location.'%');
                }
                if ($request->filled('date')) {
                    $query->whereDate($model::DATE, $request->date);
                }
                if ($request->filled('status')) {
                    $query->where('status', $request->status);
                }
            }
            $queries[] = $query->toBase();
        }
        $list = DB::query()->fromSub($queries[0]->unionAll($queries[1]), 'reports')
            ->join('categories', 'categories.id', '=', 'reports.category_id')->select('reports.*', 'categories.name as category');
        if (! $dashboard && $request->sort === 'az') {
            $list->orderBy('item_name');
        }
        $dir = (! $dashboard && $request->sort === 'lama') ? 'asc' : 'desc';

        return $list->orderBy('created_at', $dir)->orderBy('kind')->orderBy('id', $dir)->paginate(12)->withQueryString();
    }

    public function dashboard(Request $request)
    {
        $admin = $request->user()->isAdmin();
        $id = $admin ? null : $request->user()->id;
        $scope = fn ($q) => $q->where('user_id', $id);
        $counts = [
            'Hilang' => LostReport::when($id, $scope)->count(),
            'Temuan' => FoundItem::when($id, $scope)->count(),
            'Klaim' => Claim::when($id, $scope)->count(),
            'Menunggu' => Claim::when($id, $scope)->where('status', 'Menunggu')->count(),
        ];
        $items = $this->reports($request, $id, true);

        return view('dashboard', compact('counts', 'items', 'admin'));
    }

    public function history(Request $request)
    {
        $activities = Activity::with('actor')->when(! $request->user()->isAdmin(), fn ($q) => $q->where('user_id', $request->user()->id))
            ->latest('id')->paginate(20);

        return view('history',compact('activities'));
    }
}
