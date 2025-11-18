@extends('backend.layouts.main')  
@section('main-content')

<main id="main" class="main">

    <div class="pagetitle">
      <h1>Objective</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item">Projects</li>
          <li class="breadcrumb-item active">Objective</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">

        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Project Details</h5>
            <div class="row g-3">
              <div class="col-md-6">
                <label for="inputName5" class="form-label">Project Id:</label>
                <label for="inputName5" class="form-label">#2457</label>
              </div>

              <div class="col-md-6">
                <label for="inputName5" class="form-label">Trial Type:</label>
                <label for="inputName5" class="form-label">Lab Trial</label>
              </div>

              <div class="col-md-6">
                <label for="inputName5" class="form-label">Customer Name:</label>
                <label for="inputName5" class="form-label">Livingston Mangf.Co</label>
              </div>

              <div class="col-md-6">
                <label for="inputName5" class="form-label">Project Name:</label>
                <label for="inputName5" class="form-label">Kunjurmarg</label>
              </div>

            </div>
          </div>
        </div>
      </div>
    </section>
    


    <section class="section">
      <div class="row">

              <div class="card recent-sales overflow-auto">

                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6">
                        <div class="pagetitle"><br>
                          <h5 class="card-title">Objective List </h5>
                        </div><!-- End Page Title -->
                    </div>
                    <div class="col-md-6"><div class="text-end"><br>
                      <a href="objective-add.php"><button type="button" class="btn btn-primary">Add New</button></a>
                    </div>
                  </div>

                  <table class="table">
                    <thead>
                      <tr>
                        <th scope="col">Objective Id</th>
                        <th scope="col">Objective </th>
                        <th scope="col">Date</th>
                        <th scope="col">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>#2457</td>
                        <td>3 hr5 550mm flow</td>
                        <td>21/11/2024</td>
                        <td><a href="objective-add.php"><span class="badge bg-success">View</span></a></td>
                      </tr>
                      <tr>
                        <td>#2457</td>
                        <td>3 hr5 600mm flow</td>
                        <td>21/11/2024</td>
                        <td><a href="objective-add.php"><span class="badge bg-success">View</span></a></td>
                      </tr>
                      
                    </tbody>
                  </table>

                </div>

              </div>
            </div><!-- End Recent Sales -->
      
    </section>
    
    
</main>

@section('endsection')