@extends('admin.layouts.admin')

@section('title', __('Licencias'))

@section('page-header')
    <div class="page-header">
        <div class="page-header-row">
            <h1 class="page-title">{{ __('Licencias') }}</h1>
            <a class="btn btn-primary" href="{{ route('admin.licenses.create') }}">
                <x-icon name="plus" /> {{ __('Nueva licencia') }}
            </a>
        </div>
        <p class="page-subtitle">{{ __('Administra las licencias de herramientas por tiempo (3, 6 o 12 meses).') }}</p>
    </div>
@endsection

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Resumen --}}
    <div class="row col-4" style="margin-bottom:16px">
        <x-stat :label="__('Activas')" icon="shield" tone="green">{{ $summary['active'] }}</x-stat>
        <x-stat :label="__('Por vencer (30 días)')" icon="clock" tone="yellow">{{ $summary['expiring'] }}</x-stat>
        <x-stat :label="__('Expiradas')" icon="user-off" tone="red">{{ $summary['expired'] }}</x-stat>
        <x-stat :label="__('Total')" icon="star" tone="blue">{{ $summary['total'] }}</x-stat>
    </div>

    {{-- Filtros --}}
    <div class="card" style="margin-bottom:16px">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.licenses.index') }}" class="row col-3">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ __('Buscar por clave o usuario…') }}" class="form-control">
                <select name="status" class="form-control">
                    <option value="">{{ __('Todos los estados') }}</option>
                    <option value="active"   @selected(request('status') === 'active')>{{ __('Activas') }}</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>{{ __('Inactivas') }}</option>
                    <option value="expired"  @selected(request('status') === 'expired')>{{ __('Expiradas') }}</option>
                    <option value="revoked"  @selected(request('status') === 'revoked')>{{ __('Revocadas') }}</option>
                </select>
                <div>
                    <button type="submit" class="btn btn-outline">{{ __('Filtrar') }}</button>
                    <a href="{{ route('admin.licenses.index') }}" class="btn btn-ghost">{{ __('Limpiar') }}</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabla --}}
    <section class="card">
        <div class="card-header">
            <h2 class="card-title">{{ __('Licencias') }}</h2>
        </div>
        <div class="table-responsive" tabindex="0">
            <table class="table">
                <thead>
                <tr>
                    <th>{{ __('Usuario') }}</th>
                    <th>{{ __('Clave') }}</th>
                    <th>{{ __('Estado') }}</th>
                    <th>{{ __('Expira') }}</th>
                    <th>{{ __('Creada') }}</th>
                    <th><span class="visually-hidden">{{ __('Acciones') }}</span></th>
                </tr>
                </thead>
                <tbody>
                @forelse($licenses as $license)
                    @php
                        $expired = $license->expires_at && $license->expires_at->isPast();
                        $expiringSoon = ! $expired && $license->expires_at && $license->expires_at->diffInDays(now()) <= 30;
                        $user = $license->user;
                    @endphp
                    <tr>
                        <td>
                            @if($user)
                                <a href="{{ route('admin.users.show', $user) }}">{{ $user->name }}</a>
                                <small class="muted" style="display:block">{{ $user->email }}</small>
                            @else
                                <span class="muted">–</span>
                            @endif
                        </td>
                        <td><code>{{ $license->key }}</code></td>
                        <td>
                            @if($license->status === 'active' && ! $expired)
                                <span class="chip chip-strong">{{ __('Activa') }}</span>
                            @elseif($license->status === 'inactive')
                                <span class="chip">{{ __('Inactiva') }}</span>
                            @elseif($expired || $license->status === 'expired')
                                <span class="chip" style="color:#c9402b;border-color:rgba(229,83,61,.35)">{{ __('Expirada') }}</span>
                            @elseif($license->status === 'revoked')
                                <span class="chip">{{ __('Revocada') }}</span>
                            @else
                                <span class="chip">{{ $license->status }}</span>
                            @endif
                        </td>
                        <td>
                            @if($license->expires_at)
                                <time datetime="{{ $license->expires_at->toIso8601String() }}"
                                      title="{{ $license->expires_at->isoFormat('LLL') }}">
                                    {{ $license->expires_at->format('Y-m-d') }}
                                </time>
                                <small class="muted" style="display:block">
                                    {{ $expired ? __('hace :t', ['t' => $license->expires_at->diffForHumans()]) : $license->expires_at->diffForHumans() }}
                                </small>
                                @if($expiringSoon)
                                    <span class="chip" style="color:#b97a0e;border-color:rgba(224,160,48,.35)">{{ __('Por vencer') }}</span>
                                @endif
                            @else
                                <span class="muted">{{ __('Sin expiración') }}</span>
                            @endif
                        </td>
                        <td>
                            <time datetime="{{ $license->created_at->toIso8601String() }}" title="{{ $license->created_at->isoFormat('LLL') }}">
                                {{ $license->created_at->diffForHumans() }}
                            </time>
                        </td>
                        <td>
                            <div class="row-actions" style="display:flex;gap:6px;flex-wrap:wrap">
                                <form method="POST" action="{{ route('admin.licenses.renew', $license) }}">
                                    @csrf
                                    <select name="months" class="form-control" style="width:auto;display:inline-block">
                                        <option value="3">3m</option>
                                        <option value="6">6m</option>
                                        <option value="12">12m</option>
                                    </select>
                                    <button type="submit" class="btn btn-outline btn-sm">{{ __('Renovar') }}</button>
                                </form>
                                <a class="btn btn-ghost btn-sm" href="{{ route('admin.licenses.edit', $license) }}">{{ __('Editar') }}</a>
                                @if($license->status === 'active')
                                    <form method="POST" action="{{ route('admin.licenses.revoke', $license) }}"
                                          onsubmit="return confirm('{{ __('¿Revocar esta licencia?') }}')">
                                        @csrf
                                        <button type="submit" class="btn btn-ghost btn-sm">{{ __('Revocar') }}</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('admin.licenses.destroy', $license) }}"
                                      onsubmit="return confirm('{{ __('¿Eliminar definitivamente?') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-ghost btn-sm" style="color:#c9402b">{{ __('Eliminar') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="6">{{ __('No hay licencias.') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $licenses->links() }}
    </section>
@endsection