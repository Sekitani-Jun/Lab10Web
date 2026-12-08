<?php
Auth::logout();

// Mulai sesi baru sementara hanya untuk mengirim flash message ke halaman login
session_start();
setFlash('success', 'Anda telah keluar (logout) dari sistem.');
header('Location: ' . base_url('login'));
exit;
