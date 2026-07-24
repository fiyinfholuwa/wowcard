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
                        <li class="breadcrumb-item f-w-400 active">Testimonial Views</li>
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

                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">All Comments</h4>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table display" id="assignments-table" style="width:100%" >
                                            <thead>
                                            <tr>
                                                <th>S/N</th>
                                                <th>Name</th>
                                                <th>Comment</th>
                                                <th>Post Title</th>
                                                <th>Date Commented</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>

                                            <tbody>
                                            <?php $i = 1; ?>
                                            @foreach($comments as $comment)
                                                <tr>

                                                    <td>{{$i++}}</td>
                                                    <td>{{$comment->name}}</td>
                                                    <td>{{$comment->message}}</td>
                                                    <td>{{optional($comment->post)->subject}}</td>
                                                    <td>{{$comment->created_at->diffForHumans()}}</td>

                                                    <td><a href="#" data-toggle="modal" data-target="#comment_{{$comment->id}}" ><i style="color:red;" class="fa fa-trash"></i></a>
                                                    </td>
                                                    @include('admin.modal.deleteComment')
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
    <style>
        label{
            margin-top:10px;
        }
    </style>
@endsection
