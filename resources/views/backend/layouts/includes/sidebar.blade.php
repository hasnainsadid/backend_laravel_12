<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            {{-- <img src="" width="30" alt="logo"> --}}
        </div>
        <div>
            <h4 class="logo-text">Tutor Wise</h4>
        </div>
        <div class="toggle-icon ms-auto">
            <i class='bx bx-arrow-back'></i>
        </div>
    </div>
    <ul class="metismenu" id="menu">
        <li class="menu-label">Dashboard</li>
        <li>
            <a href="{{ route('dashboard') }}">
                <div class="parent-icon">
                    <i class='bx bx-home-circle'></i>
                </div>
                <div class="menu-title">Dashboard</div>
            </a>
        </li>

        <li class="menu-label">Main Site</li>
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon">
                    <i class='bx bx-home'></i>
                </div>
                <div class="menu-title">Home Page</div>
            </a>
            <ul>
                <li>
                    <a href="#">
                        <i class='bx bx-radio-circle'></i>
                        Slider
                    </a>
                </li>
            </ul>
        </li>

        {{-- Contact Messages --}}
        <li>
            <a href="#">
                <div class="parent-icon">
                    <i class='bx bx-message'></i>
                </div>
                <div class="menu-title">Contacts</div>
            </a>
        </li>
        <li>
            <a href="#">
                <div class="parent-icon">
                    <i class='bx bx-color-fill'></i>
                </div>
                <div class="menu-title">Settings</div>
            </a>
        </li>
        <li>
            <a href="{{ url('/') }}" target="_blank">
                <div class="parent-icon">
                    <i class='bx bx-world'></i>
                </div>
                <div class="menu-title">Visit Site</div>
            </a>
        </li>
    </ul>
</div>
