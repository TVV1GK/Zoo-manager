@extends('layouts.layout')

@section('title', $enclosure->name)

@section('content')
    <div class="d-flex">
        <h1 class="ps-3 me-auto">
            @if($enclosure->animals()->count() > 0 && $enclosure->animals()->first()->is_predator)
                <div class="mx-1" style="display: inline-block; background-color: var(--bs-danger); padding: 0.375rem 0.75rem; color: white; border-radius: 0.25rem">
                    <i class="fa-solid fa-triangle-exclamation fa-fw fa-xl"></i>
                    <div style="font-size: small; margin-top: 0.5rem">
                        Ragadozó kifutó
                    </div>
                </div>
            @endif
            {{ $enclosure->name }}
        </h1>
        @if (Auth::user()->admin)
            @if($errors->has('delete'))
                <td>
                    <div class="alert alert-danger">
                        {{ $errors->first('delete') }}
                    </div>
                </td>
            @endif
            <td>
                <a href="{{ route('enclosures.edit', ['enclosure' => $enclosure->id]) }}" class="btn btn-primary mx-1" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Szerkesztés">
                    <i class="fa-solid fa-pen-to-square fa-fw fa-xl"></i>
                </a>
            </td>
            <td>
                <form action="{{ route('enclosures.destroy', ['enclosure' => $enclosure->id]) }}" method="post">
                    @csrf
                    @method('delete')
                    <button type="submit" class="btn btn-danger mx-1" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Törlés">
                        <i class="fa-solid fa-trash fa-fw fa-xl"></i>
                    </button>
                </form>
            </td>
        @endif
    </div>
    <hr />
    <h2 class="ps-3" style="font-size: x-large">
        Állatok száma / Limit: {{ $enclosure->animals()->count() }} / {{ $enclosure->limit }}
    </h2>
    <hr />
    <h2 class="ps-3" style="font-size: x-large">
        Állatok
    </h2>

    <div class="table-responsive">
        <table class="table align-middle table-hover">
            <thead class="text-center table-light">
                <tr>
                    <th style="width: 25%">
                        Kép
                    </th>
                    <th style="width: 25%">
                        Név
                    </th>
                    <th style="width: 25%">
                        Faj
                    </th>
                    <th style="width: 25%">
                        Születési idő
                    </th>
                    @if (Auth::user()->admin)
                        <th></th>
                        <th></th>
                        <th></th>
                    @endif
                </tr>
            </thead>

            <tbody class="text-center">
                @php
                    $timezone = new \DateTime(null)->getTimezone();
                @endphp
                @foreach ($enclosure->animals()->orderByRaw('UPPER(species) ASC')->orderBy('born_at')->get() as $animal)
                    @php
                        $born_at = \Carbon\Carbon::createFromTimestamp($animal->born_at, $timezone)->format('Y-m-d H:i:s');
                    @endphp
                    <tr>
                        <td>
                            @if ($animal->imagename)
                                <img src="{{ Storage::url('public/' . $animal->imagename_hash) }}" alt="{{ $animal->imagename }}" class="img-fluid" style="max-width: 100px; max-height: 100px;">
                            @else
                                <img src="{{ asset('storage/animals/placeholder.jpg') }}" alt="default" class="img-fluid" style="max-width: 100px; max-height: 100px;">
                            @endif
                        </td>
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
                                {{ $born_at }}
                            </div>
                        </td>
                        @if (Auth::user()->admin)
                            <td>
                                <a href="{{ route('animals.edit', ['animal' => $animal->id]) }}" class="btn btn-primary mx-1" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Szerkesztés">
                                    <i class="fa-solid fa-pen-to-square fa-fw fa-xl"></i>
                                </a>
                            </td>
                            <td>
                                <form action="{{ route('animals.destroy', ['animal' => $animal->id]) }}" method="post">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="btn btn-warning mx-1" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Archiválás">
                                        <i class="fa-solid fa-box-archive fa-fw fa-xl"></i>
                                    </button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
