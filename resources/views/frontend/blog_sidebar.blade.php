<div class="sidebar">
    <!-- Search Widget -->
    <div class="sidebar-title">
        <h4>Search</h4>
    </div>
    <div class="sidebar-widget search-box">
        <form method="get" action="{{route('blog.search')}}">
            @csrf
            <div class="form-group">
                <input type="search" name="search" value="" placeholder="Search...." required="">
                <button type="submit"><span class="fa fa-search"></span></button>
            </div>
        </form>
    </div>
    <!-- Category Widget -->
    <div class="sidebar-widget category-widget-two">
        <div class="sidebar-title">
            <h4>Categories</h4>
        </div>
        <ul>
            @foreach($categories as $category)
                <li>
                    <div class="wrapper-box">
                        <div class="image">
                            <img width="50px" src="{{asset('https://cdn.pixabay.com/photo/2015/11/06/13/25/blog-1027861_640.jpg')}}" alt="">
                            <span class="post-count">{{$category->blogs_count}}</span>
                        </div>
                        <a href="{{route('blog.category', $category->category_url)}}">{{$category->name}}</a>
                    </div>
                </li>
            @endforeach


        </ul>
    </div>

    <!--Popular Posts-->
    <div class="sidebar-widget post-widget-three">
        <div class="sidebar-title">
            <h4>Trending Post</h4>
        </div>

        @foreach($features as $feature)
            <!-- Post -->
            <article class="post">
                <div class="thumb"><img style="width:60px; height:60px;" src="{{asset($feature->image)}}" alt=""><a class="overlay overlay-style-one" href="blog-details.html"></a></div>
                <div class="content">
                    <div class="date">@php
                            $inputDate = new DateTime($feature->created_at);
                            $datePart = $inputDate->format('Y-m-d');
                            $outputDateString = DateTime::createFromFormat('Y-m-d', $datePart)->format('j M. Y');
                        @endphp
                        {{$outputDateString}}</div>
                    <h5><a href="#!">{{$feature->subject}}</a></h5>
                </div>
            </article>

        @endforeach


    </div>


</div>
