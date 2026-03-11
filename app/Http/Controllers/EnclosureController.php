<?php

namespace App\Http\Controllers;

use App\Models\Enclosure;
use App\Models\User;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class EnclosureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orderBy = 'UPPER(name) ASC';
        if (Auth::user()->admin) {
            $enclosures = Enclosure::orderByRaw($orderBy)->paginate(5);
        }
        else {
            $enclosures = Auth::user()->enclosures()->orderByRaw($orderBy)->paginate(5);
        }

        return view('enclosures.enclosures', ['enclosures' => $enclosures]);
    }

    public function tasks()
    {
        $enclosures = Auth::user()->enclosures();

        $animalCount = 0;
        foreach ($enclosures->get() as $enclosure) {
            $animalCount += $enclosure->animals()->count();
        }

        return view('enclosures.tasks', ['enclosures' => $enclosures, 'animalCount' => $animalCount, 'name' => Auth::user()->name]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(!Auth::user()->admin) {
            abort(401);
        }

        return view('enclosures.enclosureform');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if(!Auth::user()->admin) {
            abort(401);
        }

        $validated = $request->validate([
            'name' => 'required|string|min:1|max:100',
            'limit' => 'required|integer|min:0|max:5000',
            'time' => [
                'required',
                Rule::date()->format('H:i:s'),
            ],
        ]);

        $validated['feeding_at'] = new DateTime('2000-01-01 ' . $validated['time']);

        $enclosure = Enclosure::create($validated);

        return redirect()->route('enclosures.show', ['enclosure' => $enclosure->id]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $enclosure = Enclosure::findOrFail($id);

        if(!$enclosure->users->contains(Auth::id()) && !Auth::user()->admin) {
            abort(401);
        }

        return view('enclosures.enclosure', ['enclosure' => $enclosure]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $enclosure = Enclosure::findOrFail($id);

        if(!Auth::user()->admin) {
            abort(401);
        }

        return view('enclosures.enclosureform', ['enclosure' => $enclosure, 'users' => User::all()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $enclosure = Enclosure::findOrFail($id);

        if(!Auth::user()->admin) {
            abort(401);
        }

        $validated = $request->validate([
            'name' => 'required|string|min:1|max:100',
            'limit' => 'required|integer|min:'. $enclosure->animals()->count() .'|max:5000',
            'time' => [
                'required',
                Rule::date()->format('H:i:s'),
            ],
            'users' => 'required|array',
            'users.*' => 'nullable|exists:users,id'
        ]);

        $validated['feeding_at'] = new DateTime('2000-01-01 ' . $validated['time']);

        $userIds = [];
        foreach ($validated['users'] as $userId) {
            if ($userId == null) continue;
            $userIds[] = $userId;
        }

        $enclosure->update($validated);
        $enclosure->users()->sync($userIds);

        return redirect()->route('enclosures.show', ['enclosure' => $enclosure->id]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $enclosure = Enclosure::findOrFail($id);

        if(!Auth::user()->admin) {
            abort(401);
        }

        if ($enclosure->animals()->count() > 0) {
            return redirect()->route('enclosures.show', ['enclosure' => $enclosure->id])->withErrors(['delete' => 'Kifutóban állat található, ezért nem törölhető!']);
        }

        $enclosure->users()->detach();
        $enclosure->delete();

        return redirect()->route('enclosures.index');
    }
}
