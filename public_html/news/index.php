<?php
$pageTitle = 'News';
$pageDescription = 'Ocampan Holdings News Feed';

include '../inc/loader.php';
include '../inc/header.php';
include '../inc/nav.php';
include 'fcn/parsedown.php';
$Parsedown = new Parsedown();
?>
    <section class="container page-start">
        <div class="row">
            <div class="col">
                <h1 class="page-header text-center">News Feed</h1>
            </div>
        </div>
        <hr>
        <?php
        $dir = new DirectoryIterator(dirname('../news/posts/*'));
        foreach ($dir as $fileinfo) {
            if (!$fileinfo->isDot()) {
                $post = file_get_contents('../news/posts/' . $fileinfo->getFilename());
                ?>
                <div class="row">
                    <div class="col mx-auto text-center">
                        <?= $Parsedown->text($post); ?>
                    </div>
                </div>

                <?php
            }
        }
        ?>
    </section>
<?php
include '../inc/footer.php';
