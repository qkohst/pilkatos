@include('layouts.voting.header')
@include('layouts.voting.sidebar')
<div class="content">
    <div class="panel-header bg-primary-gradient">
        <div class="page-inner pb-5">
            <div class="d-flex align-items-center flex-row">
              <div class="avatar avatar-lg">
                <img src="../assets/img/logo/{{ $setting_global->logo }}" alt="Logo" class="avatar-img rounded">
              </div>
              <div class="ml-3">
                <h3 class="text-white fw-bold mb-0">Pemilihan Ketua Osis</h3>
                <h5 class="text-white op-8 mb-0">{{$setting_global->nama_sekolah}}</h5>
                <h5 class="text-white op-7 mb-0">Periode {{$setting_global->periode}}</h5>
              </div>
            </div>
        </div>
    </div>
    <div class="page-inner mt--5">
        <div class="row mt--2">
          @foreach($data_kandidat as $kandidat)
          <div class="col-md-4 pl-md-0">
						<div class="card-pricing2 card-{{$kandidat->getCardClass()}}">
              <div class="pricing-header">
                <img class="card-img-top img-rounded" src="../assets/img/kandidat/{{ $kandidat->foto }}" alt="Image Paslon">
							</div>
              <h3 class="text-dark text-center fw-bold mb-4 mx-4">
                {{ $kandidat->nama }}
              </h3>
              <button title="Lihat Visi Misi" data-class="{{$kandidat->getCardClass()}}" data-nama="{{$kandidat->nama}}" data-visi="{{$kandidat->visi}}" data-misi="{{$kandidat->misi}}" class="btn btn-{{$kandidat->getCardClass()}} btn-border btn-lg w-75 mb-3 btn-visi-misi" data-toggle="modal" data-target="#modalVisiMisi">
                Visi Misi
              </button>
                @if(Auth::user()->is_voted == 1)
                <button class="btn btn-dark btn-lg w-75 fw-bold mb-3 btn-pilih-kandidat" disabled>
                  PILIH KANDIDAT
                </button>
                @else
                <button data-id="{{$kandidat->id}}" class="btn btn-{{$kandidat->getCardClass()}} btn-lg w-75 fw-bold mb-3 btn-pilih-kandidat">
                  PILIH KANDIDAT
                </button>
                @endif
						</div>
					</div>
          @endforeach
        </div>
    </div>
</div>

<!-- Modal Visi Misi -->
<div class="modal fade" id="modalVisiMisi" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Visi Misi
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body py-0">
              <h3 class="nama-paslon mt-3 fw-bold"></h3>
              <div class="alert alert-class mt-3" role="alert">
                  <h3 class="mb-2">Visi</h3>
                  <div class="mb-4 mt-0 visi" style="white-space: pre-line;">
                    
                  </div>
              </div>
              <div class="alert alert-class mt-3" role="alert">
                  <h3 class="mb-2">Misi</h3>
                  <div class="mb-4 mt-0 misi" style="white-space: pre-line;">
                    
                  </div>
              </div>
            </div>
        </div>
    </div>
</div>
<!-- End Modal Visi Misi -->
@include('layouts.voting.footer')