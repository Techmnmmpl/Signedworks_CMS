@extends('backend.layouts.main')
@section('main-container')

<main id="main" class="main">

    <div class="pagetitle">
      <h1>{{ $title }}</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item">Art Category List</li>
          <li class="breadcrumb-item active">Category</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">

        <div class="card">
            <div class="card-body">
              <h5 class="card-title">Category Details</h5>

              <!-- Multi Columns Form -->
              <form action="{{ route ('artcategory.create')}}" method="post" class="row g-3">
                @csrf
                <div class="col-md-6">
                  <label for="yourCategory" class="form-label">Category Name</label>
                  <input type="text" name="category_name" class="form-control" id="yourCategory" placeholder="Enter Category Name" value="{{ $category->category_name }}" required>
                  <div class="invalid-feedback">Please, enter Category name.</div>
                </div>

                <div class="col-md-6">
                  <label for="yourDescription" class="form-label">Description</label>
                  <input type="text" name="description" class="form-control" id="yourDescription" placeholder="Enter Description" value="{{ $category->description }}" required>
                  <div class="invalid-feedback">Please, enter Description name.</div>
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
@section('endsection')