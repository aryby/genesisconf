<?php

namespace App\Http\Controllers;

use App\Models\AboutScreen;
use App\Models\CallForPaperScreen;
use App\Models\CoChairCommittee;
use App\Models\CommitteeScreen;
use App\Models\HeaderSetting;
use App\Models\HomeScreen;
use App\Models\HonoraryCommittee;
use App\Models\ImportantDate;
use App\Models\InternationalScientificCommittee;
use App\Models\OrganizingCommittee;
use App\Models\ParticipationOption;
use App\Models\SteeringCommittee;
use App\Models\TrackTopic;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;


class WelcomeController extends Controller
{
    public function index(Request $request)
    {
        $home = HomeScreen::query()->first();

        $importantDates = ImportantDate::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('welcome', compact('importantDates', 'home'));
    }

    /**
 * Log the user out of the application.
 */
public function logout(Request $request): RedirectResponse
{
    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect('/');
}

    public function about(Request $request)
    {
        $about = AboutScreen::query()->first();
        $header = HeaderSetting::query()->first();

        return view('about', compact('about', 'header'));
    }

    public function committee(Request $request)
    {
        $committee = CommitteeScreen::query()->first();
        $honorary = HonoraryCommittee::query()->get();
        $cochaires = CoChairCommittee::query()->get();
        $steering = SteeringCommittee::query()->get();
        $organizing = OrganizingCommittee::query()->get();
        $scientific = InternationalScientificCommittee::query()->get();

        return view('committee', compact('committee', 'honorary', 'cochaires', 'steering', 'organizing', 'scientific'));
    }

    public function callforpapers(Request $request)
    {
        $callforpaper = CallForPaperScreen::query()->first();
        $tracktopics = TrackTopic::query()->get();
        $participations = ParticipationOption::query()->get();

        return view('callforpapers', compact('callforpaper', 'tracktopics', 'participations'));
    }
}
