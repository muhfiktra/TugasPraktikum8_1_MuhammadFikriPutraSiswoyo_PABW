@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-3">Data Pendaftaran</h3>

    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#pendaftaranModal">
        Tambah Data
    </button>

    <table class="table table-bordered" id="pendaftaran-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Asal Sekolah</th>
                <th>Prodi Tujuan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <!-- Data diisi oleh AJAX -->
        </tbody>
    </table>
</div>

<!-- MODAL FORM -->
<div class="modal fade" id="pendaftaranModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Form Pendaftaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="pendaftaranForm">
                    @csrf
                    <input type="hidden" name="id" id="id">

                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama">
                        <div class="invalid-feedback" id="nama-error"></div>
                    </div>

                    <div class="mb-3">
                        <label>Asal Sekolah</label>
                        <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah">
                        <div class="invalid-feedback" id="asal_sekolah-error"></div>
                    </div>

                    <div class="mb-3">
                        <label>Prodi Tujuan</label>
                        <input type="text" class="form-control" id="prodi_tujuan" name="prodi_tujuan">
                        <div class="invalid-feedback" id="prodi_tujuan-error"></div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button class="btn btn-primary" id="saveBtn">Simpan</button>
            </div>

        </div>
    </div>
</div>
@endsection



@push('scripts')


<script>
$(document).ready(function(){

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

// Load data awal
loadData();

function loadData() {
    $.get("{{ route('pendaftaran.data') }}", function(data){
        let html = '';
        let no = 1;

        if(data.length > 0){
            data.forEach(item => {
                html += `
                <tr>
                    <td>${no++}</td>
                    <td>${item.nama}</td>
                    <td>${item.asal_sekolah}</td>
                    <td>${item.prodi_tujuan}</td>
                    <td>
                        <button class="btn btn-warning btn-sm edit" data-id="${item.id}">Edit</button>
                        <button class="btn btn-danger btn-sm delete" data-id="${item.id}">Hapus</button>
                    </td>
                </tr>`;
            });
        } else {
            html = `<tr><td colspan="5" class="text-center">Data kosong</td></tr>`;
        }

        $('#pendaftaran-table tbody').html(html);
    });
}

// SIMPAN DATA
$('#saveBtn').click(function(e){
    e.preventDefault();

    $('.invalid-feedback').text('');
    $('.form-control').removeClass('is-invalid');

    $.post("{{ route('pendaftaran.store') }}", $('#pendaftaranForm').serialize())
    .done(function(){
        $('#pendaftaranModal').modal('hide');
        $('#pendaftaranForm')[0].reset();
        loadData();
    })
    .fail(function(xhr){
        if(xhr.status === 422){
            let errors = xhr.responseJSON.errors;
            $.each(errors, function(key, value){
                $('#' + key).addClass('is-invalid');
                $('#' + key + '-error').text(value[0]);
            });
        }
    });
});

// EDIT DATA
$(document).on('click','.edit', function(){
    let id = $(this).data('id');

    $.get("{{ route('pendaftaran.index') }}/" + id + "/edit", function(data){
        $('#id').val(data.id);
        $('#nama').val(data.nama);
        $('#asal_sekolah').val(data.asal_sekolah);
        $('#prodi_tujuan').val(data.prodi_tujuan);
        $('#pendaftaranModal').modal('show');
    });
});

// HAPUS DATA
$(document).on('click','.delete', function(){
    let id = $(this).data('id');

    if(confirm('Yakin hapus data?')){
        $.ajax({
            url: "{{ route('pendaftaran.index') }}/" + id,
            type: 'DELETE',
            success: function(){
                loadData();
            }
        });
    }
});

});
</script>
@endpush
