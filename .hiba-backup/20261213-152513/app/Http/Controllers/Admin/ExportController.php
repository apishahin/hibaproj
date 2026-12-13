<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Donation;
use App\Models\Handover;
use App\Models\Listing;
use App\Models\User;
use App\Models\VolunteerApplication;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * v20 — এক্সেল/CSV রপ্তানি।
 *
 * ফাইলটা Excel-এ সোজা খোলে: UTF-8 BOM + কমা-বিভাজিত CSV, তারিখ বাংলা ফরম্যাটে।
 * প্রতিটি রপ্তানি অডিট লগে যায় (কে, কখন, কত সারি)।
 */
class ExportController extends Controller
{
    /** @var array<string, string> */
    public const DATASETS = [
        'members' => 'সদস্য তালিকা',
        'listings' => 'উপহার (সব)',
        'donations' => 'অনুদান',
        'handovers' => 'হস্তান্তর',
        'volunteers' => 'স্বেচ্ছাসেবকের আবেদন',
    ];

    /** রপ্তানি প্যানেল — কোন ফাইল কত সারি, এক ক্লিকে নামানো */
    public function index()
    {
        return view('admin.export', [
            'title' => __t('এক্সেল / CSV রপ্তানি — হীবা'),
            'activeNav' => 'admin.export',
            'datasets' => self::DATASETS,
            'counts' => self::counts(),
        ]);
    }

    public function export(Request $request, string $dataset): StreamedResponse
    {
        abort_unless(array_key_exists($dataset, self::DATASETS), 404);

        [$headers, $rows] = match ($dataset) {
            'members' => $this->members($request),
            'listings' => $this->listings($request),
            'donations' => $this->donations($request),
            'handovers' => $this->handovers($request),
            'volunteers' => $this->volunteers($request),
        };

        $filename = 'hiba-'.$dataset.'-'.now()->format('Y-m-d-His').'.csv';

        $count = is_array($rows) ? count($rows) : 0;
        AuditLog::record('export.'.$dataset, $request->user()->id, null, null, ['rows' => $count]);

        return $this->streamCsv($filename, $headers, $rows);
    }

    /** রপ্তানি পেজে কত সারি আছে দেখানোর জন্য */
    public static function counts(): array
    {
        return [
            'members' => User::count(),
            'listings' => Listing::count(),
            'donations' => Donation::count(),
            'handovers' => Handover::count(),
            'volunteers' => VolunteerApplication::count(),
        ];
    }

    /** @return array{0: array<int,string>, 1: \Generator<int, array<int, mixed>>} */
    private function members(Request $request): array
    {
        $headers = [__t('আইডি'), __t('নাম'), __t('মোবাইল'), __t('ইমেইল'), __t('জেলা'), __t('ভূমিকা'), __t('কার্মা'), __t('অবস্থা'), __t('যোগদান')];
        $query = User::with('district:id,name_bn')->orderBy('id');

        if ($q = trim((string) $request->query('q', ''))) {
            $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"));
        }

        $rows = (function () use ($query) {
            foreach ($query->cursor() as $u) {
                yield [
                    $u->id, $u->name, $this->safe($u->phone), $this->safe($u->email),
                    $u->district?->name_bn, $u->getRoleNames()->implode(', '),
                    $u->karma_points, $u->status,
                    $u->created_at?->isoFormat('D MMMM YYYY'),
                ];
            }
        })();

        return [$headers, $rows];
    }

    private function listings(Request $request): array
    {
        $headers = [__t('আইডি'), __t('শিরোনাম'), __t('ক্যাটাগরি'), __t('দাতা'), __t('জেলা'), __t('অবস্থা'), __t('অবস্থান'), __t('ভিউ'), __t('তৈরি')];
        $query = Listing::with(['category:id,name_bn', 'donor:id,name', 'district:id,name_bn'])->latest('id');

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $rows = (function () use ($query) {
            foreach ($query->cursor() as $l) {
                yield [
                    $l->id, $l->title, $l->category?->name_bn, $l->donor?->name,
                    $l->district?->name_bn, $l->status, $l->condition,
                    $l->views_count, $l->created_at?->isoFormat('D MMMM YYYY'),
                ];
            }
        })();

        return [$headers, $rows];
    }

    private function donations(Request $request): array
    {
        $headers = [__t('আইডি'), __t('দাতা'), __t('পরিমাণ (৳)'), __t('মাধ্যম'), __t('অবস্থা'), __t('ক্যাম্পেইন'), __t('তারিখ')];
        $query = Donation::with(['user:id,name', 'campaign:id,title'])->latest('id');

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $rows = (function () use ($query) {
            foreach ($query->cursor() as $d) {
                yield [
                    $d->id, $d->user?->name, $d->amount, $d->gateway,
                    $d->status, $d->campaign?->title,
                    $d->created_at?->isoFormat('D MMMM YYYY'),
                ];
            }
        })();

        return [$headers, $rows];
    }

    private function handovers(Request $request): array
    {
        $headers = [__t('রেফারেন্স'), __t('উপহার'), __t('দাতা'), __t('গ্রহীতা'), __t('হাব'), __t('অবস্থা'), __t('সময়'), __t('তৈরি')];
        $query = Handover::with(['listing:id,title', 'donor:id,name', 'recipient:id,name', 'hub:id,name_bn'])->latest('id');

        $rows = (function () use ($query) {
            foreach ($query->cursor() as $h) {
                yield [
                    $h->reference_code, $h->listing?->title, $h->donor?->name, $h->recipient?->name,
                    $h->hub?->name_bn, $h->status,
                    $h->scheduled_at?->isoFormat('D MMMM YYYY, h:mm A'),
                    $h->created_at?->isoFormat('D MMMM YYYY'),
                ];
            }
        })();

        return [$headers, $rows];
    }

    private function volunteers(Request $request): array
    {
        $headers = [__t('আইডি'), __t('নাম'), __t('মোবাইল'), __t('জেলা'), __t('অবস্থা'), __t('আবেদন')];
        $query = VolunteerApplication::with('user:id,name,phone')->latest('id');

        $rows = (function () use ($query) {
            foreach ($query->cursor() as $v) {
                yield [
                    $v->id, $v->user?->name,
                    $this->safe($v->user?->phone),
                    $v->district?->name_bn ?? null, $v->status,
                    $v->created_at?->isoFormat('D MMMM YYYY'),
                ];
            }
        })();

        return [$headers, $rows];
    }

    /** CSV ইনজেকশন ঠেকাই (=, +, -, @ দিয়ে শুরু হলে Excel সূত্র ধরে নেয়) */
    private function safe(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return $value;
        }

        return in_array($value[0], ['=', '+', '-', '@'], true) ? "'".$value : $value;
    }

    private function streamCsv(string $filename, array $headers, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM — Excel-এ বাংলা ঠিক দেখাবে
            fputcsv($out, $headers);

            foreach ($rows as $row) {
                fputcsv($out, array_map(
                    fn ($v) => $this->safe(is_string($v) ? $v : ($v === null ? '' : (string) $v)),
                    array_values($row)
                ));
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
