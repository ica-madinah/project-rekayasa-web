@extends('admin.template')

@section('title', 'Data Users')
@section('page-heading', 'Data Users')

@section('content')

<div class="admin-panel">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Data Users</h5>

        <button class="btn btn-primary btn-sm" onclick="tambahUser()">
            Tambah User
        </button>
    </div>

    <div id="pesan"></div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover" id="tabelUsers">

            <thead class="table-light">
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
                @foreach($users as $user)
                <tr id="row-{{ $user->id }}">
                    <td></td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone }}</td>
                    <td>{{ $user->address }}</td>
                    <td>{{ $user->role }}</td>
                    <td>
                        <button class="btn btn-warning btn-sm"
                            onclick="editUser({{ $user->id }})">
                            Edit
                        </button>

                        <button class="btn btn-danger btn-sm"
                            onclick="hapusUser({{ $user->id }})">
                            Delete
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>

</div>


<!-- MODAL FORM USER -->

<div class="modal fade" id="modalUser" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-warning">
                <h5 class="modal-title" id="judulModal">Tambah User</h5>

                <button type="button" class="btn-close"
                    data-bs-dismiss="modal"></button>
            </div>

            <form id="formUser">

                @csrf

                <input type="hidden" id="user_id">

                <div class="modal-body">

                    <div id="errorUser"></div>

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" id="name" name="name"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" id="email" name="email"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" id="password" name="password"
                            class="form-control">
                        <small class="text-muted">
                            Kosongkan jika tidak ingin mengganti password.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" id="phone" name="phone"
                            class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea id="address" name="address"
                            class="form-control"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select id="role" name="role" class="form-select">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-primary"
                        id="btnSimpan">
                        Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection


@push('styles')
<link rel="stylesheet"
    href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

<style>
    #tabelUsers {
        width: 100%;
    }

    #tabelUsers th,
    #tabelUsers td {
        vertical-align: middle;
        font-size: 13px;
    }

    .modal-header {
        background: #ffc107;
    }

    .dataTables_wrapper {
        font-size: 13px;
    }
</style>
@endpush


@push('scripts')

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script>

let mode = 'tambah';
let tabel;

const urlUsers = "{{ url('/admin/users') }}";

const modalUser = new bootstrap.Modal(
    document.getElementById('modalUser')
);


// MENAMPILKAN TABEL

$(document).ready(function() {

    tabel = $('#tabelUsers').DataTable({
        pageLength: 10,
        columnDefs: [
            { targets: [0, 6], orderable: false }
        ],
        drawCallback: function() {
            let info = this.api().page.info();

            this.api().column(0, {page: 'current'})
                .nodes()
                .each(function(cell, i) {
                    cell.innerHTML = info.start + i + 1;
                });
        }
    });

});


// MEMBERSIHKAN FORM

function resetForm() {
    $('#formUser')[0].reset();
    $('#user_id').val('');
    $('#errorUser').html('');
}


// TAMBAH USER

function tambahUser() {

    mode = 'tambah';

    resetForm();

    $('#judulModal').text('Tambah User');
    $('#btnSimpan').text('Simpan');
    $('#password').prop('required', true);

    modalUser.show();
}


// MENAMPILKAN ERROR VALIDASI

function tampilkanError(errors) {

    let html = '<div class="alert alert-danger"><ul class="mb-0">';

    $.each(errors, function(key, value) {
        html += '<li>' + escapeHtml(value[0]) + '</li>';
    });

    html += '</ul></div>';

    $('#errorUser').html(html);
}


// MENYIMPAN DAN UPDATE USER AJAX

$('#formUser').submit(function(e) {

    e.preventDefault();

    let id = $('#user_id').val();

    let url = mode === 'tambah'
        ? urlUsers
        : urlUsers + '/' + id;

    let method = mode === 'tambah' ? 'POST' : 'PUT';

    $('#btnSimpan').prop('disabled', true).text('Menyimpan...');

    $.ajax({

        url: url,
        type: method,
        data: $(this).serialize(),

        headers: {
            'Accept': 'application/json'
        },

        success: function(response) {

            let u = response.user;

            if (mode === 'tambah') {

                let row = tabel.row.add([
                    '',
                    escapeHtml(u.name),
                    escapeHtml(u.email),
                    escapeHtml(u.phone),
                    escapeHtml(u.address),
                    escapeHtml(u.role),
                    tombolAksi(u.id)
                ]).draw(false);

                $(row.node()).attr('id', 'row-' + u.id);

            } else {

                let row = $('#row-' + u.id);

                tabel.row(row).data([
                    '',
                    escapeHtml(u.name),
                    escapeHtml(u.email),
                    escapeHtml(u.phone),
                    escapeHtml(u.address),
                    escapeHtml(u.role),
                    tombolAksi(u.id)
                ]);

                tabel.draw(false);

            }

            modalUser.hide();
            resetForm();

            $('#pesan').html(
                '<div class="alert alert-success alert-dismissible fade show">' +
                escapeHtml(response.message) +
                '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                '</div>'
            );

        },

        error: function(xhr) {

            if (xhr.responseJSON && xhr.responseJSON.errors) {
                tampilkanError(xhr.responseJSON.errors);
            } else {
                alert('Terjadi kesalahan. Periksa koneksi atau server.');
            }

        },

        complete: function() {
            $('#btnSimpan').prop('disabled', false)
                .text(mode === 'tambah' ? 'Simpan' : 'Simpan Perubahan');
        }

    });

});


// TOMBOL EDIT DAN DELETE

function tombolAksi(id) {

    return `
        <button class="btn btn-warning btn-sm"
            onclick="editUser(${id})">Edit</button>

        <button class="btn btn-danger btn-sm"
            onclick="hapusUser(${id})">Delete</button>
    `;

}


// EDIT USER

function editUser(id) {

    mode = 'edit';

    resetForm();

    $.ajax({

        url: urlUsers + '/' + id + '/edit',
        type: 'GET',

        headers: {
            'Accept': 'application/json'
        },

        success: function(response) {

            let u = response.user;

            $('#user_id').val(u.id);
            $('#name').val(u.name);
            $('#email').val(u.email);
            $('#phone').val(u.phone);
            $('#address').val(u.address);
            $('#role').val(u.role);

            $('#password').val('');
            $('#password').prop('required', false);

            $('#judulModal').text('Edit User');
            $('#btnSimpan').text('Simpan Perubahan');

            modalUser.show();

        },

        error: function() {
            alert('Gagal mengambil data user!');
        }

    });

}


// HAPUS USER

function hapusUser(id) {

    if (!confirm('Yakin ingin menghapus user ini?')) {
        return;
    }

    $.ajax({

        url: urlUsers + '/' + id,
        type: 'POST',

        data: {
            _method: 'DELETE',
            _token: $('input[name="_token"]').val()
        },

        headers: {
            'Accept': 'application/json'
        },

        success: function(response) {

            let row = $('#row-' + id);

            tabel.row(row).remove().draw(false);

            $('#pesan').html(
                '<div class="alert alert-success alert-dismissible fade show">' +
                escapeHtml(response.message) +
                '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                '</div>'
            );

        },

        error: function() {
            alert('Gagal menghapus user!');
        }

    });

}


// MENGAMANKAN TEKS

function escapeHtml(value) {

    return $('<div>').text(value == null ? '' : value).html();

}

</script>

@endpush