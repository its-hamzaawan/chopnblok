<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\Toast\SyncToastLocation;
use App\Models\ToastLocation;
use Illuminate\Http\RedirectResponse;

class ToastSyncController extends Controller
{
    public function __invoke(
        ToastLocation $toastLocation
    ): RedirectResponse {
        if (! config('toast.enabled')) {
            return back()->with(
                'error',
                'Toast synchronization is currently disabled.'
            );
        }

        if (
            blank(config('toast.client_id'))
            || blank(config('toast.client_secret'))
        ) {
            return back()->with(
                'error',
                'Toast API credentials are missing.'
            );
        }

        if (blank($toastLocation->restaurant_guid)) {
            return back()->with(
                'error',
                'This location does not have a Toast restaurant GUID.'
            );
        }

        SyncToastLocation::dispatch(
            $toastLocation->id
        );

        return back()->with(
            'success',
            'Toast synchronization was queued.'
        );
    }
}