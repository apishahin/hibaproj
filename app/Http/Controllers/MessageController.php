<?php

namespace App\Http\Controllers;

use App\Models\Handover;
use App\Models\HandoverMessage;
use App\Models\HandoverRead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * v22 — “বার্তা” কেন্দ্র।
 * হস্তান্তরের চ্যাটগুলো এক জায়গায়: কার সাথে কথা হচ্ছে, শেষ কথা কী, কতটি অপঠিত।
 * ইনবক্স খোলা মাত্র সেই চ্যাটগুলো পড়া হিসেবে চিহ্নিত হয় না — চ্যাটে ঢুকলে হয়।
 */
class MessageController extends Controller
{
    /** আমার সব চ্যাট (ইনবক্স) */
    public function index(Request $request)
    {
        $user = $request->user();

        $handovers = Handover::query()
            ->with(['listing:id,title,slug', 'wish:id,title', 'donor:id,name,avatar_path', 'recipient:id,name,avatar_path', 'hub:id,name_bn'])
            ->with(['lastMessage'])
            ->withCount([
                'messages as unread_messages_count' => function ($q) use ($user) {
                    $q->where('sender_id', '!=', $user->id)
                        ->where('id', '>', DB::raw($this->lastReadSub($user->id)));
                },
            ])
            ->where(fn ($w) => $w->where('donor_id', $user->id)->orWhere('recipient_id', $user->id))
            ->orderByDesc(
                HandoverMessage::select('created_at')
                    ->whereColumn('handover_id', 'handovers.id')
                    ->latest()
                    ->limit(1)
            )
            ->orderByDesc('updated_at')
            ->paginate(20);

        return view('member.messages', [
            'title' => __t('বার্তা — হীবা'),
            'heading' => __t('বার্তা'),
            'subheading' => __t('হস্তান্তরের সব আলাপ এক জায়গায়'),
            'activeNav' => 'messages.index',
            'handovers' => $handovers,
        ]);
    }

    /** বেল/হেডারে দেখানোর জন্য সংখ্যা — খুব হালকা JSON */
    public function unread(Request $request)
    {
        return response()->json($this->counts($request->user()));
    }

    /**
     * খবরগুলোর সারসংক্ষেপ: অপঠিত বার্তা, কোন হস্তান্তরে কতটি,
     * আর বেলের অপঠিত নোটিফিকেশন (চ্যাটের নোটিফিকেশন বাদ দিয়ে, নাহলে দুইবার গোনা হয়)।
     */
    public static function counts($user): array
    {
        if (! $user) {
            return ['messages' => 0, 'by_handover' => [], 'notifications' => 0];
        }

        $key = 'hiba.msgcounts.'.$user->id;
        $cached = \Illuminate\Support\Facades\Cache::get($key);
        if (is_array($cached)) {
            return $cached;
        }

        $rows = DB::table('handover_messages as m')
            ->join('handovers as h', 'h.id', '=', 'm.handover_id')
            ->leftJoin('handover_reads as r', function ($j) use ($user) {
                $j->on('r.handover_id', '=', 'h.id')->where('r.user_id', '=', $user->id);
            })
            ->where('m.sender_id', '!=', $user->id)
            ->where(fn ($w) => $w->where('h.donor_id', $user->id)
                ->orWhere('h.recipient_id', $user->id)
                ->orWhere('h.mediator_id', $user->id))
            ->whereRaw('m.id > COALESCE(r.last_read_message_id, 0)')
            ->groupBy('h.id')
            ->selectRaw('h.id as handover_id, COUNT(*) as total, MAX(m.id) as last_id, MAX(m.created_at) as last_at')
            ->get();

        $notifications = $user->unreadNotifications()
            ->where(function ($q) {
                $q->whereNull('data->icon')
                    ->orWhere('data->icon', '!=', 'forum');
            })
            ->count();

        $payload = [
            'messages' => (int) $rows->sum('total'),
            'by_handover' => $rows->mapWithKeys(fn ($r) => [(string) $r->handover_id => (int) $r->total])->all(),
            'notifications' => $notifications,
        ];

        // ২০ সেকেন্ডের ক্যাশ — হেডার প্রতিটি পাতায় দেখা যায়, তাই দুই কোয়েরিই যথেষ্ট নয়
        \Illuminate\Support\Facades\Cache::put($key, $payload, 20);

        return $payload;
    }

    /** চ্যাট খোলা হয়েছে — এখানকার সব বার্তা পড়া ধরে নিই */
    public function markRead(Request $request, Handover $handover)
    {
        abort_unless($handover->forUser($request->user()), 403);

        $lastId = (int) $handover->messages()->max('id');

        \Illuminate\Support\Facades\Cache::forget('hiba.msgcounts.'.$request->user()->id);

        HandoverRead::updateOrCreate(
            ['handover_id' => $handover->id, 'user_id' => $request->user()->id],
            ['last_read_message_id' => $lastId, 'read_at' => now()],
        );

        return response()->json(['ok' => true, 'last_read_message_id' => $lastId] + self::counts($request->user()));
    }

    private function lastReadSub(int $userId): string
    {
        // সাব-কোয়েরি: এই সদস্য এই হস্তান্তরে কোথা পর্যন্ত পড়েছে
        return '(select coalesce(max(last_read_message_id), 0) from handover_reads where handover_reads.handover_id = handovers.id and handover_reads.user_id = '
            .(int) $userId.')';
    }
}
