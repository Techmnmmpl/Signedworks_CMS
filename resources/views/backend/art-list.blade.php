@extends('backend.layouts.main')
@section('main-container')

<main id="main" class="main">
  <div class="row">
    <div class="col-md-6">
        <div class="pagetitle">
          <h1>Upload Art</h1>
          <nav>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="index.html">Home</a></li>
              <li class="breadcrumb-item">upload-art</li>
            </ol>
          </nav>
        </div><!-- End Page Title -->
    </div>
    <div class="col-md-6"><div class="text-end">
      <a href="{{ route('art-upload.create') }}"><button type="button" class="btn btn-primary"><i class="bi bi-plus"></i>Add New</button></a>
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
                        <th scope="col">Art Id</th>
                        <th scope="col">Art Image</th>
                        <th scope="col">Art Name</th>
                        <th scope="col">Category</th>
                        <th scope="col">Price</th>
                        <th scope="col">Status</th>
                        <th scope="col">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($art as $art)  
                      <tr>
                        <th scope="row">{{$art->art_id}}</th>
                        <td><img src="{{ asset('storage/' . $art->main_image) }}" alt="Art Image" style="height:50px; width:50px; object-fit:cover;"></img> </td>
                        <td>{{$art->art_name}}</td> 
                        <td>{{$art->categoryInfo->category_name ?? 'No Category' }}</td>  <!--Accessing category name via relationship -->
                        <td>{{$art->price}}</td>
                        <td>{{$art->status}}</td>
                        <td>
                          <a href="{{ url('/art-upload/edit/') }}/{{ $art->art_id }}"><span class="badge bg-primary">Edit</span></a>
                          <a href="{{ url('/art-upload/delete/') }}/{{ $art->art_id }}"><span class="badge bg-danger">Delete</span></a>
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
