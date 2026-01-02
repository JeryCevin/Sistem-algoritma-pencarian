<!DOCTYPE html>
<html>

<head>
    <title>Particle Swarm Optimization</title>
</head>

<body>
    <h1>Hasil Particle Swarm Optimization</h1>
    <h2>Riwayat Iterasi</h2>
    @if (!empty($history) && is_array($history))
        <table border="1">
            <thead>
                <tr>
                    <th>Iterasi</th>
                    <th>Fitness</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($history as $entry)
                    <tr>
                        <td>{{ $entry['iterasi'] }}</td>
                        <td>
                            @if (is_array($entry['fitness']))
                                {{ implode(', ', $entry['fitness']) }}
                            @else
                                {{ $entry['fitness'] }}
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Tidak ada data riwayat iterasi.</p>
    @endif
    <h2>Hasil Akhir</h2>
    <pre>{{ print_r($hasil, true) }}</pre>
</body>

</html>
