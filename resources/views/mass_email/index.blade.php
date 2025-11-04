<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Enviar Correo Masivo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">

    <div class="card shadow-lg mb-4">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Enviar Correo Masivo</h3>
        </div>
        <div class="card-body">

            {{-- Mensajes --}}
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form action="{{ route('mass_email.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Asunto:</label>
                    <input type="text" name="asunto" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Cuerpo:</label>
                    <textarea name="cuerpo" class="form-control" rows="6" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Archivo adjunto:</label>
                    <input type="file" name="archivo" class="form-control">
                </div>

                <div class="alert alert-info">
                    El correo se enviará a <strong>{{ \App\Models\User::count() }}</strong> usuarios registrados.
                </div>

                <button type="submit" class="btn btn-success">Enviar</button>
            </form>
        </div>
    </div>

    {{-- Historial --}}
    <div class="card shadow-lg">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Historial de correos enviados</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Asunto</th>
                        <th>Destinatarios</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($emails as $email)
                        <tr>
                            <td>{{ $email->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $email->asunto }}</td>
                            <td>{{ $email->destinatarios }}</td>
                            <td>
                                <span class="badge 
                                    @if($email->estado == 'enviado') bg-success 
                                    @elseif($email->estado == 'pendiente') bg-warning 
                                    @else bg-danger @endif">
                                    {{ ucfirst($email->estado) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No hay correos enviados aún</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
