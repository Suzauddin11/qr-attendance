<?php
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) {
    switch (current_role()) {
        case 'admin':   redirect('admin/dashboard.php');
        case 'teacher': redirect('teacher/dashboard.php');
        case 'student': redirect('student/dashboard.php');
    }
}
redirect('login.php');
