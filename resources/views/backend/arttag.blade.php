@extends('backend.layouts.main')
@section('main-container')

<main id="main" class="main">

    <div class="pagetitle">
      <h1>{{ $title }}</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item">Art Tag List</li>
          <li class="breadcrumb-item active">Tag</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">

        <div class="card">
            <div class="card-body">
              <h5 class="card-title">Tag Details</h5>

              <!-- Multi Columns Form -->
              <form action="{{ $url }}" method="post" class="row g-3">
                @csrf
                <div class="col-md-6">
                  <label for="yourtag" class="form-label">tag Name</label>
                  <input type="text" name="tag_name" class="form-control" id="yourtag" placeholder="Enter Tag Name" value="{{ $tag->tag_name }}">
                  <div class="invalid-feedback">Please, enter tag name.</div>
                </div>

                <div class="col-md-6">
                  <label for="yourDescription" class="form-label">Description</label>
                  <input type="text" name="tag_description" class="form-control" id="yourDescription" placeholder="Enter Description" value="{{ $tag->tag_description }}">
                  <div class="invalid-feedback">Please, enter Description name.</div>
                </div>
                
                <div class="text-center">
                  <button type="submit" class="btn btn-primary">Submit</button>
                  <button type="reset" class="btn btn-secondary">Reset</button>
                </div>
              </form><!-- End Multi Columns Form -->
              @if ($errors->any())
                  <div class="alert alert-danger">
                      {{ $errors->first() }}
                  </div>
              @endif
            </div>
          </div>

          </div>
        </section>

    </main>
@section('endsection')