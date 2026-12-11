<x-layouts.base>
<h1>Wedstrijdschema</h1>
@if (session('status'))
    <p>{{ session('status') }}</p>
@endif
@forelse ($rounds as $roundNumber => $round)
    <h2>Ronde {{ $roundNumber }}</h2>
    <table>
        <thead>
            <tr>
                <th>Datum</th>
                <th>Veld</th>
                <th>Wedstrijd</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($round['matches'] as $match)
                <tr>
                    <td>{{ $match->scheduled_at->format('d-m-Y H:i') }}</td>
                    <td>{{ $match->field_number }}</td>
                    <td>{{ $match->matchTeams->pluck('team.name')->join(' - ') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @if ($round['teamsWithBye']->isNotEmpty())
        <p>Vrij: {{ $round['teamsWithBye']->pluck('name')->join(', ') }}</p>
    @endif
@empty
    <p>Er is nog geen wedstrijdschema.</p>
@endforelse
<p><a href="{{ url('/') }}">Home</a></p>
</x-layouts.base>
