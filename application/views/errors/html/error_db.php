<?php
defined('BASEPATH') OR exit('No direct script access allowed');
if (function_exists('log_message')) {
    log_message('error', 'DB Error: ' . strip_tags((string)($heading ?? '')) . ' | ' . strip_tags((string)($message ?? '')));
}
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Something Went Wrong</title>
<style type="text/css">
body {
    margin: 0;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8fafc;
    font-family: system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif;
    color: #0f172a;
    padding: 20px;
}
.err-card {
    max-width: 480px;
    width: 100%;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 36px 30px;
    text-align: center;
    box-shadow: 0 12px 30px -5px rgba(15, 23, 42, 0.08);
}
.err-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: #fef2f2;
    color: #dc2626;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    font-weight: 800;
    margin-bottom: 16px;
}
h1 {
    margin: 0 0 10px 0;
    font-size: 20px;
    font-weight: 800;
    color: #0f172a;
}
p {
    margin: 0 0 22px 0;
    font-size: 14px;
    line-height: 1.6;
    color: #64748b;
}
.err-btn {
    display: inline-block;
    padding: 10px 22px;
    border-radius: 10px;
    background: #0f172a;
    color: #ffffff;
    text-decoration: none;
    font-size: 13.5px;
    font-weight: 700;
}
.err-btn:hover { background: #1e293b; }
</style>
</head>
<body>
    <div class="err-card">
        <div class="err-icon">!</div>
        <h1>Something went wrong</h1>
        <p>We could not complete your request due to a temporary system issue. The error has been logged for our team to review. Please go back and try again.</p>
        <a href="javascript:history.back()" class="err-btn">&larr; Go Back</a>
    </div>
</body>
</html>