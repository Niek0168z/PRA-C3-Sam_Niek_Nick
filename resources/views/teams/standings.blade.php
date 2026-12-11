<x-layouts.base>

<div>
    <h1>Ranglijst</h1>

    <table>
        <thead>
            <tr>
                <th>Positie</th>
                <th>Team</th>
                <th>Gespeeld</th>
                <th>Gewonnen</th>
                <th>Gelijk</th>
                <th>Verloren</th>
                <th>Voor</th>
                <th>Tegen</th>
                <th>Doelsaldo</th>
                <th>Punten</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($standings as $standing)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $standing['team']->name }}</td>
                    <td>{{ $standing['played'] }}</td>
                    <td>{{ $standing['won'] }}</td>
                    <td>{{ $standing['drawn'] }}</td>
                    <td>{{ $standing['lost'] }}</td>
                    <td>{{ $standing['goals_for'] }}</td>
                    <td>{{ $standing['goals_against'] }}</td>
                    <td>{{ $standing['goals_for'] - $standing['goals_against'] }}</td>
                    <td>{{ $standing['points'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10">Er zijn nog geen teams.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p><a href="{{ url('/') }}">Home</a></p>
</div>

</x-layouts.base>
