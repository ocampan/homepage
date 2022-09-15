<!-- Footer -->

<footer class="container-fluid bg-secondary">
    <div class="row" id="footer_nav_links">
        <div class="col-auto mx-auto">
            <div class="btn-group flex-wrap" role="group" aria-label="Footer Links">
                <button class="btn btn-large btn-secondary"
                        onclick="location.href='/'">
                    <i class="fa-solid fa-home" aria-hidden="true"></i> Home
                </button>
                <button class="btn btn-large btn-secondary"
                        onclick="location.href='/news'">
                    <i class="fa-solid fa-newspaper" aria-hidden="true"></i> News
                </button>
                <button class="btn btn-large btn-secondary"
                        onclick="location.href='/portfolio'">
                    <i class="fa-solid fa-briefcase" aria-hidden="true"></i> Portfolio
                </button>
                <button class="btn btn-large btn-secondary"
                        onclick="location.href='/contact'">
                    <i class="fa-solid fa-envelope" aria-hidden="true"></i> Contact
                </button>
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-auto mx-auto text-light">
            <p>Copyright &copy; <?= date("Y"); ?> Ocampan Holdings Corp.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-auto mx-auto">
            <ul class="list-unstyled text-center text-light">
                <li><i class="fa-solid fa-phone"></i> <a class="link-light" href="tel:+17806522311">(780) 652-2311</a> /
                    <a class="link-light" href="tel:+18552682111">(855) 268-2111</a></li>
                <li><i class="fa-solid fa-envelope"></i> <a class="link-light" href="mailto:hello@ocampan.com">hello@ocampan.com</a>
                </li>
            </ul>
        </div>
    </div>

</footer>

<!-- JS -->
<script src="../js/jquery/jquery.min.js"></script>
<script defer src="../js/bootstrap/bootstrap.bundle.min.js"></script>
<script async src="../js/fontawesome/all.min.js"></script>
<script defer src="../js/instantpage/instantpage.js"></script>

</body>
</html>
