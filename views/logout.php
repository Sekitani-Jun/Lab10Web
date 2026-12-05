<?php
unset($_SESSION['user']);
setFlash('success', 'Anda telah keluar (logout) dari sistem.');
header('Location: ' . base_url('login'));
exit;
