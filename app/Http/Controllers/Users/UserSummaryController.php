<?php

namespace App\Http\Controllers\Users;

use App\Analytics\Services\UserDailyActivityService;
use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class UserSummaryController extends Controller
{

    public function __construct( 
        protected UserDailyActivityService $activityService )
    {
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, $id)
    {
        $user = User::find($id);
        $day=Carbon::parse($request->query('date'));

        $activity = $this->activityService->getActivity(
            userId: $user->id,
            userName: $user->name,
            date: CarbonImmutable::parse($request->query('date'))
        );

        $hasActivity = $activity->managements->isNotEmpty() || $activity->agreements->isNotEmpty();

        if (!$hasActivity) {
            return view('users.daily.empty',compact('user','activity'));
        }

        //dd($activity);

        return view('users.usersummary',compact('user','activity'));

    }
}
