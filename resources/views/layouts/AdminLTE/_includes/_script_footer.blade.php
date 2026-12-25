		<!-- jQuery UI 1.11.4 -->
		<script src="{{ asset('assets/adminlte/bower_components/jquery-ui/jquery-ui.min.js') }}"></script>
		<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
		<script>
		  $.widget.bridge('uibutton', $.ui.button);
		</script>
		<!-- Bootstrap 3.3.7 -->
		<script src="{{ asset('assets/adminlte/bower_components/bootstrap/dist/js/bootstrap.min.js') }}"></script>
		<!-- datepicker -->
		<script src="{{ asset('assets/adminlte/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>
		<!-- iCheck -->
		<script src="{{ asset('assets/adminlte/plugins/iCheck/icheck.min.js') }}"></script>
		<!-- Slimscroll -->
		<script src="{{ asset('assets/adminlte/bower_components/jquery-slimscroll/jquery.slimscroll.min.js') }}"></script>
		<!-- FastClick -->
		<script src="{{ asset('assets/adminlte/bower_components/fastclick/lib/fastclick.js') }}"></script>
		<!-- adminlte App -->
		<script src="{{ asset('assets/adminlte/dist/js/adminlte.min.js') }}"></script>
		<!-- adminlte for demo purposes -->
		<script src="{{ asset('assets/adminlte/dist/js/demo.js') }}"></script>
		<!-- Select2 -->
		<script src="{{ asset('assets/adminlte/bower_components/select2/dist/js/select2.full.min.js') }}"></script>
		<!-- Mask -->
		
		<script type="text/javascript"> 
	      $(document).ready( function() {
	        $('#flash_message').delay(3000).fadeOut();
	      });
	    </script>

		

		@yield('layout_js')