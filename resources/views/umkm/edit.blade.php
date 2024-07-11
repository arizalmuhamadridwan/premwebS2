<!-- Navbar -->
@include('layouts.header');
  <!-- /.navbar -->
  <!-- Main Sidebar Container -->
 @include('layouts.sidebar');
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Dashboard UMKM</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Blank Page</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <!-- Main content -->
    <section class="content">
      <!-- Default box -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">UMKM</h3>

          <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
              <i class="fas fa-minus"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove" title="Remove">
              <i class="fas fa-times"></i>
            </button>
          </div>
        </div>
        <div class="card-body">
                
                @foreach($data_umkm as $umkm)
                <form action="{{url('umkm/update/'.$umkm->id)}}" method="POST">
                          {{csrf_field()}}
                      <div class="form-group">
                          <label for="nama">Nama</label>
                          <input type="text" class="form-control" value="{{ $umkm->nama }}" id="nama" name="nama" required>
                      </div>
                      <div class="form-group">
                          <label for="modal">Modal</label>
                          <input type="text" class="form-control" value="{{ $umkm->modal }}" id="modal" name="modal" required>
                      </div>
                      <div class="form-group">
                        <label for="pemilik">Pemilik</label>
                        <input type="text" class="form-control" value="{{ $umkm->pemilik }}" id="pemilik" name="pemilik" required>
                    </div>
                    <div class="form-group">
                      <label for="alamat">Alamat</label>
                      <input type="text" class="form-control" value="{{ $umkm->alamat }}" id="alamat" name="alamat" required>
                  </div>
                  <div class="form-group">
                          <label for="website">Website</label>
                          <input type="text" class="form-control" value="{{ $umkm->website }}" id="website" name="website" required>
                      </div>
                      <div class="form-group">
                          <label for="email">Email</label>
                          <input type="text" class="form-control" value="{{ $umkm->email }}" id="email" name="email" required>
                      </div>
                  <div class="form-group">
                    <label for="rating">Rating</label>
                    <input type="text" class="form-control" value="{{ $umkm->rating }}" id="rating" name="rating" required>
                </div>
                          <div class="form-group">
                              <label for="pembina_id">Nama Pembina</label>
                              <select id="select" name="pembina_id" class="form-control">
                                  @foreach ($pembinas as $pembina)
                                  <option value="{{$pembina->id}}">{{$pembina->nama}}</option>
                                  @endforeach
                                  </select>                                    
                          </div>
                          <div class="form-group">
                              <label for="kabkota_id">Nama Kabupaten atau Kota</label>
                              <select id="select" name="kabkota_id" class="form-control">
                                  @foreach ($kabkotas as $kabkota)
                                  <option value="{{$kabkota->id}}">{{$kabkota->nama}}</option>
                                  @endforeach
                                  </select>                                    
                          </div>
                          <label for="kategori_umkm_id">Kategori UMKM</label>
                              <select id="select" name="kategori_umkm_id" class="form-control">
                                  @foreach ($kategori_umkms as $kategori_umkm)
                                  <option value="{{$kategori_umkm->id}}">{{$kategori_umkm->nama}}</option>
                                  @endforeach
                                  </select>                                    
                          </div>
                
                          <br>
                          <button type="submit" class="btn btn-primary btn-block" style="box-shadow: 0 8px 15px rgba(247, 147, 29, 0.4);">Simpan</button>
                      </form>
             @endforeach

    </div>
        <!-- /.card-body -->
        <div class="card-footer">
          Footer
        </div>
        <!-- /.card-footer-->
      </div>
      <!-- /.card -->

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  {{-- footer --}}
  @include('layouts.footer');
  {{-- tutup footer --}}