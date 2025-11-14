<?php
/**
 * Centralized Library File
 * Includes all necessary CSS and JavaScript libraries for the MAGSpace application
 */

// Define base URL for the application
$base_path = dirname(dirname($_SERVER['SCRIPT_NAME']));
$base_path = $base_path === '/' ? $base_path : rtrim($base_path, '/') . '/';
define('BASE_URL', $base_path);

// CSS Libraries
function loadCSS() {
    $cssLibraries = [
        'assets/vendor/bootstrap/css/bootstrap.min.css',
        'assets/vendor/fontawesome/css/all.min.css',
        'assets/css/style.css',
        'assets/css/dashboard.css',
        'assets/vendor/datatables/dataTables.bootstrap5.min.css',
        'assets/vendor/chart.js/Chart.min.css'
    ];

    foreach ($cssLibraries as $css) {
        echo '<link href="' . BASE_URL . $css . '" rel="stylesheet">' . PHP_EOL;
    }
}

// JavaScript Libraries
function loadJS() {
    $jsLibraries = [
        'assets/vendor/jquery/jquery.min.js',
        'assets/vendor/bootstrap/js/bootstrap.bundle.min.js',
        'assets/vendor/datatables/jquery.dataTables.min.js',
        'assets/vendor/datatables/dataTables.bootstrap5.min.js',
        'assets/vendor/chart.js/Chart.min.js',
        'assets/js/main.js'
    ];

    foreach ($jsLibraries as $js) {
        echo '<script src="' . BASE_URL . $js . '"></script>' . PHP_EOL;
    }
}

// Additional CSS specific to pages
function loadAdditionalCSS($additionalCSS = []) {
    foreach ($additionalCSS as $css) {
        if (strpos($css, 'http') === 0) {
            // External URL
            echo '<link href="' . $css . '" rel="stylesheet">' . PHP_EOL;
        } else {
            // Local file
            echo '<link href="' . BASE_URL . $css . '" rel="stylesheet">' . PHP_EOL;
        }
    }
}

// Additional JS specific to pages
function loadAdditionalJS($additionalJS = []) {
    foreach ($additionalJS as $js) {
        if (strpos($js, 'http') === 0) {
            // External URL
            echo '<script src="' . $js . '"></script>' . PHP_EOL;
        } else {
            // Local file
            echo '<script src="' . BASE_URL . $js . '"></script>' . PHP_EOL;
        }
    }
}

// Function to load the full header section
function loadFullHeader($title = 'MAGSpace - Sistem Manajemen Magang', $additionalCSS = []) {
    echo '<!DOCTYPE html>';
    echo '<html lang="en">';
    echo '<head>';
    echo '<meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>' . $title . '</title>';
    
    loadCSS();
    
    if (is_array($additionalCSS) && !empty($additionalCSS)) {
        loadAdditionalCSS($additionalCSS);
    }
    echo '</head>';
    echo '<body>';
}

// Function to load JavaScript at the end of body
function loadJSBeforeBodyEnd() {
    loadJS();
}