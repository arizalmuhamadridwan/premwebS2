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
          <div class="table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama</th>
                  <th>Pemilik</th>
                  <th>Alamat</th>
                  <th>Rating</th>
                  <th>Pembina</th>
                  <th>Kab./Kota</th>
                  <th>Kategori UMKM</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($data_umkm as $umkm)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $umkm->nama }}</td>
                  <td>{{ $umkm->pemilik }}</td>
                  <td>{{ $umkm->alamat }}</td>
                  <td>{{ $umkm->rating }}</td>
                  <td>{{ $umkm->nama_pembina }}</td>
                  <td>{{ $umkm->nama_kabkota }}</td>
                  <td>{{ $umkm->nama_kategori_umkm }}</td>
                  <td>
                  <a href="{{ url('umkm/detail/'.$umkm->id)}}"><button class="btn btn-success">Detail</button></a>
                    <a href="{{ url('umkm/edit/'.$umkm->id)}}"><button class="btn btn-warning">Edit</button></a> 
                    <a href="{{ url('umkm/delete/'.$umkm->id)}}"><button class="btn btn-danger">Hapus</button></a></td>
                    
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          <div class="btn-group-vertical">
          <button type="button" class="btn btn-primary btn-block" data-toggle="modal" data-target="#inputModal">Tambah</button>
          <!-- Modal -->
        <div class="modal fade" id="inputModal" tabindex="-1" role="dialog" aria-labelledby="inputModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
              <div class="modal-content">
                  <div class="modal-header">
                      <h5 class="modal-title" id="inputModalLabel">Tambah Daftar UMKM</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                      </button>
                  </div>
                  <div class="modal-body">
                      <form action="{{url('umkm/store')}}" method="POST">
                          {{csrf_field()}}
                          <div class="form-group">
                          <label for="nama">Nama</label>
                          <input type="text" class="form-control"  id="nama" name="nama" required>
                      </div>
                      <div class="form-group">
                          <label for="modal">Modal</label>
                          <input type="text" class="form-control"  id="modal" name="modal" required>
                      </div>
                      <div class="form-group">
                        <label for="pemilik">Pemilik</label>
                        <input type="text" class="form-control"  id="pemilik" name="pemilik" required>
                    </div>
                    <div class="form-group">
                      <label for="alamat">Alamat</label>
                      <input type="text" class="form-control"  id="alamat" name="alamat" required>
                  </div>
                  <div class="form-group">
                          <label for="website">Website</label>
                          <input type="text" class="form-control"  id="website" name="website" required>
                      </div>
                      <div class="form-group">
                          <label for="email">Email</label>
                          <input type="text" class="form-control"  id="email" name="email" required>
                      </div>
                  <div class="form-group">
                    <label for="rating">Rating</label>
                    <input type="text" class="form-control"  id="rating" name="rating" required>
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
                  </div>
              </div>
          </div>
      </div>
          <br>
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