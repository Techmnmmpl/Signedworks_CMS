<?php 
  include "header.php";
  include "sidebar.php";
?>

<main id="main" class="main">

    <div class="pagetitle">
      <h1>Lab Sheet</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item">Projects</li>
          <li class="breadcrumb-item active">Lab Sheet</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">

        <div class="card">
            <div class="card-body">
              <h5 class="card-title">CAC Lab Concrete Trails Report</h5>

              <!-- Multi Columns Form -->
              <form class="row g-3">
                <div class="col-md-4">
                  <label for="inputName5" class="form-label">Batch size</label>
                  <input type="text" class="form-control" id="inputName5">
                </div>
                <div class="col-md-4">
                  <label for="inputEmail5" class="form-label">Date</label>
                  <input type="date" class="form-control" id="inputEmail5">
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
                    <option>...</option>
                  </select>
                </div>
                <div class="col-4">
                  <label for="inputAddress2" class="form-label">Fly Ash</label>
                  <input type="text" class="form-control" id="inputAddress2" placeholder="">
                </div>
                <div class="col-md-4">
                  <label for="inputCity" class="form-label">Fly Ash</label>
                  <input type="text" class="form-control" id="inputCity">
                </div>
                
                <div class="col-md-4">
                  <label for="name" class="form-label">GGBs</label>
                  <input type="text" class="form-control" id="name">
                </div>

                <div class="col-md-4">
                  <label for="name" class="form-label">Microsilica / Alcofine</label>
                  <input type="text" class="form-control" id="name">
                </div>

                <div class="col-md-4">
                  <label for="name" class="form-label">W/b,AJb</label>
                  <input type="text" class="form-control" id="name">
                </div>

                <div class="col-md-4">
                  <label for="name" class="form-label">CA I-10mm</label>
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
                  <label for="name" class="form-label">Dosage (__by binder)</label>
                  <input type="text" class="form-control" id="name">
                </div>

                <div class="col-md-4">
                  <label for="name" class="form-label">Slump (mm) / Flow</label>
                  <input type="text" class="form-control" id="name">
                </div>


                <div class="col-12">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="gridCheck">
                    <label class="form-check-label" for="gridCheck">
                      Check me out
                    </label>
                  </div>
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