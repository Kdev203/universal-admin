<?php

namespace Kdev203\UniversalAdmin\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Routing\Controller;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Placeholder data. Phase 8 me real stats aayenge.
        $stats = [
            ['label' => 'Total Users', 'value' => '1,284', 'icon' => 'bi-people', 'color' => 'primary', 'trend' => '+12%'],
            ['label' => 'Active Modules', 'value' => '8', 'icon' => 'bi-puzzle', 'color' => 'success', 'trend' => '+2'],
            ['label' => 'Emails Sent', 'value' => '9,430', 'icon' => 'bi-envelope-check', 'color' => 'info', 'trend' => '+5%'],
            ['label' => 'Meetings Today', 'value' => '6', 'icon' => 'bi-calendar-event', 'color' => 'warning', 'trend' => '0%'],
        ];

        return view('universal-admin::dashboard', compact('stats'));
    }
}