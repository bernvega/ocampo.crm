<?php

namespace App\Http\Controllers\Users;

use App\Analytics\Criteria\UserAnalyticsCriteriaDTO;
use App\Analytics\Enums\RankingMetric;
use App\Analytics\Presenters\Apex\ApexAreaChartPresenter;
use App\Analytics\Services\UserActivityService;
use App\Analytics\Services\UserAnalyticsService;
use App\Analytics\Services\UserRankingService;
use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class UserPerformanceController extends Controller
{

    public function __construct( 
        protected UserAnalyticsService $service,
        protected UserActivityService $activityService,
        protected ApexAreaChartPresenter $apexAreaChartPresenter,
        private readonly UserRankingService $rankingService )
    {
    }

    public function index($id) {
        $user = User::findOrFail($id);
        $criteria = $this->getCriteriaInterval();

        $summary = $this->service->getSummary($user,$criteria);
        $activity = $this->activityService->getActivity($user,$criteria);
        $chart = $this->apexAreaChartPresenter->present($activity->chart);

        $ranking = $this->rankingService->getRanking(currentUser: $user, metric: RankingMetric::Convenios, criteria: $criteria);

        //dd($ranking);

        return view('users.performance.main', compact('user','summary','chart','ranking','criteria'))->with(['activities' => $activity->attendance]);
    }

    private function getCriteriaInterval() {

        $endDate = CarbonImmutable::now()->endOfDay(); 
        $startDate = CarbonImmutable::now()->subDays(30)->startOfDay(); 
    
        return new UserAnalyticsCriteriaDTO(
                dateFrom: $startDate,
                dateTo: $endDate
            );
    }


}
