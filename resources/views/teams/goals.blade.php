<x-layouts.base title="Doelpunten">
<x-page-title title="Doelpunten per team" subtitle="Het team met de meeste doelpunten staat bovenaan." />
<x-card class="card-no-padding">
    <div class="table-scroll">
        <table class="table">
            <thead>
                <tr>
                    <th class="table-position-column">#</th>
                    <th>Team</th>
                    <th class="text-right">Doelpunten</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($teams as $team)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="table-team-name">{{ $team->name }}</td>
                        <td class="text-right table-points">{{ $team->goals_scored ?? 0 }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="table-empty-message">Er zijn nog geen teams.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-card>
</x-layouts.base>
