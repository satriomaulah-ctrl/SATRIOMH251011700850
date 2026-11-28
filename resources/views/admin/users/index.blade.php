@extends('layouts.admin')

@section('title', 'Data Users')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Data Users</h3>
    <button type="button" id="btnTambah" class="btn btn-primary">Tambah User</button>
</div>

{{-- Notifikasi (toast) --}}
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100;">
    @if (session('success'))
    <div class="toast align-items-center text-bg-success border-0 notif" role="alert">
        <div class="d-flex">
            <div class="toast-body">&#10003; {{ session('success') }}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    @endif
    @if (session('error'))
    <div class="toast align-items-center text-bg-danger border-0 notif" role="alert">
        <div class="d-flex">
            <div class="toast-body">{{ session('error') }}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    @endif
</div>

<div class="card card-body shadow-sm border-0">
    <table id="tabelUser" class="table table-bordered table-striped align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->phone }}</td>
                <td>{{ $user->address }}</td>
                <td>{{ $user->role }}</td>
                <td>
                    <div class="d-flex gap-1">
                        <button type="button" class="btn btn-warning btn-sm btn-edit"
                            data-id="{{ $user->id }}"
                            data-name="{{ $user->name }}"
                            data-email="{{ $user->email }}"
                            data-phone="{{ $user->phone }}"
                            data-address="{{ $user->address }}"
                            data-role="{{ $user->role }}">Edit</button>

                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                            onsubmit="return confirm('Yakin hapus user ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- Modal Tambah / Edit (dipakai bersama) --}}
<div class="modal fade" id="modalUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="formUser" method="POST" action="{{ route('admin.users.store') }}" class="modal-content">
            @csrf
            <input type="hidden" name="_method" value="PUT" id="inputMethod" disabled>
            <input type="hidden" name="_mode" id="inputMode" value="create">
            <input type="hidden" name="_id" id="inputId" value="">

            <div class="modal-header">
                <h5 class="modal-title" id="judulModal">Tambah User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                @if ($errors->any())
                <div class="alert alert-danger py-2 small">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="mb-3">
                    <label class="form-label" for="fName">Name</label>
                    <input type="text" name="name" id="fName" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="fEmail">Email</label>
                    <input type="email" name="email" id="fEmail" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="fPassword">Password</label>
                    <input type="password" name="password" id="fPassword" class="form-control" minlength="6" autocomplete="new-password">
                    <div class="form-text d-none" id="hintPassword">Kosongkan jika tidak ingin mengubah password.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="fPhone">Phone</label>
                    <input type="text" name="phone" id="fPhone" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="fAddress">Address</label>
                    <textarea name="address" id="fAddress" class="form-control" rows="2"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="fRole">Role</label>
                    <select name="role" id="fRole" class="form-select">
                        <option value="">Pilih Role</option>
                        <option value="admin">Admin</option>
                        <option value="user">User</option>
                    </select>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save changes</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
<script>
    // Tabel
    new DataTable('#tabelUser', {
        columnDefs: [{ orderable: false, targets: [6] }]
    });

    // Elemen form
    const modalUser  = new bootstrap.Modal(document.getElementById('modalUser'));
    const formUser   = document.getElementById('formUser');
    const urlStore   = @json(route('admin.users.store'));
    const urlBase    = @json(url('admin/users'));
    const fields     = ['name', 'email', 'phone', 'address', 'role'];

    // Atur tampilan modal: mode 'create' atau 'edit'
    function aturMode(mode, id) {
        const edit = mode === 'edit';
        document.getElementById('inputMode').value = mode;
        document.getElementById('inputId').value = id ?? '';
        document.getElementById('inputMethod').disabled = !edit;
        formUser.action = edit ? urlBase + '/' + id : urlStore;
        document.getElementById('judulModal').textContent = edit ? 'Edit User' : 'Tambah User';
        document.getElementById('fPassword').required = !edit;
        document.getElementById('hintPassword').classList.toggle('d-none', !edit);
    }

    // Tombol Tambah User
    document.getElementById('btnTambah').addEventListener('click', () => {
        aturMode('create');
        fields.forEach(f => formUser.elements[f].value = '');
        formUser.elements['password'].value = '';
        modalUser.show();
    });

    // Tombol Edit (isi form dari data-* tombol)
    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', () => {
            aturMode('edit', btn.dataset.id);
            fields.forEach(f => formUser.elements[f].value = btn.dataset[f] ?? '');
            formUser.elements['password'].value = '';
            modalUser.show();
        });
    });

    // Tampilkan notifikasi lalu hilang otomatis
    document.querySelectorAll('.notif').forEach(el => new bootstrap.Toast(el, { delay: 3500 }).show());

    // Jika validasi gagal: buka lagi modal dengan isian sebelumnya
    @if ($errors->any())
    (function () {
        const old = @json(old());
        aturMode(old._mode ?? 'create', old._id);
        fields.forEach(f => formUser.elements[f].value = old[f] ?? '');
        modalUser.show();
    })();
    @endif
</script>
@endpush