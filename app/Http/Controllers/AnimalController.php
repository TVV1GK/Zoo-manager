<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Enclosure;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AnimalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        abort(404);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(!Auth::user()->admin) {
            abort(401);
        }

        return view('animals.animalform', ['enclosures' => Enclosure::all()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if(!Auth::user()->admin) {
            abort(401);
        }

        $timeRules = [
            'required',
            $timeRules[] = Rule::date()->format('Y-m-d H:i:s'),
        ];

        if ($request->input('time') != null) {
            if ($request->input('date') == today()->format('Y-m-d')) {
                $time = $request->input('date') . ' ' . $request->input('time');
                $timeRules[] = Rule::date()->beforeOrEqual(now()->format('Y-m-d H:i:s'));
            }
            else {
                $time = Carbon::yesterday()->format('Y-m-d') . ' ' . $request->input('time');
            }
            $request->merge([
                'time' => $time,
            ]);
        }

        $validated = $request->validate([
            'name' => 'required|string|min:1|max:100',
            'species' => 'required|string|min:1|max:100',
            'is_predator' => [
                Rule::in(["yes","on",1,"1",true,"true"])
            ],
            'is_first' => 'string',
            'date' => [
                'required',
                Rule::date()->format('Y-m-d'),
                Rule::date()->afterOrEqual(now()->subYears(500)->format('Y-m-d')),
                Rule::date()->beforeOrEqual(today()->format('Y-m-d')),
            ],
            'time' => $timeRules,
            'enclosure_id' => 'required|integer|exists:enclosures,id',
            'file' => 'nullable|image',
        ]);

        $validated["enclosure_id"] = intval($validated["enclosure_id"]);

        $enclosure = Enclosure::findOrFail($validated["enclosure_id"]);

        if ($enclosure->animals()->count() > 0) {
            if ($enclosure->animals()->first()->is_predator && !isset($validated['is_predator'])) {
                return redirect()->back()->withInput()->withErrors(['is_predator' => 'Enclosure cannot accept non-predator animals!']);
            }
            else if (!$enclosure->animals()->first()->is_predator && isset($validated['is_predator'])) {
                return redirect()->back()->withInput()->withErrors(['is_predator' => 'Enclosure cannot accept predator animals!']);
            }
        }

        if ($enclosure->animals()->count() >= $enclosure->limit) {
            return redirect()->back()->withInput()->withErrors(['enclosure_id' => 'No space left in the enclosure!']);
        }

        $validated['is_predator'] = isset($validated['is_predator']) ? true : false;

        $time = (new DateTime($validated['time']))->format('H:i:s');
        $date = (new DateTime($validated['date'] . ' ' . $time));

        $validated['born_at'] = $date->getTimestamp();

        if($request->hasFile('file')) {
            $imagename = $request->file('file')->store('animals', 'public');
            $validated['imagename'] = $request->file('file')->getClientOriginalName();
            $validated['imagename_hash'] = $imagename;
        } else {
            $validated['imagename'] = null;
            $validated['imagename_hash'] = null;
        }
        Animal::create($validated);
        return redirect()->route('enclosures.show', ['enclosure' => $enclosure->id]);
    }

    public function show()
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $animal = Animal::findOrFail($id);

        if(!Auth::user()->admin) {
            abort(401);
        }

        return view('animals.animalform', ['animal' => $animal, 'enclosures' => Enclosure::all()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $animal = Animal::findOrFail($id);

        if(!Auth::user()->admin) {
            abort(401);
        }

        $timeRules = [
            'required',
            $timeRules[] = Rule::date()->format('Y-m-d H:i:s'),
        ];

        if ($request->input('time') != null) {
            if ($request->input('date') == today()->format('Y-m-d')) {
                $time = $request->input('date') . ' ' . $request->input('time');
                $timeRules[] = Rule::date()->beforeOrEqual(now()->format('Y-m-d H:i:s'));
            }
            else {
                $time = Carbon::yesterday()->format('Y-m-d') . ' ' . $request->input('time');
            }
            $request->merge([
                'time' => $time,
            ]);
        }

        $validated = $request->validate([
            'name' => 'required|string|min:1|max:100',
            'species' => 'required|string|min:1|max:100',
            'is_predator' => [
                Rule::in(["yes","on",1,"1",true,"true"])
            ],
            'is_first' => '',
            'date' => [
                'required',
                Rule::date()->format('Y-m-d'),
                Rule::date()->afterOrEqual(now()->subYears(500)->format('Y-m-d')),
                Rule::date()->beforeOrEqual(today()->format('Y-m-d')),
            ],
            'time' => $timeRules,
            'enclosure_id' => 'required|integer|exists:enclosures,id',
            'file' => 'nullable|image',
        ]);

        $validated["enclosure_id"] = intval($validated["enclosure_id"]);
        $enclosure = Enclosure::findOrFail($validated["enclosure_id"]);

        if ($enclosure->animals()->count() > 0) {
            if ($enclosure->animals()->first()->is_predator && !isset($validated['is_predator'])) {
                return redirect()->back()->withInput()->withErrors(['is_predator' => 'Enclosure cannot accept non-predator animals!']);
            }
            else if (!$enclosure->animals()->first()->is_predator && isset($validated['is_predator'])) {
                return redirect()->back()->withInput()->withErrors(['is_predator' => 'Enclosure cannot accept predator animals!']);
            }
        }

        if ($animal->enclosure_id != $enclosure->id && $enclosure->animals()->count() >= $enclosure->limit) {
            return redirect()->back()->withInput()->withErrors(['enclosure_id' => 'No space left in the enclosure!']);
        }

        $validated['is_predator'] = isset($validated['is_predator']) ? true : false;

        $time = (new DateTime($validated['time']))->format('H:i:s');
        $date = (new DateTime($validated['date'] . ' ' . $time));

        $validated['born_at'] = $date->getTimestamp();

        if($request->hasFile('file')) {
            $imagename = $request->file('file')->store('animals', 'public');
            $validated['imagename'] = $request->file('file')->getClientOriginalName();
            $validated['imagename_hash'] = $imagename;

            if ($animal->imagename_hash != null) {
                Storage::disk('public')->delete($animal->imagename_hash);
            }
        }
        $animal->update($validated);
        return redirect()->route('enclosures.show', ['enclosure' => $enclosure->id]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $animal = Animal::findOrFail($id);

        if(!Auth::user()->admin) {
            abort(401);
        }

        $enclosure = Enclosure::findOrFail($animal->enclosure_id);

        $animal->update([
            'enclosure_id' => null
        ]);
        $animal->delete();

        return redirect()->route('enclosures.show', ['enclosure' => $enclosure->id]);
    }

    public function archive()
    {
        if(!Auth::user()->admin) {
            abort(401);
        }

        return view('animals.archive', ['animals' => Animal::onlyTrashed(), 'enclosures' => Enclosure::all()]);
    }

    public function restore(Request $request, string $id)
    {
        $animal = Animal::onlyTrashed()->findOrFail($id);

        if(!Auth::user()->admin) {
            abort(401);
        }

        $validated = $request->validate([
            'enclosure_id' => 'required|integer|exists:enclosures,id',
            'id' => ''
        ]);

        $enclosure = Enclosure::findOrFail($validated['enclosure_id']);

        if ($enclosure->animals()->count() > 0) {
            if ($enclosure->animals()->first()->is_predator && !$animal->is_predator) {
                return redirect()->back()->withInput()->withErrors(['enclosure_id' => 'Enclosure cannot accept non-predator animals!']);
            }
            else if (!$enclosure->animals()->first()->is_predator && $animal->is_predator) {
                return redirect()->back()->withInput()->withErrors(['enclosure_id' => 'Enclosure cannot accept predator animals!']);
            }
        }

        if ($enclosure->animals()->count() >= $enclosure->limit) {
            return redirect()->back()->withInput()->withErrors(['enclosure_id' => 'No space left in the enclosure!']);
        }

        $animal->restore();
        $animal->update($validated);

        return redirect()->route('enclosures.show', ['enclosure' => $enclosure->id]);
    }
}
