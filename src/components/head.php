<?php
// 1. Detectar el dominio actual (útil para localhost y producción)
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$domain = $protocol . "://" . $_SERVER['HTTP_HOST'];
$currentUrl = $domain . $_SERVER['REQUEST_URI'];

// 2. Variables dinámicas con valores por defecto (Fallbacks)
$title = isset($pageTitle) ? $pageTitle : 'BIOR Food & Grill | Las mejores alitas de Apizaco';
$description = isset($pageDescription) ? $pageDescription : 'Disfruta de las mejores alitas y snacks en Apizaco, Tlaxcala. Pide a domicilio y descubre el auténtico sabor de casa.';
$keywords = isset($pageKeywords) ? $pageKeywords : 'alitas, comida a domicilio, Apizaco, Tlaxcala, snacks, BIOR Food, comida rápida, alitas a domicilio';
$image = isset($pageImage) ? $domain . $pageImage : $domain . '/src/assets/seo-default.jpg';
$type = isset($pageType) ? $pageType : 'website';
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title><?php echo $title; ?></title>
    <meta name="description" content="<?php echo $description; ?>">
    <meta name="keywords" content="<?php echo $keywords; ?>">
    <meta name="author" content="BIOR Web Studio">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?php echo $currentUrl; ?>">

    <meta property="og:type" content="<?php echo $type; ?>">
    <meta property="og:title" content="<?php echo $title; ?>">
    <meta property="og:description" content="<?php echo $description; ?>">
    <meta property="og:image" content="<?php echo $image; ?>">
    <meta property="og:url" content="<?php echo $currentUrl; ?>">
    <meta property="og:site_name" content="BIOR Food">
    <meta property="og:locale" content="es_MX">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $title; ?>">
    <meta name="twitter:description" content="<?php echo $description; ?>">
    <meta name="twitter:image" content="<?php echo $image; ?>">

    <link rel="icon" type="image/svg+xml" href="/src/assets/favicon.svg?v=1">
    <link rel="icon" type="image/png" sizes="96x96" href="/src/assets/favicon-96x96.png?v=1">
    <link rel="shortcut icon" href="/src/assets/favicon.ico?v=1">
    <link rel="apple-touch-icon" sizes="180x180" href="/src/assets/apple-touch-icon.png?v=1">

    <link rel="manifest" href="/src/assets/site.webmanifest">
    <meta name="theme-color" content="#ff9f0a">

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/src/css/style.css">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>