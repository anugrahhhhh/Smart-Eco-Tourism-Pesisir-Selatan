@extends('layouts.stakeholder')

@section('title', 'Conservation Activities')

@section('content')
<!-- Page Header -->
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="bi bi-leaf me-2"></i>Aktivitas Konservasi</h1>
        <p>Pantau program konservasi dan upaya pelestarian alam</p>
    </div>
    <a href="{{ route('stakeholder.conservation.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle me-2"></i>Aktivitas Baru
    </a>
</div>

<!-- Activities List -->
<section class="py-4">
    <div class="container">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Destinasi</th>
                                <th>Tanggal Mulai</th>
                                <th>Relawan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activities as $activity)
                                <tr>
                                    <td><strong>{{ $activity->title }}</strong></td>
                                    <td>
                                        <span class="badge bg-light text-dark">{{ ucfirst($activity->category) }}</span>
                                    </td>
                                    <td>{{ $activity->destination?->name ?? 'No Destination' }}</td>
                                    <td>{{ $activity->start_date->format('d M Y') }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $activity->volunteers_count }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $activity->status == 'planned' ? 'secondary' : ($activity->status == 'in_progress' ? 'warning' : 'success') }}">
                                            {{ ucfirst(str_replace('_', ' ', $activity->status)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('stakeholder.conservation.show', $activity) }}" class="btn btn-outline-primary" title="Lihat">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('stakeholder.conservation.edit', $activity) }}" class="btn btn-outline-warning" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form method="POST" action="{{ route('stakeholder.conservation.destroy', $activity) }}" class="d-inline"
                                                  onsubmit="return confirm('Yakin?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Belum ada aktivitas</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($activities->hasPages())
                    <div class="mt-3 d-flex justify-content-center">
                        {{ $activities->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
