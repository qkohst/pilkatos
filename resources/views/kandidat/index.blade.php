@include('layouts.main.header')
@include('layouts.main.sidebar')
<div class="content">
    <div class="page-inner">

        <div class="card">
            <div class="card-header px-0 py-0 mx-0 my-0" id="headingFilter">
                <button class="btn btn-block btn-primary text-left" type="button" data-toggle="collapse" data-target="#collapseFilter" aria-expanded="false" aria-controls="collapseFilter">
                    <i class="fa fa-filter"></i> Filter
                </button>
            </div>
            <div id="collapseFilter" class="collapse" aria-labelledby="headingFilter" data-parent="#accordionExample">
                <form id="form-filter">
                    <div class="card-body py-0">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="filter_nomor_urut">Nomor Urut</label>
                                    <input type="number" class="form-control" id="filter_nomor_urut" name="filter_nomor_urut" placeholder="Nomor Urut">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="filter_nama">Nama Paslon</label>
                                    <input type="text" class="form-control" id="filter_nama" name="filter_nama" placeholder="Nama Paslon">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <button class="btn btn-sm btn-default" id="btn-reset" type="button" data-toggle="collapse" data-target="#collapseFilter" aria-expanded="false" aria-controls="collapseFilter">RESET</button>
                        <button class="btn btn-sm btn-primary" type="submit" type="button" data-toggle="collapse" data-target="#collapseFilter" aria-expanded="false" aria-controls="collapseFilter">FILTER</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title">Data {{$title}}</div>
                            <div class="card-tools">
                                <button class="btn btn-primary btn-round btn-sm" data-toggle="modal" data-target="#modalAddData">
                                    <i class="fa fa-plus mr-1"></i>
                                    TAMBAH
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="table-data" class="datatable display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th style="width: 10%;">Aksi</th>
                                        <th>Nomor Urut</th>
                                        <th>Nama Paslon</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!--  -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Add -->
<div class="modal fade" id="modalAddData" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Tambah {{$title}}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body py-0">
                <form id="form-add">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="nomor_urut">Nomor Urut</label>
                                <input type="number" class="form-control no-spasi uppercase required" id="nomor_urut" name="nomor_urut">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group pt-0">
                                <label for="foto">Foto Paslon</label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input required" name="foto" id="customFile" accept="image/*">
                                    <label class="custom-file-label" for="customFile">Pilih file</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group pt-0">
                                <label for="nama_paslon">Nama Paslon</label>
                                <input type="text" class="form-control first-uppercase required" id="nama_paslon" name="nama_paslon">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group pt-0">
                                <label for="visi">Visi</label>
                                <textarea class="form-control first-uppercase required" id="visi" name="visi" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group pt-0">
                                <label for="misi">Misi</label>
                                <textarea class="form-control first-uppercase required" id="misi" name="misi" rows="5"></textarea>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">BATAL</button>
                <button type="button" id="btn-save" class="btn btn-primary btn-sm">SIMPAN</button>
            </div>
        </div>
    </div>
</div>
<!-- End Modal Add -->

<!-- Modal Edit -->
<div class="modal fade" id="modalEditData" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Edit {{$title}}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body py-0">
                <form id="form-edit">
                    <div class="row">
                        <input type="hidden" name="kandidat_id">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="nomor_urut">Nomor Urut</label>
                                <input type="number" class="form-control no-spasi uppercase required" id="nomor_urut" name="nomor_urut">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group pt-0">
                                <label for="foto">Foto Paslon</label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" name="foto" id="customFile" accept="image/*">
                                    <label class="custom-file-label" for="customFile" name="label-foto"></label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group pt-0">
                                <label for="nama_paslon">Nama Paslon</label>
                                <input type="text" class="form-control first-uppercase required" id="nama_paslon" name="nama_paslon">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group pt-0">
                                <label for="visi">Visi</label>
                                <textarea class="form-control first-uppercase required" id="visi" name="visi" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group pt-0">
                                <label for="misi">Misi</label>
                                <textarea class="form-control first-uppercase required" id="misi" name="misi" rows="5"></textarea>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">BATAL</button>
                <button type="button" id="btn-update" class="btn btn-primary btn-sm">SIMPAN</button>
            </div>
        </div>
    </div>
</div>
<!-- End Modal Edit -->

@include('layouts.main.footer')