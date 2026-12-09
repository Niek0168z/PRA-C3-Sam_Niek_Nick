<x-layouts.base>

<div>
    <h1>Doelpunten per team</h1>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Team</th>
                <th>Doelpunten</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($teams as $team)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $team->name }}</td>
                    <td>{{ $team->goals_scored ?? 0 }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Er zijn nog geen teams.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

</x-layouts.base>
