<?php 
// Check if a session has already been started. If not, start a new session.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Determine the current protocol (HTTP or HTTPS)
if(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') 
    $link = "https";  // Use HTTPS if connection is secure
else
    $link = "http";   // Otherwise, use HTTP

$link .= "://";  // Append the protocol separator
$link .= $_SERVER['HTTP_HOST'];  // Add the host (e.g., example.com)
$link .= $_SERVER['REQUEST_URI']; // Add the requested URI (e.g., /admin/page.php)

// If the user is not logged in and is not on the login page, redirect to login
if(!isset($_SESSION['userdata']) && !strpos($link, 'login.php')){
    redirect('admin/login.php'); // Custom redirect function assumed
}

// If the user is logged in but is on the login page, redirect to the admin dashboard
if(isset($_SESSION['userdata']) && strpos($link, 'login.php')){
    redirect('admin/index.php'); // Prevent logged-in users from accessing login page
}

// Define modules corresponding to login types (0 = '', 1 = admin, 2 = faculty, 3 = student)
$module = array('','admin','faculty','student');

// Restrict access: if user is logged in but tries to access pages they shouldn't
// For example, non-admin users accessing admin pages
if(isset($_SESSION['userdata']) && (strpos($link, 'index.php') || strpos($link, 'admin/')) 
   && $_SESSION['userdata']['login_type'] !=  1){

    // Alert the user and redirect them to the correct module based on their login type
    echo "<script>
            alert('Access Denied!');
            location.replace('".base_url.$module[$_SESSION['userdata']['login_type']]."');
          </script>";
    exit; // Stop further script execution
}
?>
