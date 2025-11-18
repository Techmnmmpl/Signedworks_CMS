<?php 
  include "header.php";
  include "sidebar.php";
?>

<main id="main" class="main">

    <div class="pagetitle">
      <h1>New Project</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item">Projects</li>
          <li class="breadcrumb-item active">New Project</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">

        <div class="card">
            <div class="card-body">
              <h5 class="card-title">Project Details</h5>

              <!-- Multi Columns Form -->
              <form class="row g-3">
                <div class="col-md-6">
                  <label for="inputName5" class="form-label">Project Id</label>
                  <input type="text" class="form-control" id="inputName5" placeholder="CACTR-W-24-01-2457">
                </div>
                <div class="col-md-6">
                  <label for="inputPassword5" class="form-label">Trial Type</label>
                  <select id="inputState" class="form-select">
                    <option selected>Choose...</option>
                    <option>witness trail</option>
                    <option>lab trial</option>
                    <option>product validation</option>
                  </select>
                </div>
                <div class="col-6">
                  <label for="inputAddress5" class="form-label">Customer Name</label>
                  <input type="text" class="form-control" id="inputAddres5s" placeholder="Livingston Mangf.Co">
                </div>
                <div class="col-6">
                  <label for="inputAddress5" class="form-label">Project Name</label>
                  <input type="text" class="form-control" id="inputAddres5s" placeholder="Kunjurmarg">
                </div>
                
                <div class="text-center">
                  <!--<a href="projects.php"><button type="button" class="btn btn-primary">Submit</button></a>
                  <button type="reset" class="btn btn-secondary">Reset</button>-->
                </div>
              </form><!-- End Multi Columns Form -->

            </div>
          </div>

          </div>
        </section>

        <section class="section">
          <div class="row">

              <div class="card">
                <div class="card-body">
                <h5 class="card-title">Objective Details</h5>

                  <form class="row g-3">
                    <div class="col-md-12">
                      <label for="inputName5" class="form-label">Objective:</label>
                      <input type="text" class="form-control" id="inputAddres5s" placeholder="3 hr5 550mm flow">
                    </div>

                    <div class="col-md-4">
                      <label for="inputPassword5" class="form-label">Mix Ref. No.</label>
                      <input type="text" class="form-control" id="inputPassword5">
                    </div>

                    <div class="col-4">
                      <label for="inputAddress5" class="form-label">Mix Grade</label>
                      <input type="text" class="form-control" id="inputAddres5s" placeholder="">
                    </div>

                    <div class="col-md-4">
                      <label for="inputState" class="form-label">Cement</label>
                      <select id="inputState" class="form-select">
                        <option selected>Choose...</option>
                        <option>Wonder OPC</option>
                      </select>
                    </div>

                    <div class="col-md-4">
                      <label for="name" class="form-label">Cement Quntity</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-4">
                      <label for="inputCity" class="form-label">Fly Ash</label>
                      <select id="inputState" class="form-select">
                        <option selected>Choose...</option>
                        <option>Yes</option>
                        <option>No</option>
                      </select>
                    </div>
                    
                    <div class="col-md-4">
                      <label for="name" class="form-label">GGBS</label>
                      <select id="inputState" class="form-select">
                        <option selected>Choose...</option>
                        <option>Yes</option>
                        <option>No</option>
                      </select>
                    </div>

                    <div class="col-md-4">
                      <label for="name" class="form-label">Microsilica</label>
                      <select id="inputState" class="form-select">
                        <option selected>Choose...</option>
                        <option>Yes</option>
                        <option>No</option>
                      </select>
                    </div>

                    <div class="col-md-4">
                      <label for="name" class="form-label">Alcofine</label>
                      <select id="inputState" class="form-select">
                        <option selected>Choose...</option>
                        <option>Yes</option>
                        <option>No</option>
                      </select>
                    </div>

                    <div class="col-md-4">
                      <label for="name" class="form-label">W/b, A/b</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-4">
                      <label for="name" class="form-label">CA I-10mm</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-4">
                      <label for="name" class="form-label">CA II-20mm</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-4">
                      <label for="name" class="form-label">Natural Sand</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-4">
                      <label for="name" class="form-label">Crushed Sand</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-4">
                      <label for="name" class="form-label">Free Water + Abs.</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-4">
                      <label for="name" class="form-label">Admixture B. No.</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-4">
                      <label for="name" class="form-label">Dosage (1% by binder)</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-4">
                      <label for="name" class="form-label">Admixture B. No.</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-4">
                      <label for="name" class="form-label">Dosage (1% by binder)</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-2"><br>
                      <label for="name" class="form-label">Slump (mm) / Flow</label>
                    </div>
                    <div class="col-md-10">
                      <br><hr>
                    </div>

                    <div class="col-md-3">
                      <label for="name" class="form-label">@ '0'min</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-3">
                      <label for="name" class="form-label">@ 30min</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-3">
                      <label for="name" class="form-label">@ 60min</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-3">
                      <label for="name" class="form-label">@ 90min</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-3">
                      <label for="name" class="form-label">@ 120min</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-3">
                      <label for="name" class="form-label">@ 150min</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-3">
                      <label for="name" class="form-label">@ 180min</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-3">
                      <label for="name" class="form-label">@ 240min</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-3">
                      <label for="name" class="form-label">Air Content</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-3">
                      <label for="name" class="form-label">Wet Density (kg/cu.m)</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-3">
                      <label for="name" class="form-label">Comp. Strength (Mpa)</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-3"> 
                    </div>

                    <div class="col-md-3">
                      <label for="name" class="form-label">1 Day</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-3">
                      <label for="name" class="form-label">3 Day</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-3">
                      <label for="name" class="form-label">7 Day</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-3">
                      <label for="name" class="form-label">28 Day</label>
                      <input type="text" class="form-control" id="name">
                    </div>

                    <div class="col-md-3">
                      <label for="name" class="form-label">Batch Time</label>
                      <input type="time" class="form-control" id="name">
                    </div>

                    <div class="col-md-9">
                      <label for="name" class="form-label">Remark</label>
                      <input type="text" class="form-control" id="name">
                    </div>


                    
                    <div class="text-center">
                      <button type="submit" class="btn btn-primary">Submit</button>
                      <button type="reset" class="btn btn-secondary">Reset</button>
                    </div>
                  </form><!-- End Multi Columns Form -->


                        
                </div>
              </div>
          </div>
        </section>


    </main>
<?php include "footer.php"; ?>