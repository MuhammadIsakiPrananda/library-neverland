<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    /**
     * Get recent activities for real-time updates
     */
    public function getRecentActivities(Request $request)
    {
        $limit = $request->input('limit', 6);
        $lastId = $request->input('last_id', null);

        $query = Borrowing::with(['book', 'member'])
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->limit($limit);

        // If last_id is provided, only get activities newer than that
        if ($lastId) {
            $query->where('id', '>', $lastId);
        }

        $activities = $query->get();

        // Return HTML for each activity
        $html = $activities->map(function($borrowing) {
            return view('partials.activity-item', ['borrowing' => $borrowing])->render();
        })->implode('');

        return response()->json([
            'success' => true,
            'html' => $html,
            'activities' => $activities,
            'last_id' => $activities->first()->id ?? $lastId,
            'has_new' => $activities->isNotEmpty()
        ]);
    }
}
