@extends('admin.template')

@section('title', 'Data Project')
@section('page-heading', 'Data Project')

@section('content')

<div class="admin-panel">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="h5 fw-bold mb-1">Daftar Project</h2>
            <p class="text-muted mb-0">
                Semua data di halaman ini terhubung dengan halaman Project website.
            </p>
        </div>

        <div class="d-flex gap-2">
            {{-- DOWNLOAD PDF --}}
            <a href="{{ route('admin.projects.pdf') }}"
               class="btn btn-danger">
                <i class="bi bi-file-pdf"></i> Download PDF
            </a>

            {{-- TAMBAH PROJECT --}}
            <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
                + Tambah Project
            </a>
        </div>
    </div>

    {{-- Show Entries dan Search --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">

        <form method="GET" action="{{ route('admin.projects.index') }}"
              class="d-flex align-items-center gap-2">

            <span>Show</span>

            <select name="entries" class="form-select form-select-sm"
                    style="width: 75px;"
                    onchange="this.form.submit()">

                @foreach ([10, 25, 50, 100] as $jumlah)
                    <option value="{{ $jumlah }}"
                        {{ request('entries', 10) == $jumlah ? 'selected' : '' }}>
                        {{ $jumlah }}
                    </option>
                @endforeach

            </select>

            <span>entries</span>

            <input type="hidden" name="search" value="{{ $search }}">
        </form>

        {{-- Search --}}
        <form method="GET" action="{{ route('admin.projects.index') }}"
              class="d-flex align-items-center gap-2">

            <label for="search">Search:</label>

            <input type="search"
                   id="search"
                   name="search"
                   class="form-control form-control-sm"
                   style="width: 180px;"
                   value="{{ $search }}"
                   placeholder="Cari project...">

            <input type="hidden" name="entries"
                   value="{{ request('entries', 10) }}">

            <button class="btn btn-sm btn-primary" type="submit">
                Cari
            </button>

        </form>
    </div>

    {{-- Tabel Project --}}
    <div class="table-responsive">

        <table class="table table-bordered table-hover align-middle mb-0">

            <thead class="table-light">
                <tr>
                    <th class="text-center" style="width:60px">No</th>
                    <th style="width:110px">Image</th>
                    <th style="min-width:170px">Title</th>
                    <th style="min-width:150px">Teknologi</th>
                    <th style="min-width:240px">Description</th>
                    <th style="width:130px">Status</th>
                    <th style="width:150px">Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($projects as $project)

                    <tr>

                        <td class="text-center">
                            {{ $projects->firstItem() + $loop->index }}
                        </td>

                        <td>
                            @if ($project->image)

                                <img class="project-thumb"
                                     src="{{ str_starts_with($project->image, 'projects/')
                                        ? asset('storage/' . $project->image)
                                        : asset('img/' . $project->image) }}"
                                     alt="{{ $project->title }}">

                            @else

                                <span class="text-muted small">Tidak ada foto</span>

                            @endif
                        </td>

                        <td class="fw-semibold">{{ $project->title }}</td>

                        <td>{{ $project->teknologi }}</td>

                        <td>
                            {{ \Illuminate\Support\Str::limit($project->description, 130) }}
                        </td>

                        <td>
                            @if ($project->status == 'selesai')

                                <span class="badge bg-success">Selesai</span>

                            @elseif ($project->status == 'proses')

                                <span class="badge bg-warning text-dark">Proses</span>

                            @elseif ($project->status == 'rencana')

                                <span class="badge bg-info text-dark">Rencana</span>

                            @else

                                <span class="badge bg-secondary">
                                    {{ $project->status }}
                                </span>

                            @endif
                        </td>

                        <td>
                            <div class="d-flex flex-wrap gap-1">

                                <a href="{{ route('admin.projects.edit', $project) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.projects.destroy', $project) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus project ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Hapus
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            Belum ada data project yang cocok.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Informasi dan Pagination --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">

        <small class="text-muted">
            Menampilkan {{ $projects->firstItem() ?? 0 }}
            sampai {{ $projects->lastItem() ?? 0 }}
            dari {{ $projects->total() }} project
        </small>

        {{ $projects->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection