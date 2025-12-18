@extends('layouts.app')
@section('title', 'Registrar Devolución')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card metric-card">
            <div class="card-body">

                <h5 class="mb-4">
                    <i class="bi bi-arrow-counterclockwise text-danger"></i>
                    Registrar Devolución
                </h5>

                <form action="{{ route('devoluciones.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Factura <span class="text-danger">*</span></label>
                        <select name="factura_id" class="form-select" required>
                            <option value="">Seleccione una factura</option>
                            @foreach($facturas as $factura)
                                <option value="{{ $factura->id }}">
                                    {{ $factura->numero_factura }} — S/ {{ number_format($factura->total, 2) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Motivo de la devolución</label>
                        <textarea name="motivo" class="form-control" rows="3" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-custom-primary w-100">
                        Procesar Devolución
                    </button>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection
