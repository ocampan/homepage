<?php
$pageDescriptionAppend = 'Maxwell Power - Full Stack Developer, Telecom Engineer, and Champion of Customer Success.';

if (!isset($pageTitle)) {
    $pageTitle = 'Maxwell Power - Full Stack Developer';
}
if (!isset($pageDescription)) {
    $pageDescription = 'Personal Website of';
}

?>
<!--
“The way to get started is to quit talking and begin doing.” – Walt Disney
-->
<!DOCTYPE html>
<html lang="en-ca">
<head>
    <title><?= ($_SERVER['PHP_SELF'] === '/index.php') ? $pageTitle : $pageTitle . ' • Maxwell Power'; ?></title>

    <meta http-equiv="content-type" content="text/html; charset=UTF-8"/>
    <meta name="handheldfriendly" content="true">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
          content="<?= "$pageDescription $pageDescriptionAppend"; ?>">
    <meta name="author" content="Maxwell Power">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Personal Website of Maxwell Power">
    <meta property="og:title"
          content="<?= ($_SERVER['PHP_SELF'] === '/index.php') ? $pageTitle : $pageTitle . ' • Maxwell Power - Full Stack Developer'; ?>">
    <meta property="og:description" content="<?= "$pageDescription $pageDescriptionAppend"; ?>">
    <meta property="og:url" content="https://www.maxtpower.com">
    <meta property="og:image"
          content="https://www.maxtpower.com/img/share.jpg">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary">
    <meta name="twitter:description" content="<?= "$pageDescription $pageDescriptionAppend"; ?>">
    <meta name="twitter:title"
          content="<?= ($_SERVER['PHP_SELF'] === '/index.php') ? $pageTitle : $pageTitle . ' • Maxwell Power - Full Stack Developer'; ?>">
    <meta name="twitter:image" content="https://www.maxtpower.com/img/share.jpg">

    <?php if ($_SERVER['PHP_SELF'] === '/index.php') { ?>
        <!-- Pintrest -->
        <meta name="p:domain_verify" content="a617f40221c9488a19cc85fbaf8676b9"/>
    <?php } ?>

    <!-- CSS -->
    <?php
    if (isset($_SERVER['HTTP_USER_AGENT']) && stripos($_SERVER['HTTP_USER_AGENT'], "chrome") > 0) { ?>
        <link rel="preload" href="../css/bootstrap/bootstrap.min.css" as="style"
              onload="this.onload=null;this.rel='stylesheet'">
        <link rel="preload" href="../css/default.css" as="style"
              onload="this.onload=null;this.rel='stylesheet'">
        <?= ($_SERVER['PHP_SELF'] === '/index.php') ? '<link rel="preload" href="../css/cover.css" as="style"
              onload="this.onload=null;this.rel=\'stylesheet\'">' : null; ?>
        <link rel="preload" href="https://fonts.googleapis.com/css?family=Open+Sans:400,700%7CPatua+One%7CPermanent+Marker%7CModak%7CJosefin+Sans:700%7CPoppins&display=swap" as="style"
              onload="this.onload=null;this.rel='stylesheet'">
        <noscript>
            <link rel="stylesheet" href="../css/bootstrap/bootstrap.min.css">
            <link rel="stylesheet" href="../css/default.css">
            <?= ($_SERVER['PHP_SELF'] === '/index.php') ? '<link rel="stylesheet" href="../css/cover.css">' : null; ?>
            <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,700%7CPatua+One%7CPermanent+Marker%7CModak%7CJosefin+Sans:700%7CPoppins&display=swap"
                  rel="stylesheet">
        </noscript>
    <?php } else { ?>
        <link rel="stylesheet" href="../css/bootstrap/bootstrap.min.css">
        <link rel="stylesheet" href="../css/default.css">
        <?= ($_SERVER['PHP_SELF'] === '/index.php') ? '<link rel="stylesheet" href="../css/cover.css">' : null; ?>
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,700%7CPatua+One%7CPermanent+Marker%7CModak%7CJosefin+Sans:700%7CPoppins&display=swap"
              rel="stylesheet">
    <?php } ?>

    <!-- favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="../img/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="../img/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../img/favicon/favicon-16x16.png">
    <link rel="manifest" href="../img/favicon/site.webmanifest">

    <?php if ($_SERVER['PHP_SELF'] === '/index.php') { ?>
        <!-- Structured Data -->
        <script type="application/ld+json">
            {
                "@context": "http://schema.org",
                "@type": "WebSite",
                "name": "Maxwell Power",
                "description": "<?= "$pageDescription $pageDescriptionAppend"; ?>",
                "url": "https://www.maxtpower.com"
            }

        </script>
        <script type="application/ld+json">
            {
                "@context": "http://schema.org",
                "@type": "Person",
                "@id": "https://www.maxtpower.com/#person",
                "address": {
                    "@type": "PostalAddress",
                    "addressLocality": "Sturgeon County",
                    "addressRegion": "AB",
                    "addressCountry": "Canada"
                },
                "givenName": "Maxwell",
                "additionalName": "Thomas",
                "familyName": "Power",
                "alternateName": "Max Power",
                "email": "hello@maxtpower.com",
                "telephone": "+1(855)268-2111",
                "birthPlace": {
                    "@type": "Place",
                    "address": {
                        "@type": "PostalAddress",
                        "addressLocality": "St.John's",
                        "addressRegion": "NF",
                        "addressCountry": "Canada"
                    }
                },
                "gender": "male",
                "nationality": "Canadian",
                "url": "https://www.maxtpower.com",
                "sameAs": [
                    "https://www.facebook.com/maxtpower",
                    "https://www.linkedin.com/in/maxwellpower",
                    "https://www.gab.com/maxp",
                    "https://github.com/maxwellpower",
                    "https://www.pinterest.com/maxtpower",
                    "https://www.instagram.com/maxwelltpower",
                    "https://gitlab.com/mpower",
                    "https://gitlab.com/maxtpower",
                    "https://www.twitter.com/maxwelltpower",
                    "https://keybase.io/maxpower",
                    "https://www.buymeacoffee.com/maxp",
                    "https://www.paypal.me/maxtpower",
                    "https://www.maxwellpower.ca",
                    "https://www.maxpower.co"
                ],
                "image": "https://www.maxtpower.com/img/profile.jpg",
                "Description": "Full Stack Developer/Telecom Engineer/Champion of Customer Success",
                "knowsAbout": [
                    "PHP",
                    "Linux",
                    "NodeJS",
                    "JavaScript",
                    "Windows",
                    "Git",
                    "Telecom",
                    "Customer Success",
                    "Project Management",
                    "Account Management",
                    "Customer Service"
                ],
                "jobTitle": "Technical Account Manager",
                "worksFor": [
                    {
                        "@type": "Organization",
                        "name": "GitLab",
                        "url": "https://about.gitlab.com",
                        "sameAs": [
                            "https://twitter.com/gitlab",
                            "https://www.facebook.com/gitlab",
                            "https://www.linkedin.com/company/gitlab-com"
                        ]
                    }
                ],
                "owns": [
                    {
                        "name": "Acuparse",
                        "description": "AcuRite Access/smartHUB and IP Camera Processing, Display, and Upload.",
                        "url": "https://www.acuparse.com",
                        "sameAs": [
                            "https://gitlab.com/acuparse",
                            "https://github.com/acuparse",
                            "https://bitbucket.com/acuparse"
                        ]
                    }
                ],
                "knowsLanguage": [
                    "English",
                    "French"
                ],
                "height": "71 inches"
            }
        </script>
    <?php } ?>
</head>
<body>
