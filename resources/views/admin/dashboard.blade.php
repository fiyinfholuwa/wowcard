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
              <li class="breadcrumb-item f-w-400 active">Home</li>
            </ol>
          </nav>
        </div>
      </div>
      <!-- Page Body Start-->
      <div class="page-body-wrapper">

            @include('admin.include.side')

        <div class="page-body">
          <!-- Container-fluid starts-->
          <div class="container-fluid dashboard-4">
            <div class="row">
              <div class="col-xl-12 col-md-12 proorder-md-1">  
                <div class="row"> 
                  <div class="col-xl-6 col-sm-6"> 
                    <div class="card">
                      <div class="card-body student">
                        <div class="d-flex gap-2 align-items-end"> 
                          <div class="flex-grow-1">
                            <h2>{{ count($user)}}</h2>
                            <p class="mb-0"> Total Users</p>
                            <div class="d-flex student-arrow text-truncate">
                              <p class="mb-0 up-arrow bg-light-danger"><i class="icon-arrow-down font-danger"></i></p><span class="f-w-500 font-danger">- 17.06%</span>than last 6 Month
                            </div>
                          </div>
                          <div class="flex-shrink-0"><img src="../assets/images/dashboard-4/icon/student.png" alt=""></div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-xl-6 col-sm-6"> 
                    <div class="card">
                      <div class="card-body student-2">
                        <div class="d-flex gap-2 align-items-end"> 
                          <div class="flex-grow-1">
                            <h2>{{ count($CardAccounting)}}</h2>
                            <p class="mb-0"> Card Request</p>
                            <div class="d-flex student-arrow text-truncate">
                              <p class="mb-0 up-arrow bg-light-success"><i class="icon-arrow-up font-success"></i></p><span class="f-w-500 font-success">+27.02%</span>than last 4 Month
                            </div>
                          </div>
                          <div class="flex-shrink-0"><img src="../assets/images/dashboard-4/icon/teacher.png" alt=""></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="container-fluid">
            <div class="row">
              <div class="col-xl-12 col-md-12 proorder-md-4"> 
                <div class="card">
                  <div class="card-header card-no-border pb-0">
                    <div class="header-top">
                      <h4>Accounts</h4>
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
                            <th>name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Actions</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach($user as $dt)
                          <tr>
                            <td> <span>{{ $loop->iteration }}</span></td>
                            <td>
                              <div class="d-flex align-items-center">
                                <div class="flex-shrink-0"><img src="../assets/images/dashboard-4/user/1.png" alt=""></div>
                                <div class="flex-grow-1 ms-2"><a href="product-page.html">
                                    <h6>{{ $dt->name }}</h6></a></div>
                                <div class="active-status active-online"></div>
                              </div>
                            </td>
                            <td>{{ $dt->email }}</td>
                            <td>{{ $dt->phone }}</td>
                            <td class="text-center">
                              <a class="btn btn-outline-primary" href="{{ route('userView', ['usr' => $dt->id]) }}" >View</a>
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
          </div>
          <!-- Container-fluid Ends-->
        </div>
      </div>
    </div>
@endsection