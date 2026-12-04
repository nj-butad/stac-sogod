<?php
session_start();
if (empty($_SESSION['stac_cms_logged_in'])) { http_response_code(403); exit('Log in to preview pages in the editor.'); }
$page = basename($_GET['page'] ?? 'index.php');
$sourcePage = $page === 'index.php' ? 'project-home.php' : $page;
if (!preg_match('/^[a-zA-Z0-9_-]+\.php$/', $page) || !is_file(__DIR__ . '/../' . $sourcePage)) { http_response_code(404); exit('Page not found.'); }
require_once __DIR__ . '/../includes/cms.php';
$GLOBALS['stac_cms_preview_page'] = $page;
$GLOBALS['stac_cms_visual_preview'] = true;
require __DIR__ . '/../' . $sourcePage;
