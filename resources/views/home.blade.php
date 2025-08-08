<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Trains</title>
</head>
<body>
    
    <h1>TRAINS</h1>
    
    <table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Azienda</th>
            <th>Stazione Partenza</th>
            <th>Stazione Arrivo</th>
            <th>Orario Partenza</th>
            <th>Orario Arrivo</th>
            <th>Codice Treno</th>
            <th>Carrozze</th>
            <th>In Orario</th>
            <th>Cancellato</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($trains as $train)

        <tr>
            <td>{{ $train->azienda }}</td>
            <td>{{ $train->Stazione_di_partenza }}</td>
            <td>{{ $train->Stazione_di_arrivo }}</td>
            <td>{{ $train->Orario_di_partenza }}</td>
            <td>{{ $train->Orario_di_arrivo }}</td>
            <td>{{ $train->Codice_Treno }}</td>
            <td>{{ $train->Totale_Carrozze }}</td>
            {{-- <td>{{ $train->In_orario }}</td> --}}
            <td>
                @if ($train->In_orario)
                    <pre>Sì</pre>
                @else
                    <pre>No</pre>                   
                @endif
            </td>
            <td>
                @if ($train->Cancellato)
                    <pre>Sì</pre>
                @else
                    <pre>No</pre>                   
                @endif
            </td>
        </tr>
        
        @endforeach
    </tbody>
</body>
</html>