<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Admins\AdminResource;
use App\Filament\Resources\Customers\CustomerResource;
use App\Filament\Resources\Drivers\DriverResource;
use App\Filament\Resources\Trips\TripResource;
use App\Models\Admin;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\Trip;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatisticsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $adminCount = Admin::count();
        $customersCount = Customer::count();
        $driverCount = Driver::count();
        $tripCount = Trip::count();
        return [
            stat::make('Total Admins', $adminCount)
                ->description('All admins in the system')
                ->color('primary')
                ->icon('heroicon-o-user')
                ->url(AdminResource::getUrl('index')),

             Stat::make('Total Customers', $customersCount)
                ->description('All customers in the system')
                ->color('warning')
                ->icon('heroicon-o-users')
                ->url(CustomerResource::getUrl('index')),

            stat::make('Total Drivers', $driverCount)
                ->description('All drivers in the system')
                ->color('success')
                ->icon('heroicon-o-user-group')
                ->url(DriverResource::getUrl('index')),

            stat::make('Total Trips', $tripCount)
                ->description('All trips in the system')
                ->color('danger')
                ->icon('heroicon-o-truck')
                ->url(TripResource::getUrl('index')),
        ];
    }
}
