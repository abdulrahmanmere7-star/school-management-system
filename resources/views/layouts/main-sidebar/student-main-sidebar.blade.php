<div class="scrollbar side-menu-bg" style="overflow: scroll">
    <ul class="nav navbar-nav side-menu" id="sidebarnav">
        <!-- menu item Dashboard-->
        <li>
            <a href="{{ route('dashboard.Students') }}">
                <div class="pull-left"><i class="ti-home"></i><span
                        class="right-nav-text">{{ trans('main_trans.Dashboard') }}</span>
                </div>
                <div class="clearfix"></div>
            </a>
        </li>
        <!-- menu title -->
        <li class="mt-10 mb-10 text-muted pl-4 font-medium menu-title">{{ trans('main_trans.Programname') }} </li>


        <!-- الامتحانات-->
        <li>
            <a href="{{ route('student_exams.index') }}"><i class="fas fa-book-open"></i><span
                    class="right-nav-text">{{ trans('Sidebar_trans.exams') }}</span></a>
        </li>
        {{-- دروس اونلاين --}}
        <li>
            <a href="javascript:void(0);" data-toggle="collapse" data-target="#Onlineclasses-icon">
                <div class="pull-left"><i class="fas fa-video"></i><span
                        class="right-nav-text">{{ trans('main_trans.Onlineclasses') }}</span></div>
                <div class="pull-right"><i class="ti-plus"></i></div>
                <div class="clearfix"></div>
            </a>
            <ul id="Onlineclasses-icon" class="collapse" data-parent="#sidebarnav">
                <li> <a href="{{ route('online_classes_st.index') }}">{{ trans('Sidebar_trans.zoom_online_classes') }}</a>
                </li>
            </ul>
        </li>
        {{-- مكتبة --}}
        <li>
            <a href="javascript:void(0);" data-toggle="collapse" data-target="#library-icon">
                <div class="pull-left"><i class="fas fa-book"></i><span
                        class="right-nav-text">{{ trans('main_trans.library') }}</span></div>
                <div class="pull-right"><i class="ti-plus"></i></div>
                <div class="clearfix"></div>
            </a>
            <ul id="library-icon" class="collapse" data-parent="#sidebarnav">
                <li> <a href="{{ route('library_st.index') }}">{{ trans('Sidebar_trans.books_list') }}</a> </li>
            </ul>
        </li>

        <!-- Settings-->
        <li>
            <a href="{{ route('profile-student.index') }}"><i class="fas fa-id-card-alt"></i><span
                    class="right-nav-text">{{ trans('Sidebar_trans.profile') }}</span></a>
        </li>

    </ul>
</div>
