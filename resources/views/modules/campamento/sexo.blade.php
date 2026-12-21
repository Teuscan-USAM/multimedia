@extends('layouts.main')

@section('titulo', $titulo)

@section('contenido')
<main id="main" class="main">
  <div class="pagetitle d-flex justify-content-between align-items-center">
    <div>
      <h1>{{ $titulo }}</h1>
      <p>Participantes inscritos en el campamento.</p>
    </div>
    <a class="btn btn-outline-secondary" href="{{ route('campamento.index') }}">Volver</a>
  </div>

  <section class="section">
    <div class="card">
      <div class="card-body pt-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="card-title mb-0">Personas registradas</h5>
          <span class="badge {{ $titulo === 'Mujeres' ? 'bg-danger' : 'bg-info' }}">
            {{ $inscripciones->count() }} registros
          </span>
        </div>
        <div class="table-responsive">
          <table class="table datatable align-middle">
            <thead>
              <tr>
                <th>Participante</th>
                <th>Edad</th>
                <th>Teléfono</th>
                <th>Distrito</th>
                <th>Iglesia</th>
                <th>Departamento iglesia</th>
                <th>Registro</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              @foreach($inscripciones as $inscripcion)
                <tr>
                  <td><strong>{{ $inscripcion->nombre_completo }}</strong></td>
                  <td>{{ $inscripcion->edad }}</td>
                  <td>{{ $inscripcion->telefono }}</td>
                  <td>{{ $inscripcion->distrito?->nombre ?? 'No indicado' }}</td>
                  <td>{{ $inscripcion->iglesia ?: 'No indicada' }}</td>
                  <td>{{ $inscripcion->departamentoCatalogo?->nombre ?: 'No indicado' }}</td>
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
