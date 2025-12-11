<!-- ========== Left Sidebar Start ========== -->
<div class="vertical-menu">
    <div data-simplebar class="h-100">


        <div class="navbar">
            <a href="{{ URL::to('/') }}" >
                {{-- <img src="{{ asset('backend') }}/assets/images/logo-light.png" /> --}}
                <img src="{{ asset($site_setting->logo ?? '') }}" alt="Logo" height="80" width="auto" >
            </a>
        </div>

        <!-- Sidebar Menu -->
        <div id="sidebar-menu">
            <ul class="metismenu list-unstyled" id="side-menu">

                <li class="menu-title">Main</li>
                <li>
                    <a href="{{ route('dashboard') }}">
                        <i class="bx bx-home"></i><span>Dashboard</span>
                    </a>
                </li>

                <li class="menu-title">Management</li>

                <li>
                    <a href="{{ route('admin.user-verify') }}">
                        <i class="bx bx-user-check"></i><span>User Verify</span>
                    </a>
                </li>

                <li>
                    <a href="javascript:void(0);" class="has-arrow">
                        <i class="bx bx-folder"></i><span>Slider</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="{{ route('admin.slider.create') }}">Add</a></li>
                        <li><a href="{{ route('admin.slider.index') }}">Manage</a></li>
                    </ul>
                </li>


                  <li>
                    <a href="javascript:void(0);" class="has-arrow">
                        <i class="bx bx-folder"></i><span>Service</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="{{ route('admin.services.create') }}">Add</a></li>
                        <li><a href="{{ route('admin.services.index') }}">Manage</a></li>
                    </ul>
                </li>

                <li>
                    <a href="javascript:void(0);" class="has-arrow">
                        <i class="bx bx-folder"></i><span>Category</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="{{ route('admin.category.create') }}">Add</a></li>
                        <li><a href="{{ route('admin.category.index') }}">Manage</a></li>
                    </ul>
                </li>

                <li>
                    <a href="javascript:void(0);" class="has-arrow">
                        <i class="bx bx-book"></i><span>Course</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="{{ route('admin.course.create') }}">Add</a></li>
                        <li><a href="{{ route('admin.course.index') }}">Manage</a></li>
                    </ul>
                </li>

                <li>
                    <a href="javascript:void(0);" class="has-arrow">
                        <i class="bx bx-book"></i><span>Course Video</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="{{ route('admin.courseVideo.create') }}">Add</a></li>
                        <li><a href="{{ route('admin.courseVideo.index') }}">Manage</a></li>
                    </ul>
                </li>


                 <li>
                    <a href="javascript:void(0);" class="has-arrow">
                        <i class="bx bx-book"></i><span>Event</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="{{ route('admin.event.create') }}">Add</a></li>
                        <li><a href="{{ route('admin.event.index') }}">Manage</a></li>
                    </ul>
                </li>

                <li>
                    <a href="javascript:void(0);" class="has-arrow">
                        <i class="bx bx-group"></i><span>Teacher</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="{{ route('admin.teacher.create') }}">Add</a></li>
                         <li><a href="{{ route('admin.teacher.index') }}">Manage</a></li>
                    </ul>
                </li>


                <li>
                    <a href="javascript:void(0);" class="has-arrow">
                        <i class="bx bx-group"></i><span>testimonial</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="{{ route('admin.testimonial.create') }}">Add</a></li>
                         <li><a href="{{ route('admin.testimonial.index') }}">Manage</a></li>
                    </ul>
                </li>
               
                

                <li>
                    <a href="javascript:void(0);" class="has-arrow">
                        <i class="bx bx-basket"></i><span>Orders</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="{{ route('admin.order-handle.index') }}">Course Orders</a></li>
                        <li>
                            <a href="{{ route('admin.web_hosting_orders.index') }}">
                                Hosting Orders
                                <span class="badge bg-danger ms-1">
                                    {{ DB::table('web_hosting_orders')->where('is_check',0)->count() }}
                                </span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect"><i
                            class="bx bx-map-alt"></i><span>Payment Method</span></a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{ route('admin.payment-method.create') }}">Add</a></li>
                        <li><a href="{{ route('admin.payment-method.index') }}"> Manage</a></li>
                    </ul>
                </li>


                <li>
                    <a href="javascript:void(0);" class="has-arrow">
                        <i class="bx bx-book"></i><span>Team</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="{{ route('admin.team.create') }}">Add</a></li>
                        <li><a href="{{ route('admin.team.index') }}">Manage</a></li>
                    </ul>
                </li>   


                <li>
                    <a href="javascript:void(0);" class="has-arrow">
                        <i class="bx bx-book"></i><span>Marketplace</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="{{ route('admin.marketplace.create') }}">Add</a></li>
                        <li><a href="{{ route('admin.marketplace.index') }}">Manage</a></li>
                    </ul>
                </li>   


                <li>
                    <a href="javascript:void(0);" class="has-arrow">
                        <i class="bx bx-book"></i><span>About-us</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="{{ route('admin.about.create') }}">Add</a></li>
                        <li><a href="{{ route('admin.about.index') }}">Manage</a></li>
                    </ul>
                </li>   

                
                <li>
                    <a href="javascript:void(0);" class="has-arrow">
                        <i class="bx bx-book"></i><span>Vanue</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="{{ route('admin.vanue.create') }}">Add</a></li>
                        <li><a href="{{ route('admin.vanue.index') }}">Manage</a></li>
                    </ul>
                </li>   


                <li>
                    <a href="javascript:void(0);" class="has-arrow">
                        <i class="bx bx-book"></i><span>coupon</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="{{ route('admin.coupon.create') }}">Add</a></li>
                        <li><a href="{{ route('admin.coupon.index') }}">Manage</a></li>
                    </ul>
                </li>  
                


                 <li class="menu-title">Students</li>

                <li>
                    <a href="javascript:void(0);" class="has-arrow">
                        <i class="bx bx-group"></i><span>Batch</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="{{ route('admin.batch.create') }}">Add</a></li>
                        <li><a href="{{ route('admin.batch.index') }}">Manage</a></li>
                    </ul>
                </li>


                   <li>
                    <a href="javascript:void(0);" class="has-arrow">
                        <i class="bx bx-group"></i><span>Classes</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="{{ route('admin.class.create') }}">Add</a></li>
                        <li><a href="{{ route('admin.class.index') }}">Manage</a></li>
                    </ul>
                </li>


                <li class="menu-title">Content</li>
                <li>
                    <a href="javascript:void(0);" class="has-arrow">
                        <i class="bx bx-news"></i><span>Blog</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="{{ route('admin.blog.create') }}">Add Blog</a></li>
                        <li><a href="{{ route('admin.blog.index') }}">Manage Blog</a></li>
                        <li><a href="{{ route('admin.blog-category.create') }}">Add Blog Categories</a></li>
                        <li><a href="{{ route('admin.blog-category.index') }}">Manage Blog Categories</a></li>
                        
                    </ul>
                </li>

                <li>
                    <a href="{{ route('admin.post.index') }}">
                        <i class="bx bx-file"></i><span>Posts</span>
                    </a>
                </li>

                <li>
                    <a href="javascript:void(0);" class="has-arrow">
                        <i class="bx bx-group"></i><span>Page</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="{{ route('admin.page.create') }}">Add</a></li>
                        <li><a href="{{ route('admin.page.index') }}">Manage</a></li>
                    </ul>
                </li>
              
                <li class="menu-title">RealState</li>

                  <li>
                    <a href="javascript:void(0);" class="has-arrow">
                        <i class="bx bx-news"></i><span>RealState</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="{{ route('admin.realState.create') }}">Add </a></li>
                        <li><a href="{{ route('admin.realState.index') }}">Manage </a></li>
                        <li><a href="{{ route('admin.realStateMsg.index') }}">RealState_Message </a></li>
                        <li><a href="{{ route('admin.realStateMsg.create') }}">RealState_settings </a></li>
                    </ul>
                </li>




                <li class="menu-title">Settings</li>
                <li>
                    <a href="{{ route('admin.site-setting.index') }}">
                        <i class="bx bx-cog"></i><span>Site Settings</span>
                    </a>
                </li>
                
                <li>
                    <a href="{{ route('admin.message.index') }}">
                        <i class="bx bx-message-rounded"></i><span>Messages</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- Left Sidebar End -->
