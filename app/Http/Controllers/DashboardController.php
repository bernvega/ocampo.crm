<?php

namespace App\Http\Controllers;

use App\Analytics\Criteria\UserAnalyticsCriteriaDTO;
use App\Analytics\Presenters\Apex\ApexPaymentAreaChartPresenter;
use App\Analytics\Services\BucketAdvisorAnalyticsService;
use App\Analytics\Services\BucketAnalyticsService;
use App\Models\Bucket;
use App\Models\BucketMetric;
use App\Models\User;
use App\Models\UserBucketAssignment;
use App\Services\ConfigDatabaseService;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    protected ConfigDatabaseService $service;

    protected BucketAnalyticsService $bucketAnalyticsService;

    protected BucketAdvisorAnalyticsService $bucketAdvisorAnalyticsService;

    protected ApexPaymentAreaChartPresenter $apexPaymentAreaChartPresenter;

    public function __construct(ConfigDatabaseService $service, BucketAnalyticsService $bucketAnalyticsService, BucketAdvisorAnalyticsService $bucketAdvisorAnalyticsService, ApexPaymentAreaChartPresenter $apexPaymentAreaChartPresenter)
    {
        $this->service = $service;
        $this->bucketAnalyticsService = $bucketAnalyticsService;
        $this->bucketAdvisorAnalyticsService = $bucketAdvisorAnalyticsService;
        $this->apexPaymentAreaChartPresenter = $apexPaymentAreaChartPresenter;
    }

    public function index(Request $request, $bucket = null)
    {
        $buckets = $this->getUserBucketAssignments(Auth::user());

        if (! $bucket) {
            $metrics = BucketMetric::selectRaw('count(*) as buckets, sum(accounts) as accounts, sum(current_balance) as current_balance')->first();
            $users = User::where('active', true)->count();
            $buckets = $this->getUserBucketAssignments(Auth::user());

            return view('dashboard.general', compact('metrics', 'buckets'))->with(['users' => $users]);
        }

        $selectedBucket = $buckets->firstWhere('id', $bucket);
        $bucketModel = Bucket::findOrFail($bucket);

        if (! $selectedBucket) {
            abort(403);
        }

        if (! $buckets->contains('id', $bucketModel->id)) {
            abort(403);
        }

        $date = Carbon::parse($request->date ?? now());

        $start = $date->copy()->startOfMonth();
        $end = $date->copy()->endOfMonth();

        $filter = new UserAnalyticsCriteriaDTO(
            dateFrom: CarbonImmutable::instance($start),
            dateTo: CarbonImmutable::instance($end),
        );

        $summary = $this->bucketAnalyticsService->getSummary($bucketModel, $filter);
        $payments = $this->bucketAnalyticsService->getPaymentsByDay($bucketModel, $filter);
        $paymentsChart = $this->apexPaymentAreaChartPresenter->present($payments);

        $advisorRanking = $this->bucketAdvisorAnalyticsService->getRanking($bucketModel, $filter);

        return view('dashboard.bucket', compact(
            'selectedBucket',
            'buckets',
            'summary',
            'filter',
            'bucketModel',
            'paymentsChart',
            'advisorRanking'
        ));

    }

    private function getUserBucketAssignments(User $user)
    {
        $assignments = DB::table('buckets as b')
            ->join('user_bucket_assignments as aba', function ($join) use ($user) {
                $join->on('b.id', '=', 'aba.bucket_id')
                    ->where('aba.user_id', $user->id)
                    ->where('aba.active', UserBucketAssignment::STATUS_ACTIVE);
            })
            ->where('b.active', true)
            ->select(
                'b.id',
                'b.name',
                'b.description',
            )
            ->orderBy('b.name')
            ->get();

        return $assignments;

    }

    public function payments(Request $request)
    {
        $bucket = Bucket::find($request->bucket);

        $this->service = new ConfigDatabaseService($bucket);

        $date = Carbon::parse($request->date);
        $start = $date->startOfMonth();

        $date = Carbon::parse($request->date);
        $end = $date->endOfMonth();

        $payments = $this->getPaymentsData($start, $end, $bucket);
        $paymentsByDay = $this->getPaymentsByWeekdayData($start, $end, $bucket);
        $agreements = $this->getAgreementsByDay($start, $end, $bucket);

        $month = Str::ucfirst($date->isoFormat('MMMM'));

        return response()->json([
            'success' => true,
            'empty' => false,
            'data' => [
                'payments' => $payments,
                'paymentsbyday' => $paymentsByDay,
                'agreements' => $agreements,
                'month' => $month,
            ],
        ], 200);
    }

    private function getAgreementsByDay($start, $end, $bucket)
    {
        $this->service->setCurrentDatabase($bucket);
        $data = DB::connection('bucket_connection')->table('CONVENIOS')
            ->selectRaw('
                DAY(FECHA) as dia,
                COUNT(*) as total
            ')
            ->whereBetween('FECHA', [$start->format('Ymd H:i:s'), $end->format('Ymd H:i:s')])
            ->groupByRaw('DAY(FECHA)')
            ->orderByRaw('DAY(FECHA)')
            ->get();

        $data = $this->fillMissingDaysOfMonth($data, $start, $end);

        return $data;
    }

    public function fillMissingDaysOfMonth($data, $start, $end)
    {
        $days = collect();

        $current = $start->copy();

        while ($current <= $end) {
            $dayNumber = $current->day;
            $days->put($dayNumber, 0);
            $current->addDay();
        }

        foreach ($data as $row) {
            $days[$row->dia] = (int) $row->total;
        }

        return $days->map(function ($total, $dia) {
            return [
                'dia' => $dia,
                'total' => $total,
            ];
        })->values();
    }

    private function getPaymentsByWeekdayData($start, $end, $bucket)
    {

        $this->service->setCurrentDatabase($bucket);
        $data = DB::connection('bucket_connection')->table('PAGOS')
            ->selectRaw('
                DATENAME(WEEKDAY, FECHAPAGO) as dia,
                COUNT(*) as total,
                DATEPART(WEEKDAY, FECHAPAGO) as orden
            ')
            ->whereBetween('FECHAPAGO', [$start->format('Ymd H:i:s'), $end->format('Ymd H:i:s')])
            ->groupByRaw('DATENAME(WEEKDAY, FECHAPAGO), DATEPART(WEEKDAY, FECHAPAGO)')
            ->orderBy('orden')
            ->get();

        $dias = [
            'Monday' => 'Lunes',
            'Tuesday' => 'Martes',
            'Wednesday' => 'Miércoles',
            'Thursday' => 'Jueves',
            'Friday' => 'Viernes',
            'Saturday' => 'Sábado',
            'Sunday' => 'Domingo',
        ];

        $data = collect($data)->map(function ($item) use ($dias) {
            return [
                'dia' => $dias[$item->dia] ?? $item->dia,
                'total' => $item->total,
            ];
        });
        $data = $data->keyBy('dia');

        $base = [
            'Lunes' => 0,
            'Martes' => 0,
            'Miércoles' => 0,
            'Jueves' => 0,
            'Viernes' => 0,
            'Sábado' => 0,
            'Domingo' => 0,
        ];

        $result = collect($base)->map(function ($total, $dia) use ($data) {
            return [
                'dia' => $dia,
                'total' => $data[$dia]['total'] ?? 0,
            ];
        })->values();

        return $result;
    }

    private function getPaymentsData($start, $end, $bucket)
    {

        $this->service->setCurrentDatabase($bucket);
        $results = DB::connection('bucket_connection')->table('PAGOS')
            ->selectRaw('CAST(FECHAPAGO AS DATE) as date, SUM(MONTOPAGO) as TOTALPAGOS,COUNT(*) as NUMEROPAGOS ')
            ->whereBetween('FECHAPAGO', [$start->format('Ymd H:i:s'), $end->format('Ymd H:i:s')])
            ->groupBy(DB::raw('CAST(FECHAPAGO AS DATE)'))
            ->orderBy('date')
            ->get();

        return $results;
    }
}
