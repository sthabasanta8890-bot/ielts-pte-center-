<?php

namespace App\Filament\Widgets;

use App\Models\Appointment;
use App\Models\FollowUp;
use App\Models\Inquiry;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class LeadStats extends StatsOverviewWidget
{
    public static function canView(): bool
    {
        return (bool) auth()->user()?->hasRole('admin', 'counselor');
    }

    protected function getStats(): array
    {
        return [
            Stat::make('New inquiries', Inquiry::where('status', 'new')->count()),
            Stat::make('Inquiries in the last 7 days', Inquiry::where('created_at', '>=', now()->subDays(7))->count()),
            Stat::make('Upcoming appointments', Appointment::where('status', 'scheduled')->where('scheduled_at', '>=', now())->count()),
            Stat::make('Follow-ups due', FollowUp::whereNotNull('next_action_at')->where('next_action_at', '<=', now()->endOfDay())->count()),
        ];
    }
}
