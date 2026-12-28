<?php
/**
 * File: logout.php
 * Distrugge il cookie di login come richiesto dall'ulteriore richiesta n. 2.
 */
require_once __DIR__ . '/config.php';
$auth->logout();
header('Location: login.php?logout=1');
exit;
