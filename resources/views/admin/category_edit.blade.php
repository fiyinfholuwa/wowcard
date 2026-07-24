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
              <li class="breadcrumb-item f-w-400 active">Category Edit</li>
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
                  <div class="col-md-4">
                      <div class="card">
                          <div class="card-header">
                              <div class="card-title">Edit Category</div>
                          </div>
                          <div class="card-body">
                              <form action="{{route('category.update', $category->id)}}" method="post">
                                  @csrf
                                  <div class="form-group">
                                      <label for="email2">Category Name</label>
                                      <input type="text" class="form-control" value="{{$category->name}}" id="email2" required name="name" placeholder="Enter Category Name">
                                      <small style="color:red; font-weight:500">
                                          @error('name')
                                          {{$message}}
                                          @enderror
                                      </small>

                                  </div>

                          </div>
                          <div style="margin-left:20px;" class="card-action">
                              <button class="btn btn-primary">Update Category</button>

                          </div>
                          </form>
                      </div>

                  </div>

                  <div class="col-md-8">
                      <div class="row">
                          <div class="col-md-12">
                              <div class="card">
                                  <div class="card-header">
                                      <h4 class="card-title">All Categories</h4>
                                  </div>
                                  <div class="card-body">
                                      <div class="table-responsive">
                                          <table class="table display" id="assignments-table"  >
                                              <thead>
                                              <tr>
                                                  <td>S/N</td>
                                                  <th>Name</th>
                                                  <th>Action</th>
                                              </tr>
                                              </thead>

                                              <tbody>
                                                  <?php $i = 1; ?>
                                              @if(isset($categories))
                                                  @foreach($categories as $category)

                                                      <tr>
                                                          <td>{{$i++}}</td>
                                                          <td>{{$category->name}}</td>

                                                          <td>
                                                              <a href="{{route('category.edit', $category->id)}}" ><i style="color:blue;" class="fa fa-edit"></i></a>
                                                              <a href="#" data-toggle="modal" data-target="#category_{{$category->id}}" ><i style="color:red;" class="fa fa-trash"></i></a>
                                                          </td>
                                                          @include('admin.modal.deleteCategory')
                                                      </tr>

                                                  @endforeach
                                              @endif
                                              </tbody>
                                          </table>
                                      </div>
                                  </div>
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
