<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <title>Piezīmju sinhronizācija un vēsture</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 30px auto; background: #f4f6f9; color: #333; }
        .card { background: #fff; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .stats { display: flex; gap: 20px; background: #e8f4fd; border-left: 5px solid #007bff; }
        .stat-box { flex: 1; }
        input, textarea, select { width: 100%; padding: 8px; margin: 6px 0 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #007bff; color: white; border: none; padding: 10px 16px; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f1f1f1; }
        .alert { background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
    </style>
</head>
<body>

    <h1>Piezīmju lietotne (Vairāku ierīču sinhronizācija)</h1>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <!-- Pierādījums par datu saglabāšanu pēc migrācijas -->
    <div class="card stats">
        <div class="stat-box"><strong>Veco piezīmju skaits (Backup):</strong> {{ $stats['backup_skaits'] }}</div>
        <div class="stat-box"><strong>Migrēto piezīmju skaits:</strong> {{ $stats['migreto_skaits'] }}</div>
        <div class="stat-box"><strong>Vēstures ierakstu skaits:</strong> {{ $stats['vestures_skaits'] }}</div>
    </div>

    <!-- Jaunas piezīmes pievienošana -->
    <div class="card">
        <h3>+ Pievienot jaunu piezīmi</h3>
        <form action="{{ route('piezimes.store') }}" method="POST">
            @csrf
            <label>Ierīce, no kuras pievieno:</label>
            <select name="ierice_id">
                @foreach($ierices as $ierice)
                    <option value="{{ $ierice->id }}">{{ $ierice->ierices_nosaukums }}</option>
                @endforeach
            </select>
            <input type="text" name="virsraksts" placeholder="Virsraksts" required>
            <textarea name="teksts" rows="2" placeholder="Piezīmes teksts..." required></textarea>
            <button type="submit">Saglabāt piezīmi</button>
        </form>
    </div>

    <!-- Esošās piezīmes un to izmaiņu vēsture -->
    @foreach($piezimes as $piezime)
        <div class="card">
            <form action="{{ route('piezimes.update', $piezime->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <strong>Piezīme #{{ $piezime->id }} (Pašreizējā versija: v{{ $piezime->versija }})</strong>
                    <span>Pēdējā ierīce: <b>{{ $piezime->ierice->ierices_nosaukums ?? 'Nav' }}</b></span>
                </div>

                <label>Virsraksts:</label>
                <input type="text" name="virsraksts" value="{{ $piezime->virsraksts }}" required>

                <label>Teksts:</label>
                <textarea name="teksts" rows="2" required>{{ $piezime->teksts }}</textarea>

                <label>Sinhronizēt labojumu no ierīces:</label>
                <select name="ierice_id">
                    @foreach($ierices as $ierice)
                        <option value="{{ $ierice->id }}" {{ $piezime->ierice_id == $ierice->id ? 'selected' : '' }}>
                            {{ $ierice->ierices_nosaukums }}
                        </option>
                    @endforeach
                </select>

                <button type="submit">Saglabāt izmaiņas (Izveidot v{{ $piezime->versija + 1 }})</button>
            </form>

            <h4>Izmaiņu vēsture:</h4>
            <table>
                <thead>
                    <tr>
                        <th>Versija</th>
                        <th>Virsraksts</th>
                        <th>Teksts</th>
                        <th>Ierīce</th>
                        <th>Laiks</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($piezime->vesture as $v)
                        <tr>
                            <td>v{{ $v->versija }}</td>
                            <td>{{ $v->vecais_virsraksts }}</td>
                            <td>{{ $v->vecais_teksts }}</td>
                            <td>{{ $v->ierice->ierices_nosaukums ?? 'Dzēsta ierīce' }}</td>
                            <td>{{ $v->saglabasanas_laiks }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach

</body>
</html>
