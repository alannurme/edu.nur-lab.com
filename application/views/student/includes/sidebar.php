<?php
$current_page = $this->uri->segment(2) ?: 'dashboard';
?>
<aside class="main-sidebar">
    <div style="padding: 10px 14px 16px; border-bottom: 1px solid #f1f5f9; margin-bottom: 12px;">
        <div style="font-size: 11px; font-weight: 800; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.5px;">Student Menu</div>
    </div>

    <nav>
        <a href="<?php echo site_url('student/dashboard'); ?>" class="student-menu-link <?php echo ($current_page == 'dashboard') ? 'active' : ''; ?>">
            <i class="fa-solid fa-chart-pie"></i>
            <span>Dashboard</span>
        </a>

        <a href="<?php echo site_url('student/profile'); ?>" class="student-menu-link <?php echo ($current_page == 'profile') ? 'active' : ''; ?>">
            <i class="fa-solid fa-id-card"></i>
            <span>My Profile</span>
        </a>

        <a href="<?php echo site_url('student/attendance'); ?>" class="student-menu-link <?php echo ($current_page == 'attendance') ? 'active' : ''; ?>">
            <i class="fa-solid fa-clipboard-user"></i>
            <span>Attendance</span>
        </a>

        <a href="<?php echo site_url('student/schedule'); ?>" class="student-menu-link <?php echo ($current_page == 'schedule') ? 'active' : ''; ?>">
            <i class="fa-solid fa-calendar-days"></i>
            <span>Class Schedule</span>
        </a>

        <a href="<?php echo site_url('student/homework'); ?>" class="student-menu-link <?php echo ($current_page == 'homework') ? 'active' : ''; ?>">
            <i class="fa-solid fa-book-open"></i>
            <span>Homework</span>
        </a>

        <a href="<?php echo site_url('student/exams'); ?>" class="student-menu-link <?php echo ($current_page == 'exams') ? 'active' : ''; ?>">
            <i class="fa-solid fa-square-poll-vertical"></i>
            <span>Exams &amp; Results</span>
        </a>

        <a href="<?php echo site_url('student/subjects'); ?>" class="student-menu-link <?php echo ($current_page == 'subjects') ? 'active' : ''; ?>">
            <i class="fa-solid fa-shapes"></i>
            <span>My Subjects</span>
        </a>

        <a href="<?php echo site_url('student/notices'); ?>" class="student-menu-link <?php echo ($current_page == 'notices') ? 'active' : ''; ?>">
            <i class="fa-solid fa-bullhorn"></i>
            <span>Notice &amp; Events</span>
        </a>

        <a href="<?php echo site_url('student/library'); ?>" class="student-menu-link <?php echo ($current_page == 'library') ? 'active' : ''; ?>">
            <i class="fa-solid fa-book-bookmark"></i>
            <span>Library Books</span>
        </a>

        <a href="<?php echo site_url('student/fees'); ?>" class="student-menu-link <?php echo ($current_page == 'fees') ? 'active' : ''; ?>">
            <i class="fa-solid fa-file-invoice-dollar"></i>
            <span>Fees &amp; Invoices</span>
        </a>

        <div style="padding: 18px 14px 8px; border-top: 1px solid #f1f5f9; margin-top: 18px;">
            <div style="font-size: 11px; font-weight: 800; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.5px;">Account</div>
        </div>

        <a href="<?php echo site_url('student/logout'); ?>" class="student-menu-link" style="color: #dc2626;">
            <i class="fa-solid fa-arrow-right-from-bracket" style="color: #dc2626;"></i>
            <span>Logout</span>
        </a>
    </nav>
</aside>
