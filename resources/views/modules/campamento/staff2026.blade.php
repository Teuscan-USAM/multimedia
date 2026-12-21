@extends('layouts.main')

@section('titulo', 'STAFF 2026')

@section('contenido')
<main id="main" class="main">
  <div class="pagetitle d-flex justify-content-between align-items-center">
    <div>
      <h1>STAFF 2026</h1>
      <p>Participantes que pertenecen al departamento de iglesia con ID 7.</p>
    </div>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-primary" href="{{ route('campamento.iglesia.pdf') }}" target="_blank">
        <i class="bi bi-file-earmark-pdf"></i> Exportar PDF
      </a>
      <a class="btn btn-outline-secondary" href="{{ route('campamento.index') }}">Volver</a>
    </div>
  </div>

  <section class="section">
    <div class="card">
      <div class="card-body pt-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="card-title mb-0">Personas registradas</h5>
          <span class="badge bg-success">{{ $inscripciones->count() }} registros</span>
        </div>
        <div class="table-responsive">
          <table class="table datatable align-middle">
            <thead>
              <tr>
                <th>Participante</th>
                <th>Edad</th>
                <th>Sexo</th>
                <th>Teléfono</th>
                <th>Iglesia</th>
                <th>Departamento iglesia</th>
                <th>Residencia</th>
                <th>Registro</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              @foreach($inscripciones as $inscripcion)
                <tr>
                  <td><strong>{{ $inscripcion->nombre_completo }}</strong></td>
                  <td>{{ $inscripcion->edad }}</td>
                  <td>{{ $inscripcion->sexo ?: 'No indicado' }}</td>
                  <td>{{ $inscripcion->telefono }}</td>
                  <td>{{ $inscripcion->iglesia ?: 'No indicada' }}</td>
                  <td>{{ $inscripcion->departamentoCatalogo?->nombre ?: 'No indicado' }}</td>
                  <td>
                    {{ $inscripcion->distrito?->municipio?->departamento?->nombre ?? 'No indicado' }} /
                    {{ $inscripcion->distrito?->municipio?->nombre ?? 'No indicado' }} /
                    {{ $inscripcion->distrito?->nombre ?? 'No indicado' }}
                  </td>
                  <td>{{ $inscripcion->created_at?->format('d/m/Y H:i') }}</td>
                  <td>
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('campamento.show', $inscripcion) }}">
                      Ver ficha
                    </a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</main>
@endsection
