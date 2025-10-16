 <!--   Core JS Files   -->
 <!-- Tambahkan di paling atas -->

 <script src="{{ asset('template-admin/assets/js/core/popper.min.js') }}"></script>
 <script src="{{ asset('template-admin/assets/js/core/bootstrap.bundle.min.js') }}"></script>

 <script src="{{ asset('template-admin/assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
 <script src="{{ asset('template-admin/assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
 <script src="{{ asset('template-admin/assets/js/plugins/chartjs.min.js') }}"></script>
 <script>
     var win = navigator.platform.indexOf('Win') > -1;
     if (win && document.querySelector('#sidenav-scrollbar')) {
         var options = {
             damping: '0.5'
         }
         Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
     }
 </script>
 <!-- Github buttons -->
 <script async defer src="https://buttons.github.io/buttons.js"></script>
 <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
 <script src="{{ asset('template-admin/assets/js/material-dashboard.min.js') }}"></script>

 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
 @yield('scripts')



 <script>
     document.getElementById('logoutButton').addEventListener('click', function(e) {
         e.preventDefault();
         Swal.fire({
             title: 'Logout?',
             text: "Anda yakin ingin keluar dari akun?",
             icon: 'warning',
             showCancelButton: true,
             confirmButtonColor: '#d33',
             cancelButtonColor: '#aaa',
             confirmButtonText: 'Ya, logout'
         }).then((result) => {
             if (result.isConfirmed) {
                 document.getElementById('logoutForm').submit();
             }
         });
     });
 </script>

 <script>
     $(document).ready(function() {
         $('#datatable').DataTable({
             responsive: true,
             language: {
                 search: "Cari:",
                 lengthMenu: "Tampilkan _MENU_ data per halaman",
                 zeroRecords: "Data tidak ditemukan",
                 info: "Menampilkan halaman _PAGE_ dari _PAGES_",
                 infoEmpty: "Data kosong",
                 infoFiltered: "(difilter dari total _MAX_ data)"
             }
         });
     });
 </script>
