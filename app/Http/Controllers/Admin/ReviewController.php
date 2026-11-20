<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Services\GooglePlacesReviewService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(): View
    {
        $reviews = Review::query()->orderBy('sort_order')->orderByDesc('created_at')->paginate(20);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'max:1000'],
            'district' => ['nullable', 'string', 'max:100'],
            'source' => ['required', 'in:google,store'],
            'is_verified' => ['nullable', 'boolean'],
        ]);

        $validated['is_verified'] = $request->boolean('is_verified', true);
        $validated['reviewed_at'] = now();

        Review::create($validated);

        return redirect()->route('admin.reviews.index')->with('status', 'Müşteri yorumu başarıyla eklendi.');
    }

    public function syncGoogle(GooglePlacesReviewService $service): RedirectResponse
    {
        $result = $service->sync();

        if (! $result['success']) {
            return back()->with('error', $result['message']);
        }

        return back()->with('status', $result['message']);
    }

    public function toggle(Review $review): RedirectResponse
    {
        $review->update(['is_active' => ! $review->is_active]);

        return back()->with('status', 'Yorum yayın durumu güncellendi.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('status', 'Yorum silindi.');
    }
}
