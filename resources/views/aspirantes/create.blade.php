@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Registro de Aspirantes</h2>

    <form action="{{ route('aspirantes.store') }}" method="POST">
        @csrf

        {{-- Nombre --}}
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" name="nombre" id="nombre" class="form-control" required>
        </div>

        {{-- Apellido --}}
        <div class="mb-3">
            <label for="apellido" class="form-label">Apellido</label>
            <input type="text" name="apellido" id="apellido" class="form-control" required>
        </div>

        {{-- Correo --}}
        <div class="mb-3">
            <label for="correo" class="form-label">Correo</label>
            <input type="email" name="correo" id="correo" class="form-control" required>
        </div>

        {{-- Teléfono --}}
        <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono</label>
            <input type="text" name="telefono" id="telefono" class="form-control" required>
        </div>

        {{-- Facultad --}}
        <div class="mb-3">
            <label for="facultad" class="form-label">Facultad</label>
            <select name="facultad_id" id="facultad" class="form-control" required>
                <option value="">-- Selecciona una facultad --</option>
                @foreach($facultades as $facultad)
                    <option value="{{ $facultad->idfacu }}">{{ $facultad->nomfac }}</option>
                @endforeach
            </select>
        </div>

        {{-- Carrera --}}
        <div class="mb-3">
            <label for="carrera" class="form-label">Carrera</label>
            <select name="carrera_id" id="carrera" class="form-control" required>
                <option value="">-- Selecciona una carrera --</option>
            </select>
        </div>

        {{-- Botón --}}
        <button type="submit" class="btn btn-primary">Registrar</button>
    </form>
</div>

{{-- Script para cargar carreras dinámicamente --}}
<script>
    document.getElementById('facultad').addEventListener('change', function () {
        let facultadId = this.value;
        let carreraSelect = document.getElementById('carrera');
        carreraSelect.innerHTML = '<option value="">Cargando...</option>';

        if (facultadId) {
            fetch(`/api/facultades/${facultadId}/carreras`)
                .then(response => response.json())
                .then(data => {
                    carreraSelect.innerHTML = '<option value="">-- Selecciona una carrera --</option>';
                    data.forEach(carrera => {
                        let option = document.createElement('option');
                        option.value = carrera.idcar;
                        option.textContent = carrera.namecar;
                        carreraSelect.appendChild(option);
                    });
                });
        } else {
            carreraSelect.innerHTML = '<option value="">-- Selecciona una carrera --</option>';
        }
    });
</script>
@endsection
