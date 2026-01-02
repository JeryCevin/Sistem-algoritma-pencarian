<!DOCTYPE html>
<html>

<head>
    <title>Genetik Algoritma</title>
</head>

<body>
    <h1>Hasil Genetic Algorithm</h1>
    <h2>Riwayat Evolusi</h2>
    @if (!empty($history) && is_array($history))
        <table border="1">
            <thead>
                <tr>
                    <th>Generasi</th>
                    <th>Fitness</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($history as $entry)
                    <tr>
                        <td>{{ $entry['generasi'] }}</td>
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
        <p>Tidak ada data riwayat evolusi.</p>
    @endif
    <h2>Hasil Akhir</h2>
    <pre>{{ print_r($hasil, true) }}</pre>
</body>

</html>
