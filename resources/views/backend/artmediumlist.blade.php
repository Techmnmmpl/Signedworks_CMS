@extends('backend.layouts.main')
@section('main-container')

<main id="main" class="main">
  <div class="row">
    <div class="col-md-6">
        <div class="pagetitle">
          <h1>Art Medium</h1>
          <nav>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="index.html">Home</a></li>
              <li class="breadcrumb-item">Art Medium</li>
            </ol>
          </nav>
        </div><!-- End Page Title -->
    </div>
    <div class="col-md-6"><div class="text-end">
      <a href="{{ url('artmedium') }}"><button type="button" class="btn btn-primary"><i class="bi bi-plus"></i>Add New</button></a>
    </div>
  </div>  


    <section class="section">
      <div class="row">

      <!-- Recent Sales -->
      <div class="col-12">
              <div class="card recent-sales overflow-auto">

                <div class="card-body">
                  <h5 class="card-title">Medium List </h5>

                  <table class="table table-borderless datatable">
                    <thead>
                      <tr>
                        <th scope="col">Medium Id</th>
                        <th scope="col">Medium Name</th>
                        <th scope="col">Description</th>
                        <th scope="col">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($medium as $medium) 
                      <tr>
                        <th scope="row">{{$medium->medium_id}}</th>
                        <td>{{$medium->medium_name}}</td>
                        <td>{{$medium->medium_description}}</td>
                        <td>
                          <a href="{{ url('/artmedium/edit/') }}/{{ $medium->medium_id }}"><span class="badge bg-primary">Edit</span></a>
                          <a href="{{ url('/artmedium/delete/') }}/{{ $medium->medium_id }}"><span class="badge bg-danger">Delete</span></a>
                        </td>
                      </tr>
                      @endforeach
                      
                    </tbody>
                  </table>

                </div>

              </div>
            </div><!-- End Recent Sales -->
      
      </div>
    </section>

</main>
@section('endsection')
