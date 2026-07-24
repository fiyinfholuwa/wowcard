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
              <li class="breadcrumb-item f-w-400">User</li>
              <li class="breadcrumb-item f-w-400 active">Profile</li>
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
            <div class="col-xl-12">
                  <div class="card">
                    <div class="card-header">
                      <h4 class="card-title mb-0">My Profile</h4>
                      <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a></div>
                    </div>
                    <div class="card-body">
                      <form>
                        <div class="row mb-2">
                          <div class="profile-title">
                            <div class="d-flex">
                              <img class="img-70 rounded-circle" alt="" src="{{ asset('assets/images/user/7.jpg')}}">
                              <div class="flex-grow-1">
                                <h4 class="mb-1">{{ $user->name}}</h4>
                                <p>{{ $user->email}}</p>
                                <p>{{ $user->phone}}</p>
                              </div>
                            </div>
                          </div>
                        </div>
                      </form>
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
                      <h4>Card Request</h4>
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
                            <th>Funding</th>
                            <th>Reciever</th>
                            <th>Gifting Type </th>
                            <th>Paid </th>
                            <th>Actions</th>
                          </tr>
                        </thead>
                        <tbody>
                        @foreach($recard as $dt)
                          <tr>
                            <td> <span>{{ $loop->iteration }}</span></td>
                            <td>{{ $dt->userFu->name }}</td>
                            <td>{{ $dt->userRc->name }}</td>
                            <td>{{ $dt->gifting_type  }}</td>
                            <td>{{ $dt->paid  }}</td>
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

          <div class="container-fluid">
            <div class="row">
            <div class="col-xl-12 col-md-12 proorder-md-4"> 
                <div class="card">
                  <div class="card-header card-no-border pb-0">
                    <div class="header-top">
                      <h4>Card Funded</h4>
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
                            <th>Funding</th>
                            <th>Reciever</th>
                            <th>Gifting Type </th>
                            <th>Paid </th>
                            <th>Actions</th>
                          </tr>
                        </thead>
                        <tbody>
                        @foreach($fucard as $dt)
                          <tr>
                            <td> <span>{{ $loop->iteration }}</span></td>
                            <td>{{ $dt->userFu->name }}</td>
                            <td>{{ $dt->userRc->name }}</td>
                            <td>{{ $dt->gifting_type  }}</td>
                            <td>{{ $dt->paid  }}</td>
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
          <!-- Container-fluid Ends-->
        </div>
      </div>
    </div>
@endsection