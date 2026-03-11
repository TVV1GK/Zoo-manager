@extends('layouts.layout')

@section('title', $animal->name ?? 'Új állat létrehozása')

@section('content')
    <h1 class="ps-3">
        @isset($animal)
            {{ $animal->name }} szerkesztése
            @php
                $born_at = \Carbon\Carbon::createFromTimestamp($animal->born_at, new \DateTime(null)->getTimezone());
            @endphp
        @else
            Új állat létrehozása
        @endisset
    </h1>
    <form enctype="multipart/form-data" method="POST" action="{{ isset($animal) ? route('animals.update', ['animal' => $animal->id]) : route('animals.store') }}">
        @csrf
        @isset($animal)
            @method('PUT')
        @endisset
        <input type="hidden" name="is_first" value="false" />
        <div class="row mb-3">
            <div class="col">
                <label for="name">
                    Név
                </label>
                <input
                    type="text"
                    class="form-control @error('name') is-invalid @enderror"
                    placeholder="Név"
                    name="name"
                    id="name"
                    value="{{ old('name', isset($animal) ? $animal->name : '') }}"
                />
                @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div class="col">
                <label for="species">
                    Faj
                </label>
                <input
                    type="text"
                    class="form-control @error('species') is-invalid @enderror"
                    placeholder="Faj"
                    name="species"
                    id="species"
                    value="{{ old('species', isset($animal) ? $animal->species : '') }}"
                />
                @error('species')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div class="col">
                <label for="is_predator">
                    Ragadozó?
                </label>
                <input
                    type='checkbox'
                    class="form-check-input @error('is_predator') is-invalid @enderror"
                    name="is_predator"
                    id="is_predator"
                    @checked(old('is_first', "true") == "true" ? (isset($animal) ? $animal->is_predator : false) : (old('is_predator', false)))
                />
                @error('is_predator')
                    <div class="invalid-feedback" style="display: inline-block">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
        <h2>
            Születési idő
        </h2>
        <div class="row mb-3">
            <div class="col">
                <label for="date">
                    Születési dátum
                </label>
                <input
                    type="date"
                    class="form-control @error('date') is-invalid @enderror"
                    name="date"
                    id="date"
                    value="{{ old('date', isset($animal) ? $born_at->format('Y-m-d') : '') }}"
                />
                @error('date')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div class="col">
                <label for="time">
                    Születési idő
                </label>
                <input
                    type="time"
                    class="form-control @error('time') is-invalid @enderror"
                    name="time"
                    id="time"
                    step="1"
                    @php
                        if (old('time')) {
                            $dateTime = DateTime::createFromFormat('Y-m-d H:i:s', old('time'));
                            if ($dateTime == false) {
                                $time = '';
                            } else {
                                $time = $dateTime->format('H:i:s');
                            }
                        } else {
                            if (old('is_first', "true") == "true") {
                                $time = isset($animal) ? $born_at->format('H:i:s') : '';
                            } else {
                                $time = '';
                            }
                        }
                    @endphp
                    value="{{ $time }}"
                />
                @error('time')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
        <h2>Kifutó</h2>
        <div class="mb-3">
            <select name="enclosure_id" class="form-select @error('enclosure_id') is-invalid @enderror">
                <option value="">Válassz kifutót...</option>
                @foreach ($enclosures as $enclosure)
                    <option
                        value="{{ $enclosure->id }}"
                        @selected(old('enclosure_id', isset($animal) ? $animal->enclosure_id : '') == $enclosure->id)
                    >
                        {{ $enclosure->name }}: {{ $enclosure->animals()->count() }} / {{ $enclosure->limit }} ({{ $enclosure->animals()->count() > 0 ? ($enclosure->animals()->first()->is_predator ? 'ragadozó' : 'növényevő') : 'üres' }})
                    </option>
                @endforeach
            </select>
            @error('enclosure_id')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="mb-3">
            <div class="col">
                <label for="file">
                    Kép feltöltése
                </label>
                <input type="file" class="form-control" id="file" name="file">
                @error('file')
                    <div class="invalid-feedback" style="display: inline-block">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
        <div class="row">
            <button type="submit" class="btn btn-primary">Mentés</button>
        </div>
    </form>
@endsection
