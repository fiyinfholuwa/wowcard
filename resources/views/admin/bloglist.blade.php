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
              <li class="breadcrumb-item f-w-400 active">Blog List</li>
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
            <div class="col-xl-12 col-md-12 proorder-md-4">
                <div class="card">
                  <div class="card-header card-no-border pb-0">
                    <div class="header-top">
                      <h4>Blog</h4>
                      <div class="dropdown icon-dropdown">
                        <button class="btn dropdown-toggle" id="userdropdown1" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="icon-more-alt"></i></button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="userdropdown1"><a class="dropdown-item" href="#">Weekly</a><a class="dropdown-item" href="#">Monthly</a><a class="dropdown-item" href="#">Yearly</a></div>
                      </div>
                    </div>
                  </div>
                  <div class="card-body pt-0 assignments-table px-0">
                    <div class="table-responsive theme-scrollbar">
                      <table class="table display" id="assignments-table" style="width:100%">
                        <thead>
                          <tr>
                            <th>Id</th>
                            <th>Title</th>
                            <th>feature</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Actions</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach($data as $dt)
                          <tr>
                            <td> <span>{{ $loop->iteration }}</span></td>
                            <td>
                              <div class="d-flex align-items-center">
                                <div class="flex-grow-1 ms-2">
                                    <h6>{{ $dt->subject }}</h6>
                                </div>
                                <div class="active-status active-online"></div>
                              </div>
                            </td>


                            <td><h6><img style="height:40px; width: 40px;" src="{{asset($dt->image)}}"></h6></td>
                              <td>
                                  <div class="d-flex align-items-center">
                                      <div class="flex-grow-1 ms-2">
                                          <h6>{{optional($dt->cat)->name}}</h6>
                                      </div>
                                      <div class="active-status active-online"></div>
                                  </div>
                              </td>
                            <td><h6>@if($dt->status =='active')
                                      <span class="badge bg-success">{{ $dt->status }}</span>
                                    @else
                                        <span class="badge bg-warning">{{ $dt->status }}</span>

                                    @endif</h6></td>
                            <td class="text-center">

                                  <a href="{{route('blogview', $dt->id)}}" ><i style="color:blue;" class="fa fa-edit"></i></a>
                                  <a href="#" data-toggle="modal" data-target="#blog_{{$dt->id}}" ><i style="color:red;" class="fa fa-trash"></i></a>

                              @include('admin.modal.deletePost')

                            </td>
                          </tr>
                          @endforeach
                        </tbody>
                      </table>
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
