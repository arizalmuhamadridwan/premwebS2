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


      </div>
            <table class="table table-striped">
              <thead>
              <tr>
                  <th>No</th>
                  <th>Nama</th>
                  <th>Modal</th>
                  <th>Pemilik</th>
                  <th>Alamat</th>
                  <th>Website</th>
                  <th>Email</th>
                  <th>Rating</th>
                  <th>Pembina</th>
                  <th>Kab. / Kota</th>
                  <th>Kategori UMKM</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($data_umkm as $umkm)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $umkm->nama }}</td>
                  <td>{{ $umkm->modal }}</td>
                  <td>{{ $umkm->pemilik }}</td>
                  <td>{{ $umkm->alamat }}</td>
                  <td>{{ $umkm->website }}</td>
                  <td>{{ $umkm->email }}</td>
                  <td>{{ $umkm->rating }}</td>
                  <td>{{ $umkm->nama_pembina }}</td>
                  <td>{{ $umkm->nama_kabkota }}</td>
                  <td>{{ $umkm->nama_kategori_umkm }}</td>
                  <td>
                @endforeach
              </tbody>
            </table>
          </div>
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