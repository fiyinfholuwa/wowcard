<!-- Page Sidebar Start-->
<div class="sidebar-wrapper main-sidebar-mdiv" data-layout="stroke-svg">
  <div>
    <div class="logo-wrapper">
      <a href="#"><img class="img-fluid" src="{{ asset('assets/logo.png')}}" alt=""></a>
      <div class="back-btn"><i class="fa fa-angle-left"></i></div>
      <div class="toggle-sidebar">
        <svg class="stroke-icon sidebar-toggle status_toggle middle">
          <use href="{{ asset('assets/svg/icon-sprite.svg')}}#toggle-icon"></use>
        </svg>
        <svg class="fill-icon sidebar-toggle status_toggle middle">
          <use href="{{ asset('assets/svg/icon-sprite.svg')}}#fill-toggle-icon"></use>
        </svg>
      </div>
    </div>
    <div class="logo-icon-wrapper"><a href="index.html"><img class="img-fluid" src="{{ asset('assets/images/logo/logo-icon.png')}}" alt=""></a></div>
    <nav class="sidebar-main">
      <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
      <div id="sidebar-menu">
        <ul class="sidebar-links" id="simple-bar">
          <li class="back-btn"><a href="index.html"><img class="img-fluid" src="{{ asset('assets/images/logo/logo-icon.png')}}" alt=""></a>
            <div class="mobile-back text-end"><span>Back</span><i class="fa fa-angle-right ps-2" aria-hidden="true"></i></div>
          </li>
          <li class="pin-title sidebar-main-title">
            <div>
              <h6>Pinned</h6>
            </div>
          </li>
          <li class="sidebar-main-title">
            <div>
{{--              <h6>Navigation</h6>--}}
            </div>
          </li>
          <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title link-nav" href="{{url('/admin/dashboard')}}">
              <svg class="stroke-icon">
                <use href="../assets/svg/icon-sprite.svg#stroke-faq"></use>
              </svg>
              <svg class="fill-icon">
                <use href="../assets/svg/icon-sprite.svg#fill-faq"></use>
              </svg><span>Home</span></a>
          </li>
          <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title link-nav" href="{{url('/admin/transaction')}}">
              <svg class="stroke-icon">
                <use href="../assets/svg/icon-sprite.svg#stroke-faq"></use>
              </svg>
              <svg class="fill-icon">
                <use href="../assets/svg/icon-sprite.svg#fill-faq"></use>
              </svg><span>Card Transactions</span></a>
          </li>
          <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title link-nav" href="{{url('/admin/request')}}">
              <svg class="stroke-icon">
                <use href="../assets/svg/icon-sprite.svg#stroke-faq"></use>
              </svg>
              <svg class="fill-icon">
                <use href="../assets/svg/icon-sprite.svg#fill-faq"></use>
              </svg><span>Card Request</span></a>
          </li>
          <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title" href="javascript:void(0)">
              <svg class="stroke-icon">
                <use href="../assets/svg/icon-sprite.svg#stroke-learning"></use>
              </svg>
              <svg class="fill-icon">
                <use href="../assets/svg/icon-sprite.svg#fill-learning"></use>
              </svg><span>Card Design</span></a>
            <ul class="sidebar-submenu">
              <li><a href="{{url('/admin/cardDesign')}}">Create</a></li>
              <li><a href="{{url('/admin/cardDesignlist')}}">Views</a></li>
            </ul>
          </li>
          <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title" href="javascript:void(0)">
              <svg class="stroke-icon">
                <use href="../assets/svg/icon-sprite.svg#stroke-learning"></use>
              </svg>
              <svg class="fill-icon">
                <use href="../assets/svg/icon-sprite.svg#fill-learning"></use>
              </svg><span>Card Type</span></a>
            <ul class="sidebar-submenu">
              <li><a href="{{url('/admin/cardType')}}">Create</a></li>
              <li><a href="{{url('/admin/cardTypelist')}}">Views</a></li>
            </ul>
          </li>
          <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title" href="javascript:void(0)">
              <svg class="stroke-icon">
                <use href="../assets/svg/icon-sprite.svg#stroke-learning"></use>
              </svg>
              <svg class="fill-icon">
                <use href="../assets/svg/icon-sprite.svg#fill-learning"></use>
              </svg><span>Location</span></a>
            <ul class="sidebar-submenu">
              <li><a href="{{url('/admin/location')}}">Create</a></li>
              <li><a href="{{url('/admin/locationlist')}}">Views</a></li>
            </ul>
          </li>

            <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title" href="javascript:void(0)">
                    <svg class="stroke-icon">
                        <use href="../assets/svg/icon-sprite.svg#stroke-blog"></use>
                    </svg>
                    <svg class="fill-icon">
                        <use href="../assets/svg/icon-sprite.svg#fill-blog"></use>
                    </svg><span>Testmonials</span></a>
                <ul class="sidebar-submenu">
                    <li><a href="{{route('testimonial.view')}}">Add Testimonial</a></li>
                    <li><a href="{{route('testimonial.all')}}">Views Testimonials</a></li>
                </ul>
            </li>

          <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title" href="javascript:void(0)">
              <svg class="stroke-icon">
                <use href="../assets/svg/icon-sprite.svg#stroke-blog"></use>
              </svg>
              <svg class="fill-icon">
                <use href="../assets/svg/icon-sprite.svg#fill-blog"></use>
              </svg><span>Blog</span></a>
            <ul class="sidebar-submenu">
                <li><a href="{{route('category.view')}}">Post Category</a></li>
              <li><a href="{{url('/admin/blog')}}">Add Post</a></li>
              <li><a href="{{url('/admin/bloglist')}}">View Posts</a></li>
              <li><a href="{{route('comment.all')}}">View Comments</a></li>
            </ul>
          </li>
            <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title link-nav" href="{{route('contact.all')}}">
                    <svg class="stroke-icon">
                        <use href="../assets/svg/icon-sprite.svg#stroke-faq"></use>
                    </svg>
                    <svg class="fill-icon">
                        <use href="../assets/svg/icon-sprite.svg#fill-faq"></use>
                    </svg><span>Contact Messages</span></a>
            </li>
          <li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
            <a class="sidebar-link sidebar-title link-nav" href="{{ url('/admin/auth/logout')}}">
              <svg class="stroke-icon">
                <use href="../assets/svg/icon-sprite.svg#stroke-faq"></use>
              </svg>
              <svg class="fill-icon">
                <use href="../assets/svg/icon-sprite.svg#fill-faq"></use>
              </svg><span>Logout</span>
            </a>
          </li>
        </ul>
      </div>
      <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
    </nav>
  </div>
</div>
<!-- Page Sidebar Ends-->
