@extends('backend.layouts.main')
@section('main-container')

<main id="main" class="main">
  <div class="row">
    <div class="col-md-6">
        <div class="pagetitle">
          <h1>Art Category</h1>
          <nav>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="index.html">Home</a></li>
              <li class="breadcrumb-item">Art Category</li>
            </ol>
          </nav>
        </div><!-- End Page Title -->
    </div>
    <div class="col-md-6"><div class="text-end">
      <a href="{{ url('artcategory') }}"><button type="button" class="btn btn-primary"><i class="bi bi-plus"></i>Add New</button></a>
    </div>
  </div>  


    <section class="section">
      <div class="row">

      <!-- Recent Sales -->
      <div class="col-12">
              <div class="card recent-sales overflow-auto">

                <div class="card-body">
                  <h5 class="card-title">Category List </h5>

                  <table class="table table-borderless datatable">
                    <thead>
                      <tr>
                        <th scope="col">Category Id</th>
                        <th scope="col">Category Name</th>
                        <th scope="col">Description</th>
                        <th scope="col">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($category as $category) 
                      <tr>
                        <th scope="row">{{$category->category_id}}</th>
                        <td>{{$category->category_name}}</td>
                        <td>{{$category->category_description}}</td>
                        <td>
                          <a href="{{ url('/artcategory/edit/') }}/{{ $category->category_id }}"><span class="badge bg-primary">Edit</span></a>
                          <a href="{{ url('/artcategory/delete/') }}/{{ $category->category_id }}"><span class="badge bg-danger">Delete</span></a>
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
