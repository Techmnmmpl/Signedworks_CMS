@extends('backend.layouts.main')
@section('main-container')

<main id="main" class="main">
  <div class="row">
    <div class="col-md-6">
        <div class="pagetitle">
          <h1>Artist</h1>
          <nav>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="index.html">Home</a></li>
              <li class="breadcrumb-item">Artist</li>
            </ol>
          </nav>
        </div><!-- End Page Title -->
    </div>
    <div class="col-md-6"><div class="text-end">
      <a href="{{ route('register.store') }}"><button type="button" class="btn btn-primary"><i class="bi bi-plus"></i>Add New</button></a>
    </div>
  </div>

    <section class="section">
      <div class="row">

      <div class="card">
            <div class="card-body">
              <h5 class="card-title">List</h5>

              <!-- Default Table -->
              <table class="table">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th>User Type</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($user as $reg) 
                  <tr>
                    <th scope="row">{{$reg->id}}</th>
                    <td>{{$reg->user_type}}</td>
                    <td>{{$reg->first_name}} {{$reg->last_name}}</td>
                    <td>{{$reg->email}}</td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
              <!-- End Default Table Example -->
            </div>
          </div>
      

      </div>
    </section>

</main>
@section('endsection')