@extends('layouts.layout')

@section('title', 'Teendők')

@section('content')
    <h1 class="ps-3" style="text-align: center">
        Állatkerti nyilvántartó rendszer
    </h1>
    <div style="text-align: center">
        Üdvözöljük <span style="font-weight: bold">{{ $name }}!</span> <br>
        Ezen a weboldalon nyomon követheti a kifutók és az állatok állapotát.
    </div>
    <hr />
    <h2 class="ps-3" style="font-size: x-large">
        Gondozott kifutók száma: {{ count($enclosures->get()) }}
    </h2>
    <hr />
    <h2 class="ps-3" style="font-size: x-large">
        Gondozott állatok száma: {{ $animalCount }}
    </h2>
    <hr />
    <h2 class="ps-3" style="font-size: x-large">
        Mai további teendők
    </h2>
    <div class="table-responsive">
        <table class="table align-middle table-hover">
            <thead class="text-center table-light">
                <tr>
                    <th style="width: 50%">
                        Kifutó neve
                    </th>
                    <th style="width: 50%">
                        Etetési idő
                    </th>
                    <th></th>
                    @if (Auth::user()->admin)
                        <th></th>
                        <th></th>
                    @endif
                </tr>
            </thead>
            <tbody class="text-center">
                @php
                    $currentTime = '2000-01-01 ' . now()->format('H:i:s');
                    $counter = 0;
                @endphp

                @foreach ($enclosures->orderBy('feeding_at')->get() as $enclosure)
                    @if (new \DateTime($enclosure->feeding_at) < new \DateTime($currentTime))
                        @php ++$counter; @endphp
                        @continue
                    @endif
                    <tr>
                        <td>
                            <a href="{{ route('enclosures.show', ['enclosure' => $enclosure->id]) }}">
                                {{ $enclosure->name }}
                            </a>
                        </td>
                        <td>
                            <div>
                                {{ $enclosure->feeding_at->format('H:i:s') }}
                            </div>
                        </td>
                        @if (Auth::user()->admin)
                            <td>
                                <a href="{{ route('enclosures.edit', ['enclosure' => $enclosure->id]) }}" class="btn btn-primary mx-1" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Szerkesztés">
                                    <i class="fa-solid fa-pen-to-square fa-fw fa-xl"></i>
                                </a>
                            </td>
                            <td>
                                <form action="{{ route('enclosures.destroy', ['enclosure' => $enclosure->id, 'redirect_page' => 'enclosures.tasks']) }}" method="post">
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
                @if ($counter === $enclosures->count())
                    <tr>
                        <td colspan="2" class="text-center">
                            <div style="font-style:italic">
                                Nincs több teendő a mai napra!
                            </div>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
@endsection
