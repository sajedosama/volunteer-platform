<?php

namespace App\Http\Controllers;

use App\Models\Volunteer;
use Illuminate\Http\Request;

class VolunteerController extends Controller
{
    public function index()
    {
        return Volunteer::all();
    }

    public function store(Request $request)
    {
        $volunteer = Volunteer::create($request->all());

        return response()->json($volunteer);
    }

    public function show(string $id)
    {
        return Volunteer::findOrFail($id);
    }

    public function update(Request $request, string $id)
    {
        $volunteer = Volunteer::findOrFail($id);
        $volunteer->update($request->all());

        return response()->json($volunteer);
    }

    public function destroy(string $id)
    {
        Volunteer::destroy($id);

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }
}