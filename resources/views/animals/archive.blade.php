@extends('layouts.layout')

@section('title', 'Archivált állatok')

@section('content')
    <div class="d-flex">
        <h1 class="ps-3 me-auto">
            Archivált állatok
        </h1>
    </div>

    <div class="table-responsive">
        <table class="table align-middle table-hover">
            <thead class="text-center table-light">
                <tr>
                    <th style="width: 21%">
                        Név
                    </th>
                    <th style="width: 21%">
                        Faj
                    </th>
                    <th style="width: 21%">
                        Archiválás ideje
                    </th>
                    <th colspan="2" style="width: 37%">
                        Visszaállítás
                    </th>
                </tr>
            </thead>

            <tbody class="text-center">
                @foreach ($animals->orderBy('deleted_at', 'desc')->get() as $animal)
                    <tr>
                        <td>
                            <div>
                                {{ $animal->name }}
                            </div>
                        </td>
                        <td>
                            <div>
                                {{ $animal->species }}
                            </div>
                        </td>
                        <td>
                            <div>
                                {{ $animal->deleted_at }}
                            </div>
                        </td>
                        <form method="POST" action="{{ route('animals.restore', ['animal' => $animal->id]) }}">
                            @csrf
                            <td>
                                <input type="hidden" name="id" value="{{ $animal->id }}">
                                <select name="enclosure_id" class="form-select
                                    @if(old('id') == $animal->id)
                                        @error('enclosure_id')
                                            is-invalid
                                        @enderror
                                    @endif"
                                >
                                    <option value="">Válassz kifutót...</option>
                                    @foreach ($enclosures as $enclosure)
                                        <option
                                            value="{{ $enclosure->id }}"
                                        @if(old('id') == $animal->id)
                                            @selected(old('enclosure_id', '') == $enclosure->id)
                                        @endif
                                        >
                                            {{ $enclosure->name }}: {{ $enclosure->animals()->count() }} / {{ $enclosure->limit }} ({{ $enclosure->animals()->count() > 0 ? ($enclosure->animals()->first()->is_predator ? 'ragadozó' : 'növényevő') : 'üres' }})
                                        </option>
                                    @endforeach
                                </select>
                                @if(old('id') == $animal->id)
                                    @error('enclosure_id')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                @endif
                            </td>
                            <td>
                                <button type="submit" class="btn btn-outline-secondary">
                                    <i class="fa-solid fa-rotate-right fa-fw"></i>
                                </button>
                            </td>
                        </form>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
