<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AbuseReport;
use App\Models\AuditLog;
use App\Models\Campaign;
use App\Models\Category;
use App\Models\District;
use App\Models\Division;
use App\Models\Donation;
use App\Models\Handover;
use App\Models\Listing;
use App\Models\LocationFieldSetting;
use App\Models\Partner;
use App\Models\SafeHub;
use App\Models\Story;
use App\Models\User;
use App\Models\VolunteerApplication;
use App\Notifications\HibaNotice;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'title' => __t('প্রশাসনিক ওভারভিউ — হীবা'),
            'activeNav' => 'admin.dashboard',
            'metrics' => [
                'members' => User::count(),
                'listingsPending' => Listing::where('status', 'pending')->count(),
                'listingsLive' => Listing::where('status', 'approved')->count(),
                'handovers' => Handover::where('status', 'completed')->count(),
                'raised' => Donation::where('status', 'completed')->sum('amount'),
                'reports' => AbuseReport::where('status', 'open')->count(),
            ],
            'queue' => Listing::where('status', 'pending')->with(['donor', 'category'])->latest()->take(5)->get(),
            'recentAudit' => AuditLog::latest('id')->take(6)->get(),
            'weekly' => collect(range(6, 0))->map(fn ($d) => [
                'day' => now()->subDays($d)->isoFormat('dddd'),
                'count' => Handover::whereDate('completed_at', now()->subDays($d))->count(),
            ]),
        ]);
    }

    public function analytics(Request $request)
    {
        $periods = [
            'today' => __t('আজ'),
            'yesterday' => __t('গতকাল'),
            '7d' => __t('গত ৭ দিন'),
            '30d' => __t('গত ৩০ দিন'),
            'this_month' => __t('এই মাস'),
            'custom' => __t('কাস্টম তারিখ'),
        ];
        $period = (string) $request->query('period', '30d');
        if (! array_key_exists($period, $periods)) {
            $period = '30d';
        }

        $today = \Illuminate\Support\Carbon::today();
        if ($period === 'custom') {
            $filters = $request->validate([
                'from' => ['required', 'date_format:Y-m-d'],
                'to' => ['required', 'date_format:Y-m-d', 'after_or_equal:from', 'before_or_equal:today'],
            ]);
            $fromDate = \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $filters['from'])->startOfDay();
            $toDate = \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $filters['to'])->startOfDay();
            if ($fromDate->diffInDays($toDate) > 365) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'to' => __t('কাস্টম রিপোর্ট সর্বোচ্চ এক বছরের জন্য বেছে নিন।'),
                ]);
            }
        } else {
            [$fromDate, $toDate] = match ($period) {
                'today' => [$today, $today],
                'yesterday' => [$today->copy()->subDay(), $today->copy()->subDay()],
                '7d' => [$today->copy()->subDays(6), $today],
                'this_month' => [$today->copy()->startOfMonth(), $today],
                default => [$today->copy()->subDays(29), $today],
            };
        }
        $from = $fromDate->copy()->startOfDay();
        $to = $toDate->copy()->endOfDay();
        $fromInput = $fromDate->toDateString();
        $toInput = $toDate->toDateString();
        $rangeLabel = $fromDate->isoFormat('D MMM YYYY').' — '.$toDate->isoFormat('D MMM YYYY');

        $countByDay = static function ($query, string $column) use ($from, $to) {
            return $query->whereBetween($column, [$from, $to])
                ->selectRaw('DATE('.$column.') AS period_day, COUNT(*) AS total')
                ->groupByRaw('DATE('.$column.')')
                ->pluck('total', 'period_day');
        };
        $usersByDay = $countByDay(User::query(), 'created_at');
        $listingsByDay = $countByDay(Listing::where('status', 'approved'), 'approved_at');
        $handoversByDay = $countByDay(Handover::query(), 'created_at');
        $completedByDay = $countByDay(Handover::where('status', 'completed'), 'completed_at');
        $completedDonations = Donation::where('status', 'completed')->whereBetween('created_at', [$from, $to]);
        $donationsByDay = $countByDay(Donation::where('status', 'completed'), 'created_at');
        $donationAmountByDay = (clone $completedDonations)
            ->selectRaw('DATE(created_at) AS period_day, SUM(amount) AS total')
            ->groupByRaw('DATE(created_at)')
            ->pluck('total', 'period_day');

        $daily = collect();
        for ($day = $fromDate->copy(); $day->lte($toDate); $day->addDay()) {
            $key = $day->toDateString();
            $daily->push([
                'date' => $key,
                'members' => (int) $usersByDay->get($key, 0),
                'listings' => (int) $listingsByDay->get($key, 0),
                'handovers' => (int) $handoversByDay->get($key, 0),
                'completed' => (int) $completedByDay->get($key, 0),
                'donations' => (int) $donationsByDay->get($key, 0),
                'donation_amount' => (float) $donationAmountByDay->get($key, 0),
            ]);
        }

        $savedCount = \App\Models\SavedListing::whereBetween('created_at', [$from, $to])->count();
        $handoverCount = Handover::whereBetween('created_at', [$from, $to])->count();
        $completedCount = Handover::where('status', 'completed')->whereBetween('completed_at', [$from, $to])->count();
        $donationAmount = (float) (clone $completedDonations)->sum('amount');
        $visitQuery = DB::table('site_visits')->whereBetween('visited_on', [$fromDate->toDateString(), $toDate->toDateString()]);
        $siteVisits = (clone $visitQuery)->count();
        $siteVisitors = (clone $visitQuery)->distinct()->count('visitor_hash');
        $visitsByDay = (clone $visitQuery)->selectRaw('visited_on AS period_day, COUNT(*) AS total')->groupBy('visited_on')->pluck('total', 'period_day');
        $visitorsByDay = (clone $visitQuery)->selectRaw('visited_on AS period_day, COUNT(DISTINCT visitor_hash) AS total')->groupBy('visited_on')->pluck('total', 'period_day');
        $daily = $daily->map(function ($row) use ($visitsByDay, $visitorsByDay) {
            $row['visits'] = (int) $visitsByDay->get($row['date'], 0);
            $row['visitors'] = (int) $visitorsByDay->get($row['date'], 0);
            return $row;
        });

        return view('admin.analytics', [
            'title' => __t('প্ল্যাটফর্ম অ্যানালিটিক্স — হীবা'),
            'activeNav' => 'admin.analytics',
            'period' => $period,
            'periods' => $periods,
            'fromInput' => $fromInput,
            'toInput' => $toInput,
            'rangeLabel' => $rangeLabel,
            'daily' => $daily,
            'metrics' => [
                'members' => User::whereBetween('created_at', [$from, $to])->count(),
                'listings' => Listing::where('status', 'approved')->whereBetween('approved_at', [$from, $to])->count(),
                'handovers' => $handoverCount,
                'completed' => $completedCount,
                'donations' => (clone $completedDonations)->count(),
                'donation_amount' => $donationAmount,
                'views_all_time' => Listing::sum('views_count'),
                'site_visits' => $siteVisits,
                'site_visitors' => $siteVisitors,
            ],
            'topCategories' => Category::withCount(['listings' => fn ($q) => $q->where('status', 'approved')->whereBetween('approved_at', [$from, $to])])
                ->orderByDesc('listings_count')->take(6)->get(),
            'byDistrict' => District::withCount(['hubs' => fn ($q) => $q->whereBetween('created_at', [$from, $to])])
                ->orderByDesc('hubs_count')->take(8)->get(),
            'funnel' => [
                __t('সংরক্ষিত উপহার') => $savedCount,
                __t('হস্তান্তর শুরু') => $handoverCount,
                __t('সম্পন্ন হস্তান্তর') => $completedCount,
            ],
            'gateways' => (clone $completedDonations)->selectRaw('gateway, COUNT(*) as total')->groupBy('gateway')->orderByDesc('total')->pluck('total', 'gateway'),
        ]);
    }

    public function moderation(Request $request)
    {
        $tab = in_array($request->query('tab'), ['open', 'investigating', 'resolved', 'dismissed', 'all'], true)
            ? $request->query('tab') : 'open';
        $search = trim((string) $request->query('q', ''));
        $reports = AbuseReport::with(['reporter', 'reportable', 'resolver'])
            ->when($tab !== 'all', fn ($q) => $q->where('status', $tab))
            ->when($search !== '', fn ($q) => $q->where(function ($where) use ($search) {
                $where->where('description', 'like', '%'.$search.'%')
                    ->orWhereHas('reporter', fn ($reporter) => $reporter->where('name', 'like', '%'.$search.'%'));
            }))
            ->latest()->paginate(12)->withQueryString();

        return view('admin.moderation', [
            'title' => __t('রিপোর্ট ও নিরাপত্তা — হীবা'),
            'activeNav' => 'admin.moderation', 'tab' => $tab, 'search' => $search, 'reports' => $reports,
            'counts' => collect(['open', 'investigating', 'resolved', 'dismissed'])->mapWithKeys(fn ($status) => [$status => AbuseReport::where('status', $status)->count()]),
        ]);
    }

    public function updateReport(Request $request, AbuseReport $report)
    {
        $data = $request->validate([
            'status' => ['required', 'in:investigating,resolved,dismissed,open'],
            'resolution_note' => ['nullable', 'string', 'max:1500'],
        ]);
        $resolved = in_array($data['status'], ['resolved', 'dismissed'], true);
        $report->update([
            'status' => $data['status'],
            'resolution_note' => $data['resolution_note'] ?? null,
            'resolved_by' => $resolved ? $request->user()->id : null,
            'resolved_at' => $resolved ? now() : null,
        ]);
        AuditLog::record('report.'.$data['status'], $request->user()->id, AbuseReport::class, $report->id, ['note' => $data['resolution_note'] ?? null]);
        return back()->with('status', __t('রিপোর্টের অবস্থা সংরক্ষণ করা হয়েছে।'));
    }

    public function approveListing(Request $request, Listing $listing)
    {
        $listing->update([
            'status' => 'approved',
            'approved_at' => now(),
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);
        AuditLog::record('listing.approved', $request->user()->id, Listing::class, $listing->id);
        \App\Services\Notify\Notifier::send(
            $listing->donor,
            new HibaNotice(__t('আপনার উপহার অনুমোদিত হয়েছে'), $listing->title.__t(' এখন প্রকাশ্যে দেখা যাচ্ছে।'), 'verified', route('listings.show', $listing), \App\Services\Notify\Notifier::TYPE_LISTING),
            \App\Services\Notify\Notifier::TYPE_LISTING,
        );

        return back()->with('status', __t('তালিকা অনুমোদিত হয়েছে: ').$listing->title);
    }

    public function rejectListing(Request $request, Listing $listing)
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:300']]);
        $listing->update([
            'status' => 'rejected',
            'rejection_reason' => $data['reason'],
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);
        AuditLog::record('listing.rejected', $request->user()->id, Listing::class, $listing->id, $data);
        \App\Services\Notify\Notifier::send(
            $listing->donor,
            new HibaNotice(__t('তালিকা প্রত্যাখ্যাত হয়েছে'), $listing->title.__t(' — কারণ: ').$data['reason'], 'block', route('listings.edit', $listing), \App\Services\Notify\Notifier::TYPE_LISTING),
            \App\Services\Notify\Notifier::TYPE_LISTING,
        );

        return back()->with('status', __t('তালিকা প্রত্যাখ্যাত হয়েছে।'));
    }

    public function users(Request $request)
    {
        $query = User::with('district')->withCount('listings');

        if ($q = $request->query('q')) {
            $query->where(fn ($w) => $w->where('name', 'like', "%$q%")->orWhere('phone', 'like', "%$q%")->orWhere('email', 'like', "%$q%"));
        }
        if ($role = $request->query('role')) {
            $query->role($role);
        }

        return view('admin.users', [
            'title' => __t('সদস্য ও ভূমিকা — হীবা'),
            'activeNav' => 'admin.users',
            'users' => $query->latest()->paginate(15)->withQueryString(),
            'roles' => \Spatie\Permission\Models\Role::orderBy('name')->pluck('name'),
            'roleCounts' => [
                'member' => User::role('member')->count(),
                'mediator' => User::role('mediator')->count(),
                'moderator' => User::role('moderator')->count(),
                'super-admin' => User::role('super-admin')->count(),
            ],
            'filters' => $request->only('q', 'role'),
        ]);
    }

    public function suspendUser(Request $request, User $user)
    {
        abort_if($user->id === $request->user()->id, 403);
        abort_if($user->account_deleted_at, 409, __t('মুছে ফেলা অ্যাকাউন্ট পুনরায় সক্রিয় করা যাবে না।'));
        $data = $request->validate(['reason' => ['required', 'string', 'max:200']]);

        $user->update(['status' => $user->status === 'active' ? 'suspended' : 'active', 'suspend_reason' => $data['reason']]);
        AuditLog::record('user.status_changed', $request->user()->id, User::class, $user->id, ['status' => $user->status]);

        return back()->with('status', __t('সদস্যের অবস্থা হালনাগাদ হয়েছে।'));
    }

    /** Admin account removal preserves operational history but anonymizes the account. */
    public function destroyUser(Request $request, User $user)
    {
        abort_if($user->id === $request->user()->id, 403, __t('নিজের অ্যাকাউন্ট এই পাতা থেকে মুছতে পারবেন না।'));
        abort_if($user->account_deleted_at, 404);

        $request->validate(['confirm' => ['accepted']]);

        if ($user->hasRole('super-admin') && User::role('super-admin')->whereNull('account_deleted_at')->count() <= 1) {
            return back()->withErrors(['user' => __t('শেষ সুপার অ্যাডমিন অ্যাকাউন্ট মুছলে প্রশাসনিক প্রবেশাধিকার হারিয়ে যাবে।')]);
        }

        $activeHandovers = Handover::where(function ($query) use ($user) {
            $query->where('donor_id', $user->id)
                ->orWhere('recipient_id', $user->id)
                ->orWhere('mediator_id', $user->id);
        })->whereIn('status', ['pending_acceptance', 'scheduled', 'at_hub', 'in_progress'])->count();

        if ($activeHandovers > 0) {
            return back()->withErrors([
                'user' => __t('এই সদস্যের ').\App\Support\Locale::number($activeHandovers).__t('টি হস্তান্তর চলমান। আগে সেগুলো শেষ বা বাতিল করুন, তারপর অ্যাকাউন্ট মুছুন।'),
            ]);
        }

        $oldEmail = $user->email;
        $oldAvatar = $user->avatar_path;
        $targetId = $user->id;
        $actorId = $request->user()->id;

        DB::transaction(function () use ($user, $oldEmail, $targetId, $actorId) {
            // Public gifts are withdrawn, while completed handover history stays intact.
            $user->listings()->whereNotIn('status', ['handed_over'])->update(['status' => 'withdrawn']);
            $user->tokens()->delete();
            $user->notifications()->delete();
            $user->savedListings()->detach();
            DB::table('sessions')->where('user_id', $targetId)->delete();
            if ($oldEmail) {
                DB::table('password_reset_tokens')->where('email', $oldEmail)->delete();
            }
            DB::table('safe_hubs')->where('assigned_mediator_id', $targetId)->update(['assigned_mediator_id' => null]);

            $user->forceFill([
                'name' => __t('মুছে ফেলা অ্যাকাউন্ট'),
                'email' => null,
                'phone' => null,
                'password' => Hash::make(\Illuminate\Support\Str::random(64)),
                'password_set' => false,
                'remember_token' => null,
                'avatar_path' => null,
                'bio' => null,
                'lat' => null,
                'lng' => null,
                'division_id' => null,
                'district_id' => null,
                'upazila_id' => null,
                'union_id' => null,
                'preferred_intent' => 'both',
                'onboarding_data' => null,
                'onboarding_completed' => false,
                'show_phone' => false,
                'is_verified' => false,
                'trust_tier' => 'new',
                'status' => 'suspended',
                'suspend_reason' => __t('অ্যাডমিন অ্যাকাউন্ট মুছে ফেলেছেন'),
                'account_deleted_at' => now(),
            ])->save();
            $user->syncRoles([]);

            AuditLog::record('user.deleted', $actorId, User::class, $targetId, ['anonymized' => true, 'history_preserved' => true]);
        });

        if ($oldAvatar) {
            Storage::disk('public')->delete($oldAvatar);
        }

        return redirect()->route('admin.users')->with('status', __t('সদস্যের অ্যাকাউন্ট মুছে ব্যক্তিগত তথ্য গোপন করা হয়েছে; সম্পন্ন হস্তান্তরের ইতিহাস অক্ষত আছে।'));
    }

    public function volunteers()
    {
        return view('admin.volunteers', [
            'title' => __t('স্বেচ্ছাসেবক ও অ্যাসাইনমেন্ট — হীবা'),
            'activeNav' => 'admin.volunteers',
            'mediators' => User::role('mediator')->withCount('mediatedHandovers')->get(),
            'hubs' => SafeHub::with('mediator')->get(),
        ]);
    }

    public function applications()
    {
        return view('admin.volunteer-applications', [
            'title' => __t('স্বেচ্ছাসেবী আবেদন — হীবা'),
            'activeNav' => 'admin.volunteer-applications',
            'applications' => VolunteerApplication::with(['user', 'district'])->latest()->paginate(15),
        ]);
    }

    public function approveApplication(Request $request, VolunteerApplication $application)
    {
        $application->approve($request->user());

        return back()->with('status', __t('আবেদন অনুমোদিত: ').$application->full_name);
    }

    public function rejectApplication(Request $request, VolunteerApplication $application)
    {
        $data = $request->validate(['review_note' => ['nullable', 'string', 'max:300']]);
        $application->reject($request->user(), $data['review_note'] ?? null);

        return back()->with('status', __t('আবেদন প্রত্যাখ্যাত হয়েছে।'));
    }

    public function donations()
    {
        return view('admin.donations', [
            'title' => __t('অনুদান ব্যবস্থাপনা — হীবা'),
            'activeNav' => 'admin.donations',
            'donations' => Donation::with(['user', 'campaign'])->withSum('refunds as refunded_sum', 'amount')->latest()->paginate(15),
            'totals' => [
                'completed' => Donation::where('status', 'completed')->sum('amount'),
                'pending' => Donation::where('status', 'pending')->sum('amount'),
                'count' => Donation::where('status', 'completed')->count(),
                // v23
                'refunded' => (float) \App\Models\DonationRefund::where('status', 'completed')->sum('amount'),
                'refund_pending' => \App\Models\DonationRefund::where('status', 'pending')->count(),
            ],
            'pendingRefunds' => \App\Models\DonationRefund::with(['donation.user', 'initiator'])
                ->where('status', 'pending')->latest()->get(),
            'refundHistory' => \App\Models\DonationRefund::with(['donation', 'approver'])
                ->whereIn('status', ['completed', 'failed'])->latest()->limit(10)->get(),
            'refundSettings' => [
                'enabled' => \App\Services\Payment\RefundService::enabled(),
                'approval' => \App\Services\Payment\RefundService::needsApproval(),
                'window' => (int) \App\Support\Settings::get('payment.refund_window_days', 30),
            ],
        ]);
    }

    /* ---------- v23: অনুদান ফেরত ---------- */

    /** অ্যাডমিন নিজে রিফান্ড শুরু করেন (সদস্যের আবেদন ছাড়াও) */
    public function storeRefund(Request $request, Donation $donation, \App\Services\Payment\RefundService $refunds)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'method' => ['required', 'in:gateway,manual'],
            'reason' => ['required', 'string', 'min:3', 'max:300'],
        ], [], ['amount' => __t('পরিমাণ'), 'reason' => __t('কারণ')]);

        try {
            $refund = $refunds->request($donation, (float) $data['amount'], $data['reason'], $data['method'], $request->user());

            // অ্যাডমিন নিজেই শুরু করেছেন — তিনিই অনুমোদনকারী, তাই সাথে সাথে প্রসেস
            if ($refund->status === 'pending') {
                $refund = $refunds->approve($refund, $request->user());
            }
        } catch (\App\Services\Payment\RefundException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('status', $refund->status === 'completed'
            ? __t('ফেরত দেওয়া হয়েছে — ৳ ').\App\Support\Locale::number(number_format((float) $refund->amount)).'.'
            : __t('রিফান্ড অনুরোধ তৈরি হয়েছে — অনুমোদন করুন।'));
    }

    /** অপেক্ষমাণ রিফান্ড অনুমোদন → গেটওয়ে/ম্যানুয়াল প্রসেস */
    public function approveRefund(Request $request, \App\Models\DonationRefund $refund, \App\Services\Payment\RefundService $refunds)
    {
        $data = $request->validate([
            'reference_no' => ['nullable', 'string', 'max:60'],
        ]);

        try {
            $done = $refunds->approve($refund, $request->user(), $data['reference_no'] ?? null);
        } catch (\App\Services\Payment\RefundException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('status', __t('রিফান্ড সম্পন্ন — ৳ ').\App\Support\Locale::number(number_format((float) $done->amount)).'.');
    }

    public function rejectRefund(Request $request, \App\Models\DonationRefund $refund, \App\Services\Payment\RefundService $refunds)
    {
        try {
            $refunds->reject($refund, $request->user(), (string) $request->input('reason', ''));
        } catch (\App\Services\Payment\RefundException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('status', __t('রিফান্ডের আবেদন বাতিল করা হয়েছে।'));
    }

    public function verifyDonation(Request $request, Donation $donation, \App\Services\Payment\PaymentService $payments)
    {
        // একই লেনদেন দুইবার যাচাই করলে ক্যাম্পেইনের হিসাব দুইবার বাড়বে না
        abort_if($donation->status === 'completed', 409, __t('এই অনুদান আগেই যাচাই করা হয়েছে।'));

        $payments->markCompleted($donation, \App\Services\Payment\PaymentResult::ok(
            $donation->gateway_trx_id ?? 'MANUAL-'.strtoupper($donation->reference)
        ));

        AuditLog::record('donation.verified', $request->user()->id, Donation::class, $donation->id);

        return back()->with('status', __t('অনুদান যাচাই সম্পন্ন হয়েছে।'));
    }

    public function partners()
    {
        return view('admin.partners', [
            'title' => __t('সহযোগী সংস্থা — হীবা'),
            'activeNav' => 'admin.partners',
            'partners' => Partner::latest()->paginate(12),
        ]);
    }

    public function cms()
    {
        return view('admin.cms', [
            'title' => __t('ডাইনামিক কনটেন্ট — হীবা'),
            'activeNav' => 'admin.cms',
            'pages' => \App\Models\PlatformSetting::where('group', 'cms')->get(),
            'stories' => Story::latest()->paginate(8),
        ]);
    }

    public function categories()
    {
        return view('admin.categories', [
            'title' => __t('ক্যাটাগরি ও ফুটার — হীবা'),
            'activeNav' => 'admin.categories',
            'categories' => Category::when(request('q'), fn ($q) => $q->where(fn ($matches) => $matches->where('name_bn', 'like', '%'.trim(request('q')).'%')->orWhere('name_en', 'like', '%'.trim(request('q')).'%')))->orderBy('sort_order')->withCount(['listings', 'wishes', 'stories'])->get(),
            'search' => trim((string) request('q', '')),
            'footer' => \App\Models\PlatformSetting::where('group', 'footer')->get(),
        ]);
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name_bn' => ['required', 'string', 'max:60'],
            'name_en' => ['required', 'string', 'max:60'],
            'slug' => ['required', 'string', 'max:60', 'unique:categories,slug'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'icon' => ['nullable', 'string', 'max:60'],
        ]);

        Category::create($data + ['sort_order' => $data['sort_order'] ?? 0, 'is_active' => true]);
        AuditLog::record('category.created', $request->user()->id);

        return back()->with('status', __t('নতুন ক্যাটাগরি যোগ হয়েছে।'));
    }

    public function updateCategory(Request $request, Category $category)
    {
        $data = $request->validate([
            'name_bn' => ['required', 'string', 'max:60'],
            'name_en' => ['required', 'string', 'max:60'],
            'slug' => ['required', 'string', 'max:60', Rule::unique('categories', 'slug')->ignore($category->id)],
            'icon' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);
        $category->update($data);
        AuditLog::record('category.updated', $request->user()->id, Category::class, $category->id);
        return back()->with('status', __t('ক্যাটাগরি হালনাগাদ হয়েছে।'));
    }

    public function toggleCategory(Request $request, Category $category)
    {
        $category->update(['is_active' => ! $category->is_active]);
        AuditLog::record($category->is_active ? 'category.activated' : 'category.deactivated', $request->user()->id, Category::class, $category->id);
        return back()->with('status', $category->is_active ? __t('ক্যাটাগরি চালু হয়েছে।') : __t('ক্যাটাগরি বন্ধ হয়েছে।'));
    }

    public function destroyCategory(Request $request, Category $category)
    {
        if ($category->listings()->exists() || $category->wishes()->exists() || $category->stories()->exists()) {
            return back()->withErrors(['category' => __t('এই ক্যাটাগরির সাথে উপহার, চাওয়া বা গল্প যুক্ত আছে। আগে ক্যাটাগরিটি নিষ্ক্রিয় করুন; তথ্য অক্ষত থাকবে।')]);
        }
        AuditLog::record('category.deleted', $request->user()->id, Category::class, $category->id);
        $category->delete();
        return back()->with('status', __t('ক্যাটাগরি মুছে ফেলা হয়েছে।'));
    }

    public function locations()
    {
        return view('admin.locations', [
            'title' => __t('লোকেশন হায়ারার্কি — হীবা'),
            'activeNav' => 'admin.locations',
            'divisions' => Division::withCount('districts')->orderBy('name_bn')->get(),
            'settings' => LocationFieldSetting::all()->keyBy('level'),
            'counts' => [
                'divisions' => Division::count(),
                'districts' => District::count(),
                'upazilas' => \App\Models\Upazila::count(),
                'unions' => \App\Models\Union::count(),
            ],
        ]);
    }

    public function locationSettings(Request $request)
    {
        foreach (['division', 'district', 'upazila', 'union'] as $level) {
            LocationFieldSetting::updateOrCreate(
                ['level' => $level],
                [
                    'is_mandatory' => $request->boolean('mandatory_'.$level),
                    'is_visible' => $request->boolean('visible_'.$level),
                ]
            );
        }

        return back()->with('status', __t('লোকেশন ফিল্ড সেটিংস সংরক্ষিত হয়েছে।'));
    }

    public function auditLogs()
    {
        return view('admin.audit-logs', [
            'title' => __t('অডিট লগ ও সিকিউরিটি লেজার — হীবা'),
            'activeNav' => 'admin.audit-logs',
            'logs' => AuditLog::with('actor')->latest('id')->paginate(20),
        ]);
    }

    public function pagesAds()
    {
        return view('admin.pages-ads', [
            'title' => __t('পেজ ও বিজ্ঞাপন নিয়ন্ত্রণ — হীবা'),
            'activeNav' => 'admin.pages-ads',
            'settings' => \App\Models\PlatformSetting::where('group', 'ads')->get(),
        ]);
    }

    public function branding()
    {
        // ডিজাইন টোকেন ফাইল না থাকলেও পেজ ভাঙবে না (ডিপ্লয়মেন্টে docs/ নাও থাকতে পারে)
        $palette = [];
        foreach ([base_path('docs/design_tokens.json'), base_path('../docs/design_tokens.json')] as $candidate) {
            if (is_readable($candidate)) {
                $palette = json_decode((string) file_get_contents($candidate), true)['colors'] ?? [];
                break;
            }
        }

        return view('admin.branding', [
            'title' => __t('ব্র্যান্ডিং ও কালার প্যালেট — হীবা'),
            'activeNav' => 'admin.branding',
            'palette' => $palette,
        ]);
    }

    /** v19 — API টোকেন: এখন আসল状態 দেখায় (কতগুলো টোকেন সচল, কে কখন ব্যবহার করেছে) */
    public function apiAccess()
    {
        $tokens = \Laravel\Sanctum\PersonalAccessToken::query()
            ->with('tokenable')
            ->latest('id')
            ->limit(100)
            ->get();

        return view('admin.api-access', [
            'title' => __t('API অ্যাক্সেস টোকেন — হীবা'),
            'activeNav' => 'admin.api-access',
            'tokens' => $tokens,
            'apiEnabled' => setting_bool('features.api', true),
            'scopes' => (array) (\App\Http\Controllers\Api\TokenController::ABILITIES ?? []),
        ]);
    }

    public function settingsSystem()
    {
        $queueDriver = config('queue.default');
        $queuePending = 0;
        try {
            $queuePending = (int) DB::table('jobs')->count();
        } catch (\Throwable $e) {
            // jobs টেবিল না থাকলেও চলবে
        }

        $mailReady = filled(setting('mail.host')) || config('mail.default') !== 'log';
        $smsReady = setting_bool('sms_ready', false) ?: (filled(setting('sms.api_key')) && ! setting_bool('otp.demo_mode', true));

        $checks = [
            [__t('ডাটাবেস'), __t('সবুজ'), DB::connection()->getDriverName().__t(' চলছে'), 'storage'],
            [__t('স্টোরেজ লিংক'), (is_link(public_path('storage')) || is_dir(public_path('storage'))) ? __t('সবুজ') : __t('সতর্ক'),
                (is_link(public_path('storage')) || is_dir(public_path('storage'))) ? __t('ছবি ঠিকঠাক দেখাচ্ছে') : __t('চালান: php artisan storage:link'), 'folder'],
            [__t('কিউ'), $queueDriver === 'sync' ? __t('সতর্ক') : ($queuePending > 500 ? __t('সতর্ক') : __t('সবুজ')),
                $queueDriver.__t(' · বাকি ').\App\Support\Locale::number($queuePending).__t('টি জব'), 'pending_actions'],
            [__t('মেইল'), $mailReady ? __t('সবুজ') : __t('সতর্ক'),
                $mailReady ? __t('SMTP দেওয়া আছে — টেস্ট করুন') : __t('অ্যাডমিন সেটিংস → ইমেইল / SMTP'), 'mail'],
            ['SMS', $smsReady ? __t('সবুজ') : __t('সতর্ক'),
                $smsReady ? __t('API key দেওয়া আছে — টেস্ট করুন') : __t('OTP ও SMS সেটিংসে key ও ডেমো মোড দেখুন'), 'sms'],
            [__t('নোটিফিকেশন'), setting_bool('notify.email') || setting_bool('notify.sms') ? __t('সবুজ') : __t('সতর্ক'),
                setting_bool('notify.email') || setting_bool('notify.sms') ? __t('ইমেইল/SMS চালু') : __t('শুধু ইন-অ্যাপ চলছে'), 'notifications_active'],
        ];

        return view('admin.settings-system', [
            'title' => __t('সিস্টেম হেলথ — হীবা'),
            'activeNav' => 'admin.settings.system',
            'checks' => $checks,
            'queuePending' => $queuePending,
            'group' => 'system',
            'groups' => \App\Http\Controllers\Admin\SettingsController::GROUPS,
        ]);
    }
}
