<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Komentar;
use App\Support\PublicCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KomentarController extends Controller
{
    public function index(Request $request): View
    {
        $query = Komentar::with(['artikel', 'user'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $komentars = $query->paginate(15)->withQueryString();

        return view('admin.komentar.index', compact('komentars'));
    }

    public function approve(Komentar $komentar): RedirectResponse
    {
        $komentar->update(['status' => 'published']);

        return back()->with('success', 'Komentar disetujui.');
    }

    public function destroy(Komentar $komentar): RedirectResponse
    {
        $komentar->delete();

        return back()->with('success', 'Komentar berhasil dihapus.');
    }

    public function bulkAction(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'action' => 'required|in:approve,delete',
            'ids' => 'required|array',
            'ids.*' => 'exists:komentars,id',
        ]);

        $ids = $validated['ids'];
        $count = count($ids);

        if ($validated['action'] === 'approve') {
            Komentar::whereIn('id', $ids)->update(['status' => 'published']);
            PublicCache::bump();

            return back()->with('success', "{$count} komentar berhasil disetujui.");
        }

        if ($validated['action'] === 'delete') {
            Komentar::whereIn('id', $ids)->delete();
            PublicCache::bump();

            return back()->with('success', "{$count} komentar berhasil dihapus.");
        }

        return back();
    }
}
