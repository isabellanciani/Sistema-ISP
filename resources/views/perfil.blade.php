@extends('layouts.app')

@section('page_title', 'Mi Perfil')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-8">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm fade-up mb-4" style="background: var(--peppermint); color: var(--text-main); border-radius: 1rem;">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            </div>
        @endif

        <div class="card card-soft border-0 shadow-sm fade-up">
            <div class="card-body p-4 p-lg-5">
                <div class="text-center mb-5">
                    <div class="position-relative d-inline-block mb-3">
                        <div class="brand-logo mx-auto" style="width: 120px; height: 120px; font-size: 4rem;">
                            <i class="bi bi-person"></i>
                        </div>
                        <span class="position-absolute bottom-0 end-0 bg-success border border-white border-3 rounded-circle p-3" title="En línea"></span>
                    </div>
                    <h1 class="h3 fw-bold mb-1 text-break">{{ auth()->user()->name }}</h1>
                    <p class="text-muted text-uppercase fw-bold small opacity-75">{{ auth()->user()->role }}</p>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="p-4 rounded-4 h-100 shadow-sm" style="background: rgba(255, 255, 255, 0.4); border: 1px solid rgba(132, 191, 147, 0.15);">
                            <h6 class="text-uppercase text-muted fw-bold mb-4" style="font-size: 0.75rem; letter-spacing: 0.1em;">Datos de Cuenta</h6>
                            <div class="mb-3 d-flex flex-column border-bottom pb-2" style="border-color: rgba(132, 191, 147, 0.1) !important;">
                                <span class="text-muted small">Nombre</span>
                                <span class="fw-bold text-break">{{ auth()->user()->name }}</span>
                            </div>
                            <div class="mb-3 d-flex flex-column border-bottom pb-2" style="border-color: rgba(132, 191, 147, 0.1) !important;">
                                <span class="text-muted small">Correo Electrónico</span>
                                <span class="fw-bold text-break">{{ auth()->user()->email }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">Rol</span>
                                <span class="badge badge-isp-active">{{ auth()->user()->role }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-4 rounded-4 h-100 shadow-sm" style="background: rgba(255, 255, 255, 0.4); border: 1px solid rgba(132, 191, 147, 0.15);">
                            <h6 class="text-uppercase text-muted fw-bold mb-4" style="font-size: 0.75rem; letter-spacing: 0.1em;">Cambiar Contraseña</h6>
                            <form action="{{ route('perfil.password.update') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label class="form-label small">Contraseña Actual</label>
                                    <input type="password" name="current_password" class="form-control form-control-sm @error('current_password') is-invalid @enderror" required>
                                    @error('current_password') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small">Nueva Contraseña</label>
                                    <input type="password" name="password" class="form-control form-control-sm @error('password') is-invalid @enderror" required>
                                    @error('password') <div class="invalid-feedback-isp">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small">Confirmar Nueva</label>
                                    <input type="password" name="password_confirmation" class="form-control form-control-sm" required>
                                </div>
                                <button type="submit" class="btn btn-isp btn-sm w-100">Actualizar Clave</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="mt-5 pt-4 border-top d-flex justify-content-center">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger px-5 py-2 rounded-3 fw-bold border-2 d-flex align-items-center gap-2">
                            <i class="bi bi-power"></i> Cerrar Sesión
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
