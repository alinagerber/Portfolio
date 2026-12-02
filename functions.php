<?php
require_once __DIR__ . '/backend/init/index.php';
require_once __DIR__ . '/backend/helpers/index.php';
require_once __DIR__ . '/backend/nav/index.php';
require_once __DIR__ . '/backend/cpt/index.php';
require_once __DIR__ . '/backend/tax/index.php';
require_once __DIR__ . '/backend/carbonfields/index.php';
require_once __DIR__ . '/backend/getter/index.php';

// Standard-Beschreibungsfeld bei Projektkategorien im Backend ausblenden
add_action('project_category_edit_form', function () {
    echo '<style>.term-description-wrap { display: none; }</style>';
});
add_action('project_category_add_form', function () {
    echo '<style>.term-description-wrap { display: none; }</style>';
});

// Standard-Texteditor für Seiten (z. B. Datenschutz & Impressum) aktivieren
add_action('init', function () {
    add_post_type_support('page', 'editor');
}, 99);