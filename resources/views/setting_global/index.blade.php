@include('layouts.main.header')
@include('layouts.main.sidebar')
<div class="content">
    <div class="page-inner">
        <div class="card">
            <div class="card-header">
                <div class="card-head-row">
                    <div class="card-title">{{$title}}</div>
                    <div class="card-tools">
                        <button class="btn btn-danger btn-round btn-sm btn-reset-data">
                            <i class="fa fa-undo mr-1"></i>
                            RESET DATA
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form id="form-add">
                    <div class="form-group row">
                        <label for="nama_sekolah" class="col-sm-3 col-form-label">Nama Sekolah</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control uppercase required" id="nama_sekolah" name="nama_sekolah" value="{{$setting_global->nama_sekolah}}">
                        </div>
                        <label for="logo" class="col-sm-3 col-form-label">Logo Sekolah</label>
                        <div class="col-sm-3">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" name="logo" id="customFile" accept="image/*">
                                <label class="custom-file-label" for="customFile">{{$setting_global->logo}}</label>
                            </div>
                        </div>
                        <label for="periode" class="col-sm-3 col-form-label">Periode</label>
                        <div class="col-sm-3">
                            <input type="text" class="form-control uppercase required" id="periode" name="periode" value="{{$setting_global->periode}}">
                        </div>
                        <label for="waktu_pemilihan_mulai" class="col-sm-3 col-form-label">Waktu Pemilihan Dimulai</label>
                        <div class="col-sm-3">
                            <input type="datetime-local" class="form-control required" id="waktu_pemilihan_mulai" name="waktu_pemilihan_mulai" value="{{$setting_global->waktu_pemilihan_mulai}}">
                        </div>
                        <label for="waktu_pemilihan_selesai" class="col-sm-3 col-form-label">Waktu Pemilihan Selesai</label>
                        <div class="col-sm-3">
                            <input type="datetime-local" class="form-control required" id="waktu_pemilihan_selesai" name="waktu_pemilihan_selesai" value="{{$setting_global->waktu_pemilihan_selesai}}">
                        </div>
                    </div>
                </form>
            </div>
            <div class="card-footer">
                <button type="button" id="btn-save" class="btn btn-primary btn-sm float-right">SIMPAN</button>
            </div>
        </div>
    </div>
</div>

@include('layouts.main.footer')