@extends('layouts.layout')

@section('title', 'Kifutók')

@section('content')
    <div class="d-flex">
        <h1 class="ps-3 me-auto">
            Kifutók
        </h1>
        @if (Auth::user()->admin)
            <a href="{{ route('enclosures.create') }}" class="btn btn-success mx-1" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Létrehozás">
                <i class="fa-solid fa-plus fa-fw fa-xl"></i>
            </a>
        @endif
    </div>
    <div class="table-responsive">
        <table class="table align-middle table-hover">
            <thead class="text-center table-light">
                <tr>
                    <th style="width: 50%">
                        Kifutó neve
                    </th>
                    <th style="width: 50%">
                        Állatok száma / Limit
                    </th>
                    <th></th>
                    @if (Auth::user()->admin)
                    <th></th>
                    <th></th>
                    @endif
                </tr>
            </thead>
            <tbody class="text-center">
                @foreach ($enclosures as $enclosure)
                    <tr>
                        <td>
                            <a href="{{ route('enclosures.show', ['enclosure' => $enclosure->id]) }}">
                                {{ $enclosure->name }}
                            </a>
                        </td>
                        <td>
                            <div>
                                {{ $enclosure->animals()->count() }} / {{ $enclosure->limit }}
                            </div>
                        </td>
                        @if (Auth::user()->admin)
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
                        <td>
                            <a href="{{ route('enclosures.show', ['enclosure' => $enclosure->id]) }}" class="btn btn-outline-secondary">
                                <i class="fa-solid fa-angles-right fa-fw"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $enclosures->links() }}
    </div>
@endsection
