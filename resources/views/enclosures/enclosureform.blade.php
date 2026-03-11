@extends('layouts.layout')

@section('title', $enclosure->name ?? 'Új kifutó létrehozása')

@section('content')
    <h1 class="ps-3">
        @isset($enclosure)
            {{ $enclosure->name }} szerkesztése
        @else
            Új kifutó létrehozása
        @endisset
    </h1>
    <form method="POST" action="{{ isset($enclosure) ? route('enclosures.update', ['enclosure' => $enclosure->id]) : route('enclosures.store') }}">
        @csrf
        @isset($enclosure)
            @method('PUT')
        @endisset
        <div class="row mb-3">
            <div class="col">
                <label for="name">
                    Kifutó neve
                </label>
                <input
                    type="text"
                    class="form-control @error('name') is-invalid @enderror"
                    placeholder="Kifutó neve"
                    name="name"
                    id="name"
                    value="{{ old('name', isset($enclosure) ? $enclosure->name : '') }}"
                />
                @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div class="col">
                <label for="limit">
                    Kifutó limite
                </label>
                <input
                    type="text"
                    class="form-control @error('limit') is-invalid @enderror"
                    placeholder="Kifutó limite"
                    name="limit"
                    id="limit"
                    value="{{ old('limit', isset($enclosure) ? $enclosure->limit : '') }}"
                />
                @error('limit')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div class="col">
                <label for="time">
                    Etetési idő
                </label>
                <input
                    type="time"
                    class="form-control @error('time') is-invalid @enderror"
                    name="time"
                    id="time"
                    step="1"
                    value="{{ old('time', isset($enclosure) ? $enclosure->feeding_at->format('H:i:s') : '') }}"
                />
                @error('time')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
        @isset ($enclosure)
            <h2>Gondozók</h2>
            <input type="hidden" name="users[]" value="">
            <ul class="list-group @error('users') is-invalid @enderror @error('users.*') is-invalid @enderror">
                @error('users')
                    <div class="invalid-feedback" style="display: block;">
                        {{ $message }}
                    </div>
                @enderror
                @error('users.*')
                    <div class="invalid-feedback" style="display: block;">
                        {{ $message }}
                    </div>
                @enderror
                @foreach ($users as $user)
                    <li class="list-group-item d-flex align-items-center">
                        <div class="me-auto">
                            {{ $user->name }} | <span class="text-secondary">{{ $user->email }}</span>
                        </div>
                        <div class="form-check form-switch pe-3">
                            <input
                                type="checkbox"
                                class="form-check-input"
                                role="switch"
                                name="users[]"
                                value="{{ $user->id }}" {{-- value megadja a user arrayben elfoglalt helyét --}}
                                id="{{ $user->id }}"
                                @checked(is_null(old('users')) ? $enclosure->users->contains($user->id) : in_array($user->id, old('users', [])))
                            />
                        </div>
                    </li>
                @endforeach
            </ul>
        @endisset
        <div class="row">
            <button type="submit" class="btn btn-primary">Mentés</button>
        </div>
    </form>
@endsection
