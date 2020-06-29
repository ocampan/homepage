<?php
$pageTitle = 'Portfolio';
$pageDescription = 'Project Portfolio of';
include 'inc/loader.php';
include 'inc/header.php';
include 'inc/nav.php';
?>
    <section class="container page-start">
        <div class="row">
            <div class="col">
                <h1 class="page-header text-center">Current Projects</h1>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-8 mx-auto contact text-center">
                <h2>Open Source</h2>
                <ul class="list-group">
                    <li class="list-group-item"><a href="https://www.acuparse.com">Acuparse - Acurite Weather
                            Processing</a></li>
            </div>
        </div>
        <div class="row">
            <div class="col-8 mx-auto contact text-center">
                <h2>GitLab</h2>
                <ul class="list-group">
                    <li class="list-group-item"><a href="https://gitlab.com/mpower/gitlab-gke-demo">Deploy GitLab to
                            Google Kubernetes Engine</a></li>
                    <li class="list-group-item"><a href="https://gitlab.com/mpower/gl-debian-docker">Deploy GitLab on
                            Debian using Docker</a></li>
                </ul>
            </div>
        </div>
    </section>
<?php
include 'inc/footer.php';
