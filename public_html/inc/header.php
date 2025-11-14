<?php
$pageDescriptionAppend = 'Ocampan Holdings Corporation';

if (!isset($pageTitle)) {
    $pageTitle = 'Ocampan Holdings Corporation';
}
if (!isset($pageDescription)) {
    $pageDescription = 'Ocampan Holdings Corporation';
}

?>
<!DOCTYPE html>
<html lang="en-ca">

<head>
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-TD8Q2436');
    </script>
    <!-- End Google Tag Manager -->
    <title><?= ($_SERVER['PHP_SELF'] === '/index.php') ? $pageTitle : $pageTitle . ' • Ocampan Holdings'; ?></title>

    <meta charset="utf-8" />
    <meta name="handheldfriendly" content="true">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="<?= "$pageDescription $pageDescriptionAppend"; ?>">
    <meta name="author" content="Ocampan Holdings Corp.">

    <!-- favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="../img/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="../img/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../img/favicon/favicon-16x16.png">
    <link rel="manifest" href="../img/favicon/site.webmanifest">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Ocampan Holdings Corporate">
    <meta property="og:title"
        content="<?= ($_SERVER['PHP_SELF'] === '/index.php') ? $pageTitle : $pageTitle . ' • Ocampan Holdings'; ?>">
    <meta property="og:description" content="<?= "$pageDescription $pageDescriptionAppend"; ?>">
    <meta property="og:url" content="https://www.ocampan.com">
    <meta property="og:image"
        content="https://www.ocampan.com/img/share.jpg">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary">
    <meta name="twitter:description" content="<?= "$pageDescription $pageDescriptionAppend"; ?>">
    <meta name="twitter:title"
        content="<?= ($_SERVER['PHP_SELF'] === '/index.php') ? $pageTitle : $pageTitle . ' • Ocampan Holdings'; ?>">
    <meta name="twitter:image" content="https://www.ocampan.com/img/share.jpg">

    <!-- CSS -->
    <?php
    if (isset($_SERVER['HTTP_USER_AGENT']) && stripos($_SERVER['HTTP_USER_AGENT'], "chrome") > 0) { ?>
        <link rel="preload" href="../css/bootstrap/bootstrap.min.css" as="style"
            onload="this.onload=null;this.rel='stylesheet'">
        <link rel="preload" href="../css/default.css" as="style"
            onload="this.onload=null;this.rel='stylesheet'">
        <link rel="preload"
            href="https://fonts.googleapis.com/css?family=Open+Sans:400,700%7CJosefin+Sans:700%7CPoppins&display=swap"
            as="style"
            onload="this.onload=null;this.rel='stylesheet'">
        <noscript>
            <link rel="stylesheet" href="../css/bootstrap/bootstrap.min.css">
            <link rel="stylesheet" href="../css/default.css">
            <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,700%7CLato:wght@400;700%7CPoppins&display=swap"
                rel="stylesheet">
        </noscript>
    <?php } else { ?>
        <link rel="stylesheet" href="../css/bootstrap/bootstrap.min.css">
        <link rel="stylesheet" href="../css/default.css">
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,700%7CLato:wght@400;700%7CPoppins&display=swap"
            rel="stylesheet">
    <?php }
    if ($_SERVER['PHP_SELF'] === '/index.php') { ?>
        <!-- Structured Data -->
        <script type="application/ld+json">
            {
                "@context": "http://schema.org",
                "@type": "WebSite",
                "name": "Ocampan Holdings",
                "description": "<?= "$pageDescription $pageDescriptionAppend"; ?>",
                "url": "https://www.ocampan.com"
            }
        </script>
    <?php } ?>

    <!-- JS -->
    <script src="../js/jquery/jquery.min.js"></script>
    <script defer src="../js/bootstrap/bootstrap.bundle.min.js"></script>
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TD8Q2436"
            height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->