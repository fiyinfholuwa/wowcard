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
              <li class="breadcrumb-item f-w-400 active">Blog Create</li>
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
            <div class="row">
            <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <h4>Blog</h4>
                  </div>
                  <div class="card-body">
                    <div class="card-wrapper border rounded-3">
                      <form class="row g-3" action="{{route('blogcreate')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        @if (session('status'))
                            <div class="badge badge-success text-center">
                                <h2 class="text-white">{{ session('status') }}</h2>
                            </div>
                        @endif
                        <div class="col-md-12">
                          <label class="form-label" for="inputEmail4">Title</label>
                          <input class="form-control" id="inputEmail4" required name="subject" type="text" placeholder="Enter Title">
                        </div>
                        <div class="col-md-12">
                          <label class="form-label" for="inputEmail4">Content</label>
                          <textarea id="myTextarea" class="form-control" name="body"></textarea>
                        </div>

                          <div class="form-group">
                              <select class="form-control" name="category" id="validationCustom02"  required>
                                  <option disabled selected >Select Category</option>
                                  @if(count($categories) > 0)
                                      @foreach($categories as $category)
                                          <option value="{{$category->id}}">{{$category->name}}</option>
                                      @endforeach
                                  @else
                                      <option disabled>No Category</option>
                                  @endif
                              </select>
                          </div>

                        <div class="col-md-12">
                          <label class="form-label">Feature Image</label>
                          <input class="form-control" name="image" type="file">
                        </div>
                        <div class="col-md-12">
                          <label class="form-label">Status</label>
                          <select required name="status" class="form-control">
                            <option value="">Select Option</option>
                            <option value="active">Active</option>
                            <option value="archived">Archived</option>
                          </select>
                        </div>
                        <div class="col-12">
                          <button class="btn btn-primary" type="submit">Save</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>

            </div>
          </div>
          <!-- Container-fluid Ends-->
        </div>
      </div>
    </div>
@endsection
