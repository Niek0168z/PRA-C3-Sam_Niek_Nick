@props(['standings', 'highlight' => null])
<div class="table-scroll">
    <table class="table standings-table">
        <thead>
            <tr>
                <th class="table-position-column">#</th>
                <th>Team</th>
                <th class="text-center" title="Gespeeld">Gesp.</th>
                <th class="text-center" title="Gewonnen">W</th>
                <th class="text-center" title="Gelijk">G</th>
                <th class="text-center" title="Verloren">V</th>
                <th class="text-center" title="Doelpunten voor">Voor</th>
                <th class="text-center" title="Doelpunten tegen">Tegen</th>
                <th class="text-center" title="Doelsaldo">+/-</th>
                <th class="text-right">Pnt</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($standings as $standing)
                @php $isMyTeam = $highlight && $standing['team']->id === $highlight; @endphp
                <tr @class(['is-my-team' => $isMyTeam])>
                    <td>
                        <span @class(['position-badge', 'position-badge-top3' => $loop->iteration <= 3])>{{ $loop->iteration }}</span>
                    </td>
                    <td class="table-team-name">{{ $standing['team']->name }}</td>
                    <td class="text-center">{{ $standing['played'] }}</td>
                    <td class="text-center">{{ $standing['won'] }}</td>
                    <td class="text-center">{{ $standing['drawn'] }}</td>
                    <td class="text-center">{{ $standing['lost'] }}</td>
                    <td class="text-center">{{ $standing['goals_for'] }}</td>
                    <td class="text-center">{{ $standing['goals_against'] }}</td>
                    <td class="text-center">{{ $standing['goals_for'] - $standing['goals_against'] }}</td>
                    <td class="text-right table-points">{{ $standing['points'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="table-empty-message">Er zijn nog geen teams.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
