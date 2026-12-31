  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
    <script src="/assets/js/jquery-3.6.0.min.js"></script>
    <script src="/assets/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/jquery.appear.js"></script>
    <script src="/assets/js/swiper-bundle.min.js"></script>
    <script src="/assets/js/progress-bar.min.js"></script>
    <script src="/assets/js/circle-progress.js"></script>
    <script src="/assets/js/isotope.pkgd.min.js"></script>
    <script src="/assets/js/imagesloaded.pkgd.min.js"></script>
    <script src="/assets/js/magnific-popup.min.js"></script>
    <script src="/assets/js/count-to.js"></script>
    <script src="/assets/js/jquery.scrolla.min.js"></script>
    <script src="/assets/js/ScrollOnReveal.js"></script>
    <!-- <script src="/assets/js/YTPlayer.min.js"></script> -->
    <script src="/assets/js/validnavs.js?v=3"></script>
    <script src="/assets/js/gsap.js"></script>
    <script src="/assets/js/ScrollTrigger.min.js"></script>
    <script src="/assets/js/SplitText.min.js"></script>
    <script src="/assets/js/main.js?v=2"></script>

  <!-- Main JS File -->
<script src="/assets/js/main.js"></script>
<script>
    // Initialize Feather icons
   // feather.replace();
    if(window.location.href.indexOf("commerce") > 0)
    {
        $("#commerce").addClass("active");
    }
    else if(window.location.href.indexOf("construction") > 0)
    {
        $("#construction").addClass("active");
    }
    else if(window.location.href.indexOf("rentals") > 0)
    {
        $("#rentals").addClass("active");
    }
    else if(window.location.href.indexOf("about") > 0)
    {
        $("#about").addClass("active");
    }
    else if(window.location.href.indexOf("contact") > 0)
    {
        $("#contact").addClass("active");
    }
    else
    {
        $("#home").addClass("active");
    }
</script>