@include('layouts.auth.header')
<div class="content">
    <div class="panel-header bg-primary-gradient">
        <div class="page-inner py-5">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
              <div class="d-flex align-items-center flex-row">
                <div class="avatar avatar-lg">
                  <img src="../assets/img/logo/{{ $setting_global->logo }}" alt="Logo" class="avatar-img rounded">
                </div>
                <div class="ml-3">
                  <h3 class="text-white fw-bold mb-0">{{$title}} Pemilihan Ketua Osis</h3>
                  <h5 class="text-white op-8 mb-0">{{$setting_global->nama_sekolah}}</h5>
                  <h5 class="text-white op-7 mb-0">Periode {{$setting_global->periode}}</h5>
                </div>
              </div>
              <div class="ml-md-auto py-2 py-md-0">
                <span class="btn btn-white btn-border btn-round mr-2">Last Update</span>
                <span class="btn btn-secondary btn-round last-update"></span>
              </div>
            </div>
        </div>
    </div>
    <div class="page-inner mt--5">
        <div class="row mt--2">
            <div class="col-md-12">
                <div class="card full-height">
                    <div class="card-body">
                        <div class="card-title">Perolehan Suara</div>
                        <div class="card-category">Rekap perolehan suara setiap kandidat</div>
                        <div class="row mt-4">
                            @foreach($data_kandidat as $kandidat)
                            <div class="col-sm-12 col-md-4">
                                <div class="card card-stats card-{{$kandidat->getCardClass()}} card-round">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-4">
                                                <div class="icon-big text-center">
                                                    <img class="avatar avatar-xl rounded" src="../assets/img/kandidat/{{ $kandidat->foto }}" alt="Image Paslon">
                                                </div>
                                            </div>
                                            <div class="col-8 col-stats">
                                                <div class="numbers">
                                                    <p class="card-category">{{ $kandidat->nama }}</p>
                                                    <h4 class="card-title total-suara-{{$kandidat->id}}">0</h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="card full-height">
                    <div class="card-body">
                        <div class="card-title">Pemilih</div>
                        <div class="card-category">Rekap data pemilih</div>
                        <div class="d-flex flex-wrap justify-content-around pb-2 pt-4">
                            <div class="px-2 pb-2 pb-md-0 text-center">
                                <div id="circles-1"></div>
                                <h6 class="fw-bold mt-3 mb-0">Sudah Memilih</h6>
                            </div>
                            <div class="px-2 pb-2 pb-md-0 text-center">
                                <div id="circles-2"></div>
                                <h6 class="fw-bold mt-3 mb-0">Belum Memilih</h6>
                            </div>
                            <div class="px-2 pb-2 pb-md-0 text-center">
                                <div id="circles-3"></div>
                                <h6 class="fw-bold mt-3 mb-0">Total Pemilih</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('layouts.auth.footer')