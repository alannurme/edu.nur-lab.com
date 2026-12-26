<?php
$current_page = $this->uri->segment(2) ?: 'dashboard';
?>
<aside class="main-sidebar">
    <div style="padding: 10px 14px 16px; border-bottom: 1px solid #f1f5f9; margin-bottom: 12px;">
        <div style="font-size: 11px; font-weight: 800; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.5px;">Parent Menu</div>
    </div>

    <nav>
        <a href="<?php echo site_url('parents/dashboard'); ?>" class="parent-menu-link <?php echo ($current_page == 'dashboard') ? 'active' : ''; ?>">
            <i class="fa-solid fa-chart-pie"></i>
            <span>Dashboard</span>
        </a>

        <a href="<?php echo site_url('parents/children'); ?>" class="parent-menu-link <?php echo ($current_page == 'children') ? 'active' : ''; ?>">
            <i class="fa-solid fa-children"></i>
            <span>My Children</span>
        </a>

        <a href="<?php echo site_url('parents/attendance'); ?>" class="parent-menu-link <?php echo ($current_page == 'attendance') ? 'active' : ''; ?>">
            <i class="fa-solid fa-clipboard-user"></i>
            <span>Child Attendance</span>
        </a>

        <a href="<?php echo site_url('parents/schedule'); ?>" class="parent-menu-link <?php echo ($current_page == 'schedule') ? 'active' : ''; ?>">
            <i class="fa-solid fa-calendar-days"></i>
            <span>Class Routine</span>
        </a>

        <a href="<?php echo site_url('parents/homework'); ?>" class="parent-menu-link <?php echo ($current_page == 'homework') ? 'active' : ''; ?>">
            <i class="fa-solid fa-book-open"></i>
            <span>Homework</span>
        </a>

        <a href="<?php echo site_url('parents/exams'); ?>" class="parent-menu-link <?php echo ($current_page == 'exams') ? 'active' : ''; ?>">
            <i class="fa-solid fa-square-poll-vertical"></i>
            <span>Exams &amp; Results</span>
        </a>

        <a href="<?php echo site_url('parents/subjects'); ?>" class="parent-menu-link <?php echo ($current_page == 'subjects') ? 'active' : ''; ?>">
            <i class="fa-solid fa-shapes"></i>
            <span>Child Subjects</span>
        </a>

        <a href="<?php echo site_url('parents/notices'); ?>" class="parent-menu-link <?php echo ($current_page == 'notices') ? 'active' : ''; ?>">
            <i class="fa-solid fa-bullhorn"></i>
            <span>Notices &amp; Events</span>
        </a>

        <a href="<?php echo site_url('parents/fees'); ?>" class="parent-menu-link <?php echo ($current_page == 'fees') ? 'active' : ''; ?>">
            <i class="fa-solid fa-file-invoice-dollar"></i>
            <span>Fees &amp; Invoices</span>
        </a>

        <div style="padding: 18px 14px 8px; border-top: 1px solid #f1f5f9; margin-top: 18px;">
            <div style="font-size: 11px; font-weight: 800; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.5px;">Account</div>
        </div>

        <a href="<?php echo site_url('parents/logout'); ?>" class="parent-menu-link" style="color: #dc2626;">
            <i class="fa-solid fa-arrow-right-from-bracket" style="color: #dc2626;"></i>
            <span>Logout</span>
        </a>
    </nav>
</aside>
