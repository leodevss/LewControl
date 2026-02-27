@extends('layouts.app')

@section('title', 'Clientes')

@section('content')
<style>
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.25rem;
    }
    .page-header h2 {
        font-size: 1.25rem;
        font-weight: 800;
        letter-spacing: -0.4px;
        color: var(--text-primary);
        margin: 0;
    }
    .page-header-sub {
        font-size: 0.75rem;
        color: var(--text-tertiary);
        margin-top: 2px;
    }
    .search-box {
        position: relative;
        width: 260px;
    }
    .search-box input {
        padding-left: 2.2rem;
        height: 36px;
    }
    .search-box i {
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-tertiary);
        font-size: 0.85rem;
    }
    .client-name {
        font-weight: 600;
        font-size: 0.82rem;
        color: var(--text-primary);
    }
    .client-email {
        font-size: 0.7rem;
        color: var(--text-tertiary);
    }
    .client-city {
        font-size: 0.8rem;
        color: var(--text-secondary);
    }
    .client-cnpj {
        font-size: 0.75rem;
        color: var(--text-tertiary);
        font-family: 'SFMono-Regular', Consolas, monospace;
    }
    .table-count {
        font-size: 0.72rem;
        color: var(--text-tertiary);
        font-weight: 500;
    }
    .action-btn {
        width: 30px; height: 30px;
        border-radius: 8px;
        border: 1px solid var(--border);
        background: var(--surface);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--text-secondary);
        transition: var(--transition);
        font-size: 0.8rem;
        cursor: pointer;
        text-decoration: none;
    }
    .action-btn:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-subtle); }
    .action-btn.danger:hover { border-color: #ef4444; color: #ef4444; background: rgba(239,68,68,0.08); }
    .empty-table {
        padding: 3rem 1.5rem;
        text-align: center;
    }
    .empty-table .empty-icon {
        width: 56px; height: 56px;
        border-radius: 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        background: var(--bg);
        color: var(--text-tertiary);
        margin-bottom: 1rem;
    }
</style>

{{-- Header --}}
<div class="page-header">
    <div>
        <h2>Clientes</h2>
        <span class="page-header-sub">Orgaos e prefeituras atendidos pelo sistema.</span>
    </div>
    <div class="d-flex align-items-center gap-2">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" class="form-control" placeholder="Buscar cliente..." data-search-table="tblClientes">
        </div>
        <a href="{{ route('clientes.create') }}" class="btn btn-primary btn-sm px-3">
            <i class="bi bi-plus-lg me-1"></i> Novo Cliente
        </a>
    </div>
</div>

{{-- Table Card --}}
<div class="card">
    <div class="card-body p-0">
        <div class="d-flex align-items-center justify-content-between px-4 py-2" style="border-bottom:1px solid var(--border);">
            <span class="table-count"><i class="bi bi-building me-1"></i> <strong id="tblClientes-count">{{ $clientes->total() }}</strong> cliente(s)</span>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0" id="tblClientes">
                <thead>
                    <tr>
                        <th class="ps-4" style="width:50px">#</th>
                        <th>Orgao</th>
                        <th>Cidade</th>
                        <th>Rota</th>
                        <th>CNPJ</th>
                        <th class="text-center" style="width:100px">Empenhos</th>
                        <th class="text-end pe-4" style="width:110px">Acoes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clientes as $cliente)
                        <tr>
                            <td class="ps-4">
                                <span style="font-size:0.72rem;color:var(--text-tertiary);font-weight:600;">{{ $cliente->id }}</span>
                            </td>
                            <td>
                                <div class="client-name">{{ $cliente->nome_orgao }}</div>
                                @if($cliente->email_nf)
                                    <div class="client-email">{{ $cliente->email_nf }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="client-city">
                                    <i class="bi bi-geo-alt me-1" style="font-size:0.7rem;color:var(--text-tertiary);"></i>{{ $cliente->cidade }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-soft-primary">
                                    {{ $cliente->rota->nome ?? '—' }}
                                </span>
                            </td>
                            <td>
                                <span class="client-cnpj">{{ $cliente->cnpj ?? '—' }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-soft-secondary">
                                    {{ $cliente->empenhos_count }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex align-items-center justify-content-end gap-1">
                                    <a href="{{ route('clientes.edit', $cliente) }}" class="action-btn" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('clientes.destroy', $cliente) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn danger" title="Excluir"
                                                data-confirm="O cliente {{ $cliente->nome_orgao }} sera removido permanentemente."
                                                data-confirm-title="Excluir cliente?">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-table">
                                    <div class="empty-icon">
                                        <i class="bi bi-building"></i>
                                    </div>
                                    <h6 style="font-weight:700;font-size:0.85rem;color:var(--text-primary);margin-bottom:4px;">Nenhum cliente cadastrado</h6>
                                    <p style="font-size:0.75rem;color:var(--text-tertiary);margin-bottom:1rem;">Comece cadastrando o primeiro cliente.</p>
                                    <a href="{{ route('clientes.create') }}" class="btn btn-primary btn-sm px-3">
                                        <i class="bi bi-plus-lg me-1"></i> Cadastrar primeiro cliente
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($clientes->hasPages())
        <div style="padding: 0.75rem 1.25rem; border-top: 1px solid var(--border);">
            {{ $clientes->links() }}
        </div>
    @endif
</div>
@endsection
