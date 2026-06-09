<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Citas - Compufix</title>
    <style>
        body { font-family: Arial, sans-serif; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #1a73e8; padding-bottom: 10px; }
        .header h1 { color: #1a73e8; margin: 0; }
        .info { margin-bottom: 20px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        th, td { border: 1px solid #dddddd; text-align: left; padding: 10px; }
        th { background-color: #1a73e8; color: white; text-transform: uppercase; }
        tr:nth-child(even) { background-color: #f8f9fa; }
        .status { font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Compufix Logistics Record</h1>
        <p>Reporte Oficial de Mantenimientos Programados</p>
    </div>

    <div class="info">
        <p><strong>Cliente:</strong> {{ auth()->user()->name }}</p>
        <p><strong>Correo:</strong> {{ auth()->user()->email }}</p>
        <p><strong>Fecha de Emisión:</strong> {{ date('d/m/Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Servicio</th>
                <th>Equipos</th>
                <th>Fecha Programada</th>
                <th>Técnico Asignado</th> <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($citas as $cita)
            <tr>
                <td>{{ ucfirst($cita->type) }}</td>
                <td>{{ $cita->equipment_count }}x {{ $cita->equipment_type }}</td>
                <td>{{ \Carbon\Carbon::parse($cita->scheduled_date)->format('d/m/Y h:i A') }}</td>
                <td>{{ $cita->technician ? $cita->technician->name : 'Sin asignar' }}</td>
                <td class="status">{{ ucfirst($cita->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>