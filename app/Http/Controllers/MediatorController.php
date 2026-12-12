<?php

namespace App\Http\Controllers;

use App\Models\Handover;
use App\Models\SafeHub;

class MediatorController extends Controller
{
    public function desk()
    {
        $user = auth()->user();

        $handovers = Handover::with(['listing', 'donor', 'recipient', 'hub'])
            ->where(fn ($q) => $q->where('mediator_id', $user->id)
                ->orWhereIn('safe_hub_id', SafeHub::where('assigned_mediator_id', $user->id)->pluck('id')))
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->orderBy('scheduled_at')
            ->paginate(12);

        return view('mediator.desk', [
            'title' => __t('মধ্যস্থতাকারী ডেস্ক — হীবা'),
            'heading' => __t('মধ্যস্থতাকারী ডেস্ক'),
            'subheading' => __t('হস্তান্তর নিয়ন্ত্রণ ও যাচাই'),
            'handovers' => $handovers,
            'hubs' => SafeHub::where('assigned_mediator_id', $user->id)->get(),
        ]);
    }
}
