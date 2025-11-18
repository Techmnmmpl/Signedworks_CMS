@extends('backend.layouts.main')
@section('main-container')

<main id="main" class="main">
  <div class="row">
    <div class="col-md-6">
        <div class="pagetitle">
          <h1>Projects</h1>
          <nav>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="index.html">Home</a></li>
              <li class="breadcrumb-item">Projects</li>
            </ol>
          </nav>
        </div><!-- End Page Title -->
    </div>
    <div class="col-md-6"><div class="text-end">
      <a href="project-add.php"><button type="button" class="btn btn-primary"><i class="bi bi-plus"></i>Add New</button></a>
    </div>
  </div>  


    <section class="section">
      <div class="row">

      <!-- Recent Sales -->
      <div class="col-12">
              <div class="card recent-sales overflow-auto">

               

                <div class="card-body">
                  <h5 class="card-title">Project List </h5>

                  <table class="table table-borderless datatable">
                    <thead>
                      <tr>
                        <th scope="col">Project Id</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Project Name</th>
                        <th scope="col">Date</th>
                        <th scope="col">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <th scope="row">#2457</th>
                        <td>Livingston Mangf.Co</td>
                        <td>Kunjurmarg</td>
                        <td>21/11/2024</td>
                        <td><a href="{{ url('/objective') }}"><span class="badge bg-success">View</span></a></td>
                      </tr>
                      <tr>
                        <th scope="row">#2457</th>
                        <td>Livingston Mangf.Co</td>
                        <td>Kunjurmarg</td>
                        <td>21/11/2024</td>
                        <td><a href="objective.php"><span class="badge bg-success">View</span></a></td>
                      </tr>
                      <tr>
                        <th scope="row">#2457</th>
                        <td>Livingston Mangf.Co</td>
                        <td>Kunjurmarg</td>
                        <td>21/11/2024</td>
                        <td><a href="objective.php"><span class="badge bg-success">View</span></a></td>
                      </tr>
                    </tbody>
                  </table>

                </div>

              </div>
            </div><!-- End Recent Sales -->
      

      </div>
    </section>

</main>
@section('endsection')