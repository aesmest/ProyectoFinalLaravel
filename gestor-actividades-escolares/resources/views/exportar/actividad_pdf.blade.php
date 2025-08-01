<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inscritos - {{ $actividad->nombre }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #eee; }
    </style>
</head>
<body>
    <h2>Alumnos inscritos en "{{ $actividad->nombre }}"</h2>
    <p><strong>Día:</strong> {{ $actividad->dia_semana }} | <strong>Horario:</strong> {{ $actividad->horario }}</p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nombre completo</th>
                <th>Curso</th>
                <th>Edad</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($alumnos as $index => $alumno)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $alumno->nombre_completo }}</td>
                    <td>{{ $alumno->curso }}</td>
                    <td>{{ $alumno->edad }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
