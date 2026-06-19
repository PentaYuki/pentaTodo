<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use Carbon\Carbon;

class ActivityController extends Controller
{
    /**
     * Display a listing of activities.
     */
    public function index()
    {
        $activities = Activity::latest()->get();
        return response()->json($activities);
    }

    /**
     * Store a newly created activity.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:meeting,partner_visit,other',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'location' => 'nullable|string',
            'participants' => 'nullable|array',
            'metadata' => 'nullable|array',
        ]);

        $activity = Activity::create([
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
            'status' => 'scheduled',
            'start_time' => Carbon::parse($request->start_time),
            'end_time' => Carbon::parse($request->end_time),
            'location' => $request->location,
            'participants' => $request->participants ?? [],
            'metadata' => $request->metadata ?? [],
        ]);

        return response()->json($activity, 201);
    }

    /**
     * Update an activity details or status.
     */
    public function update(Request $request, $id)
    {
        $activity = Activity::findOrFail($id);

        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'type' => 'sometimes|required|in:meeting,partner_visit,other',
            'status' => 'sometimes|required|in:scheduled,completed,cancelled',
            'start_time' => 'sometimes|required|date',
            'end_time' => 'sometimes|required|date|after:start_time',
        ]);

        $data = $request->only(['title', 'description', 'type', 'status', 'location', 'participants', 'metadata']);
        
        if ($request->has('start_time')) {
            $data['start_time'] = Carbon::parse($request->start_time);
        }
        if ($request->has('end_time')) {
            $data['end_time'] = Carbon::parse($request->end_time);
        }

        $activity->update($data);

        return response()->json($activity);
    }

    /**
     * Delete an activity.
     */
    public function destroy($id)
    {
        $activity = Activity::findOrFail($id);
        $activity->delete();

        return response()->json(['message' => 'Activity deleted successfully']);
    }
}
