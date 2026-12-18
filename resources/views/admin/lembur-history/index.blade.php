@extends('admin.layouts.app')

@section('title', 'Riwayat Lembur')

@section('styles')
<style>
    .page-header { margin-bottom: 32px; }
    .page-title { font-size: 32px; font-weight: bold; color: #1f2937; margin-bottom: 8px; }
    .page-subtitle { font-size: 16px; color: #6b7280; }
    .filter-card {
        background: white;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        margin-bottom: 24px;
    }
    .filter-form {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        align-items: end;
    }
    .form-group { display: flex; flex-direction: column; }
    .form-label { font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px; }
    .form-input, .form-select {
        padding: 10px 14px;
        font-size: 14px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        outline: none;
    }
    .form-input:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }
    .btn-filter {
        padding: 10px 20px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        justify-content: center;
    }
    .btn-export {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        background: #059669;
        color: white;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
    }
    .btn-export:hover { background: #047857; color: white; }
    .export-bar {
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid #e5e7eb;
    }
    .table-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        overflow: visible;
    }
    .table-wrapper { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; }
    thead { background: #f9fafb; }
    th {
        padding: 16px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
        background: #f9fafb;
    }
    td {
        padding: 16px;
        font-size: 14px;
        color: #374151;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: top;
    }
    tbody tr:hover { background: #f9fafb; }
    .empty-cell { text-align: center; color: #9ca3af; padding: 40px 16px; }
    .badge-time {
        display: inline-block;
        background: #eef2ff;
        color: #4338ca;
        font-weight: 600;
        border-radius: 999px;
        padding: 4px 10px;
        font-size: 13px;
        white-space: nowrap;
    }
    .table-meta {
        padding: 12px 20px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 13px;
        color: #6b7280;
        background: #fafafa;
    }
    .pagination-wrapper {
        padding: 16px 20px;
        border-top: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .pagination-info {
        font-size: 13px;
        color: #6b7280;
    }
    .pagination {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .pagination-link {
        min-width: 36px;
        height: 36px;
        padding: 0 10px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        color: #374151;
        background: #ffffff;
        font-size: 13px;
        font-weight: 600;
    }
    .pagination-link:hover {
        background: #f3f4f6;
        border-color: #9ca3af;
        color: #111827;
    }
    .pagination-link.active {
        background: #4f46e5;
        color: #ffffff;
        border-color: #4f46e5;
    }
    .pagination-link.disabled {
        color: #9ca3af;
        background: #f9fafb;
        border-color: #e5e7eb;
        pointer-events: none;
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Riwayat Lembur</h1>
    <p class="page-subtitle">Rekap lembur per karyawan (hanya lihat)</p>
</div>

<div class="filter-card">
    <form method="GET" action="{{ route('admin.lembur-history.index') }}" class="filter-form">
        <div class="form-group">
            <label class="form-label" for="user_id">Karyawan</label>
            <select id="user_id" name="user_id" class="form-select">
                <option value="">Semua karyawan</option>
                @foreach($employees as $employee)
                    <option value="{{ $employee->id }}" {{ (string) request('user_id') === (string) $employee->id ? 'selected' : '' }}>
                        {{ $employee->name }}{{ $employee->nip ? ' (' . $employee->nip . ')' : '' }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label class="form-label" for="year">Tahun</label>
            <select id="year" name="year" class="form-select">
                @foreach($availableYears as $y)
                    <option value="{{ $y }}" {{ (int)$year === (int)$y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label class="form-label" for="month">Bulan</label>
            <select id="month" name="month" class="form-select">
                <option value="">Semua</option>
                @foreach($monthNames as $m => $label)
                    <option value="{{ $m }}" {{ (int)$month === (int)$m ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label class="form-label" for="search">Cari nama / NIP</label>
            <input type="text" id="search" name="search" class="form-input" value="{{ request('search') }}" placeholder="Cari...">
        </div>
        <div class="form-group">
            <button type="submit" class="btn-filter">
                <i class="fas fa-search"></i>
                <span>Filter</span>
            </button>
        </div>
    </form>
    <div class="export-bar">
        <a href="{{ route('admin.lembur-history.export', request()->query()) }}" class="btn-export">
            <i class="fas fa-file-excel"></i>
            <span>Export Excel</span>
        </a>
    </div>
</div>

<div class="table-card">
    <div class="table-meta">
        Menampilkan
        <strong>{{ $overtimes->firstItem() ?? 0 }}</strong>
        –
        <strong>{{ $overtimes->lastItem() ?? 0 }}</strong>
        dari
        <strong>{{ $overtimes->total() }}</strong>
        data
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Hari</th>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Lokasi</th>
                    <th>Jenis Lembur</th>
                    <th>Jam</th>
                    <th>Durasi</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($overtimes as $item)
                    <tr>
                        <td>{{ $item->overtime_date?->locale('id')->isoFormat('D MMM YYYY') ?? '-' }}</td>
                        <td>{{ $item->overtime_date?->locale('id')->isoFormat('dddd') ?? '-' }}</td>
                        <td style="font-weight:600;">{{ $item->user->nip ?? '-' }}</td>
                        <td>{{ $item->user->name ?? 'User tidak ditemukan' }}</td>
                        <td>{{ $item->work_type ?: '-' }}</td>
                        <td>{{ $item->scheduleTypeLabel() }}</td>
                        <td>
                            <span class="badge-time">
                                {{ $item->start_time ? \Carbon\Carbon::parse($item->start_time)->format('H:i') : '--:--' }}
                                –
                                {{ $item->end_time ? \Carbon\Carbon::parse($item->end_time)->format('H:i') : '--:--' }}
                            </span>
                        </td>
                        <td>{{ $item->durationLabel() }}</td>
                        <td>{{ $item->notes ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="empty-cell">Belum ada data lembur untuk filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($overtimes->hasPages())
        <div class="pagination-wrapper">
            <div class="pagination-info">
                Halaman {{ $overtimes->currentPage() }} dari {{ $overtimes->lastPage() }}
            </div>
            <div class="pagination">
                @if($overtimes->onFirstPage())
                    <span class="pagination-link disabled"><i class="fas fa-chevron-left"></i></span>
                @else
                    <a class="pagination-link" href="{{ $overtimes->previousPageUrl() }}"><i class="fas fa-chevron-left"></i></a>
                @endif

                @php
                    $start = max(1, $overtimes->currentPage() - 2);
                    $end = min($overtimes->lastPage(), $overtimes->currentPage() + 2);
                @endphp

                @for($page = $start; $page <= $end; $page++)
                    <a href="{{ $overtimes->url($page) }}" class="pagination-link {{ $page === $overtimes->currentPage() ? 'active' : '' }}">
                        {{ $page }}
                    </a>
                @endfor

                @if($overtimes->hasMorePages())
                    <a class="pagination-link" href="{{ $overtimes->nextPageUrl() }}"><i class="fas fa-chevron-right"></i></a>
                @else
                    <span class="pagination-link disabled"><i class="fas fa-chevron-right"></i></span>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
