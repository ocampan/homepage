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
            <div class="col mx-auto text-center">
                <h2>Open Source</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-3 mx-auto text-center">
                <div class="card">
                    <img class="card-img-top img-fluid" src="img/portfolio/acuparse.png" alt="Acuparse">
                    <div class="card-body">
                        <h5 class="card-title">Acuparse</h5>
                        <p class="card-text">AcuRite Access/smartHUB and IP Camera Processing, Display, and Upload</p>
                        <a href="https://www.acuparse.com" class="btn btn-primary">Project Site</a>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col mx-auto text-center">
                <h2>GitLab Tools</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-6 mx-auto text-center">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Google Kubernetes</h5>
                        <p class="card-text">Deploy GitLab to
                            Google Kubernetes Engine</p>
                        <a href="https://gitlab.com/mpower/gitlab-gke-demo" class="btn btn-primary">View Repository</a>
                    </div>
                </div>
            </div>
            <div class="col-6 mx-auto text-center">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Docker</h5>
                        <p class="card-text">Deploy GitLab on
                            Debian using Docker</p>
                        <a href="https://gitlab.com/mpower/gl-debian-docker" class="btn btn-primary">View Repository</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php
include 'inc/footer.php';
