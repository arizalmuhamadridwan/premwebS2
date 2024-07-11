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
            <h1>Dashboard Kabupaten atau Kota</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              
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
          <h3 class="card-title">Kabupaten atau Kota</h3>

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


      </div>
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama</th>
                  <th>Latitude</th>
                  <th>Longitude</th>
                  <th>Provinsi</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($data_kabkota as $kabkota)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $kabkota->nama }}</td>
                  <td>{{ $kabkota->latitude }}</td>
                  <td>{{ $kabkota->longitude }}</td>
                  <td>{{ $kabkota->nama_provinsi_id }}</td>
                  <td>
                    <a href="{{ url('kabkota/detail/'.$kabkota->id)}}">
                      <button class="btn btn-success"
                      onclick="return confirm('Detail kabkot bernama {{ $kabkota->nama }}')">Detail</button></a>
                    <a href="{{ url('kabkota/edit/'.$kabkota->id)}}"><button class="btn btn-warning">Edit</button></a> 
                    <a href="{{ url('kabkota/delete/'.$kabkota->id)}}">
                      <button class="btn btn-danger"
                      onclick="return confirm('Hapus nama kabkota bernama {{ $kabkota->nama }}')">Hapus</button></a></td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          <div class="table-responsive">
          </div>
          <div class="btn-group-vertical">
          <button type="button" class="btn btn-primary btn-block" data-toggle="modal" data-target="#inputModal">Tambah</button>
          <!-- Modal -->
        <div class="modal fade" id="inputModal" tabindex="-1" role="dialog" aria-labelledby="inputModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
              <div class="modal-content">
                  <div class="modal-header">
                      <h5 class="modal-title" id="inputModalLabel">Tambah Kabupaten atau Kota</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                      </button>
                  </div>
                  <div class="modal-body">
                      <form action="{{url('kabkota/store')}}" method="POST">
                          {{csrf_field()}}
                        <div class="form-group">
                          <label for="nama">Nama</label>
                          <input type="text" class="form-control" id="nama" name="nama" required>
                      </div>
                        <div class="form-group">
                          <label for="latitude">Latitude</label>
                          <input type="text" class="form-control" id="latitude" name="latitude" required>
                      </div>
                      <div class="form-group">
                        <label for="longitude">Longitude</label>
                        <input type="text" class="form-control" id="longitude" name="longitude" required>
                    </div>
                          <div class="form-group">
                              <label for="provinsi_id">Provinsi</label>
                              <select id="select" name="provinsi_id" class="form-control">
                                  @foreach ($provinsis as $provinsi)
                                  <option value="{{$provinsi->id}}">{{$provinsi->nama}}</option>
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