@extends('admin.app')
@section('title', 'Dashboard')

@section('main')
    <!-- tap on top starts-->
    <div class="tap-top"><i data-feather="chevrons-up"></i></div>
    <!-- tap on tap ends-->
    <!-- page-wrapper StartMy Currencies-->
    <div class="page-wrapper compact-wrapper" id="pageWrapper">
      <div class="page-header row">
        <div class="header-logo-wrapper col-auto">
          <div class="logo-wrapper"><a href="index.html"><img class="img-fluid for-light" src="../assets/images/logo/logo.png" alt=""/><img class="img-fluid for-dark" src="../assets/images/logo/logo_light.png" alt=""/></a></div>
        </div>
        <div class="col-4 col-xl-4 page-title">
          <h4 class="f-w-700"> Wowcard Admin</h4>
          <nav>
            <ol class="breadcrumb justify-content-sm-start align-items-center mb-0">
              <li class="breadcrumb-item"><a href="index.html"> <i data-feather="home"> </i></a></li>
              <li class="breadcrumb-item f-w-400">Dashboard</li>
              <li class="breadcrumb-item f-w-400 active">Testimonial Create</li>
            </ol>
          </nav>
        </div>
      </div>
      <!-- Page Body Start-->
      <div class="page-body-wrapper">

            @include('admin.include.side')

        <div class="page-body">
          <!-- Container-fluid starts-->
          <div class="container-fluid">
              <div class="row" style="margin:10px">
                  <div class="col-md-8">
                      <div class="card">
                          <div class="card-header">
                              <div class="card-title">Edit Testimonial</div>
                          </div>
                          <div class="card-body">
                              <form action="{{route('testimonial.update', $testimonial->id)}}" method="post" enctype="multipart/form-data">
                                  @csrf
                                  <div class="form-group">
                                      <label for="email2">Testimonial Name</label>
                                      <input type="text" class="form-control" id="email2" value="{{$testimonial->name}}" required name="name" placeholder="Enter Testimonial Name">
                                      <small style="color:red; font-weight:500">
                                          @error('name')
                                          {{$message}}
                                          @enderror
                                      </small>

                                  </div>
                                  <div class="form-group">
                                      <label for="email2">Testimonial Content</label>
                                      <textarea type="text" class="form-control" id="email2"  required name="content" placeholder="Enter Testimonial Content">{{$testimonial->content}}</textarea>
                                      <small style="color:red; font-weight:500">
                                          @error('content')
                                          {{$message}}
                                          @enderror
                                      </small>

                                  </div>
                                  <div class="form-group">
                                      <label for="email2">Testimonial Designation</label>
                                      <input type="text" class="form-control" id="email2" value="{{$testimonial->title}}" required name="title" placeholder="Enter Testimonial Designation">
                                      <small style="color:red; font-weight:500">
                                          @error('title')
                                          {{$message}}
                                          @enderror
                                      </small>

                                  </div>

                                  <div class="form-group">
                                      <label for="email2">Testimonial Status</label>
                                      <select name="status" class="form-control" required>
                                          <option value="">Select Status</option>
                                          <option value="active" {{$testimonial->status == "active" ? "selected" : ""}}>Active</option>
                                          <option value="pending" {{$testimonial->status == "pending" ? "selected" : ""}}>Pending</option>
                                      </select>
                                  </div>


                                  <div class="form-group">
                                      <label for="email2">Testimonial Image</label>
                                      <input type="file" class="form-control" id="email2" accept="image/*"  name="image" >
                                      <img height="60" width="60" src="{{asset($testimonial->image)}}" />
                                      <small style="color:red; font-weight:500">
                                          @error('content')
                                          {{$message}}
                                          @enderror
                                      </small>

                                  </div>

                          </div>
                          <div class="card-action">
                              <button class="btn btn-primary">Update Testimonial</button>

                          </div>
                          </form>
                      </div>

                  </div>

              </div>
          </div>
          <!-- Container-fluid Ends-->
        </div>
      </div>
    </div>
    <style>
        label{
            margin-top:10px;
        }
    </style>
@endsection
