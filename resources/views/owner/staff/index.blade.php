<x-layout title="Urus Staff">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
        <div>
            <h1 class="h4 mb-1">Urus Staff</h1>
            <p class="text-muted mb-0">Senarai semua akaun staff BEN'S FRY.</p>
        </div>
        <a href="{{ route('owner.staff.create') }}" class="btn btn-accent">+ Tambah Staff</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            @if ($staffList->isEmpty())
                <p class="text-muted mb-0">Belum ada staff. Klik "Tambah Staff" untuk mula.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Staff ID</th>
                                <th>Nama</th>
                                <th>Jawatan</th>
                                <th>No. Telefon</th>
                                <th>Username</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($staffList as $staff)
                                <tr @class(['text-muted' => ! $staff->is_active])>
                                    <td class="text-nowrap">
                                        @if ($staff->staff_code)
                                            <strong>{{ $staff->staff_code }}</strong>
                                        @else
                                            <span class="badge bg-warning text-dark">Belum ditetapkan</span>
                                        @endif
                                    </td>
                                    <td>{{ $staff->name }}</td>
                                    <td>{{ $staff->position ?? '-' }}</td>
                                    <td class="text-nowrap">
                                        @if ($staff->phone)
                                            <a href="tel:{{ $staff->phone }}" class="text-decoration-none">{{ $staff->phone }}</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td><code>{{ $staff->username }}</code></td>
                                    <td>
                                        @if ($staff->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Tidak aktif</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('owner.staff.edit', $staff) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-layout>