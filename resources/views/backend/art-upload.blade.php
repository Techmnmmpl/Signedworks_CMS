@extends('backend.layouts.main')
@section('main-container')

<main id="main" class="main">

    <div class="pagetitle">
      <h1>{{ $title }}</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item">Art List</li>
          <li class="breadcrumb-item active">New Art</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">

        <div class="card">
            <div class="card-body">
              <h5 class="card-title">Art Details</h5>

              <!-- Multi Columns Form -->
              <form action="{{ $url }}" method="post" enctype="multipart/form-data" class="row g-3">
                @csrf
                <div class="col-md-6">
                  <label for="yourName" class="form-label">Art Name</label>
                  <input type="text" name="art_name" class="form-control" id="yourName" placeholder="Enter Art Name" value="{{ $art->art_name }}" required>
                  <div class="invalid-feedback">Please, enter art name.</div>
                </div>

                <div class="col-md-6">
                  <label for="inputCategory" class="form-label">Art Category</label>
                  <select name="category" class="form-select">
                    @foreach($categories as $cat)
                      <option value="{{ $cat->category_id }}"
                          {{ isset($art) && $art->category == $cat->category_id ? 'selected' : '' }}>
                          {{ $cat->category_name }}
                      </option>
                    @endforeach
                  </select>

                </div>

                <div class="col-4">
                  <label for="inputPrice" class="form-label">Price</label>
                  <input type="text" name="price" class="form-control" id="inputPrice" value="{{ $art->price }}" placeholder="Enter Price">
                </div>
                <div class="col-4">
                  <label for="inputHeight" class="form-label">Height (inches)</label>
                  <input type="text" name="height" class="form-control" id="inputHeight" value="{{ $art->height }}" placeholder="Enter Height">
                </div>

                <div class="col-4">
                  <label for="inputWidth" class="form-label">Width (inches)</label>
                  <input type="text" name="width" class="form-control" id="inputWidth" value="{{ $art->width }}" placeholder="Enter Width">
                </div>

                <div class="col-4">
                  <label for="inputWidth" class="form-label">Art Image</label>
                  <input type="file" name="main_image" class="form-control" id="inputWidth" >
                    @if($art && $art->main_image)
                        <img src="{{ asset('storage/'.$art->main_image) }}" alt="Art Image" height="200" width="200" >
                    @else
                        <img src="{{ asset('backend/img/default-image.jpg') }}" alt="Default Art Image" height="200" width="200">
                    @endif
                </div>
                
                <div class="text-center">
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href="{{ route('artcategory'); }}"><button type="reset" class="btn btn-secondary">Reset</button></
                  </div>
              </form><!-- End Multi Columns Form -->

            </div>
          </div>

          </div>
        </section>

    </main>
@section('endsection')