@extends('layouts.stakeholder')

@section('title', 'Tourism Events')

@section('content')
<!-- Page Header -->
<div class="page-header d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="bi bi-calendar-event me-2"></i>Event Wisata</h1>
        <p>Kelola event dan program wisata Anda</p>
    </div>
    <a href="{{ route('stakeholder.events.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Tambah Event
    </a>
</div>

<!-- Events List -->
<section class="py-4">
    <div class="container">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Destinasi</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Peserta</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($events as $event)
                                <tr>
                                    <td><strong>{{ $event->title }}</strong></td>
                                    <td>{{ $event->destination?->name ?? 'No Destination' }}</td>
                                    <td>
                                        {{ $event->start_date->format('d M Y') }}<br>
                                        <small class="text-muted">{{ $event->start_date->format('H:i') }} - {{ $event->end_date->format('H:i') }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $event->status == 'planning' ? 'info' : ($event->status == 'ongoing' ? 'warning' : ($event->status == 'completed' ? 'success' : 'danger')) }}">
                                            {{ ucfirst($event->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark">{{ $event->actual_participants }} / {{ $event->expected_participants ?? '?' }}</span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('stakeholder.events.show', $event) }}" class="btn btn-outline-primary" title="Lihat">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('stakeholder.events.edit', $event) }}" class="btn btn-outline-warning" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form method="POST" action="{{ route('stakeholder.events.destroy', $event) }}" class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus?')">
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
                                    <td colspan="6" class="text-center text-muted py-4">Belum ada event</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($events->hasPages())
                    <div class="mt-3 d-flex justify-content-center">
                        {{ $events->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
