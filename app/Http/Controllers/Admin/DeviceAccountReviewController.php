<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DeviceDuplicateReview;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DeviceAccountReviewController extends Controller
{
    public function index(Request $request)
    {
        $status = in_array($request->query('status'), ['pending', 'resolved'], true)
            ? $request->query('status')
            : 'pending';

        $reviews = DeviceDuplicateReview::query()
            ->with(['existingUser', 'duplicateUser', 'reviewer'])
            ->when($status === 'pending', fn ($query) => $query->where('status', 'pending'))
            ->when($status === 'resolved', fn ($query) => $query->where('status', '!=', 'pending'))
            ->latest('detected_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.device-reviews', [
            'title' => __t('ডিভাইস ও ডুপ্লিকেট অ্যাকাউন্ট review'),
            'activeNav' => 'admin.device-reviews.index',
            'reviews' => $reviews,
            'status' => $status,
            'pendingCount' => DeviceDuplicateReview::where('status', 'pending')->count(),
        ]);
    }

    public function resolve(Request $request, DeviceDuplicateReview $review)
    {
        abort_unless($review->status === 'pending', 404);
        $data = $request->validate([
            'decision' => ['required', Rule::in(['false_positive', 'suspend_new_account'])],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        if ($data['decision'] === 'suspend_new_account' && $review->duplicateUser) {
            abort_unless(! $review->duplicateUser->hasRole('super-admin'), 403, __t('সুপার অ্যাডমিন অ্যাকাউন্ট এই review action থেকে স্থগিত করা যাবে না।'));
            $review->duplicateUser->forceFill(['status' => 'suspended'])->save();
        }

        $review->forceFill([
            'status' => $data['decision'] === 'false_positive' ? 'false_positive' : 'confirmed_duplicate',
            'decision' => $data['decision'],
            'decision_note' => trim((string) ($data['note'] ?? '')) ?: null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ])->save();

        AuditLog::record(
            'device_duplicate.'.$data['decision'],
            $request->user()->id,
            DeviceDuplicateReview::class,
            $review->id,
            ['duplicate_user_id' => $review->duplicate_user_id, 'existing_user_id' => $review->existing_user_id]
        );

        return back()->with('status', $data['decision'] === 'false_positive'
            ? __t('এটি ভুল শনাক্তকরণ হিসেবে চিহ্নিত হয়েছে।')
            : __t('নতুন account স্থগিত করে duplicate review বন্ধ করা হয়েছে।'));
    }
}
