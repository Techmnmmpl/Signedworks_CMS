<!-- ======= Footer ======= -->
  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; 2025 Copyright <strong><span>SignedWorks</span></strong>. All Rights Reserved
    </div>
    <div class="credits">
      
    </div>
  </footer><!-- End Footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="{{url('backend/vendor/apexcharts/apexcharts.min.js')}}"></script>
  <script src="{{url('backend/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
  <script src="{{url('backend/vendor/chart.js/chart.umd.js')}}"></script>
  <script src="{{url('backend/vendor/echarts/echarts.min.js')}}"></script>
  <script src="{{url('backend/vendor/quill/quill.js')}}"></script>
  <script src="{{url('backend/vendor/simple-datatables/simple-datatables.js')}}"></script>
  <script src="{{url('backend/vendor/tinymce/tinymce.min.js')}}"></script>
  <script src="{{url('backend/vendor/php-email-form/validate.js')}}"></script>

  <!-- Template Main JS File -->
  <script src="{{url('backend/js/main.js')}}"></script>

  @if(session('success'))
  <script>
      Swal.fire({
          title: "Success!",
          text: "{{ session('success') }}",
          icon: "success",
          confirmButtonText: "OK"
      }).then(() => {
          window.location.href = "{{ url('/') }}";
      });
  </script>
  @endif


</body>

</html>