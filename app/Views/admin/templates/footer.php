                </div>
                <!-- /.container-fluid -->

                </div>
                <!-- End of Main Content -->

                <!-- Footer -->
                <footer class="sticky-footer bg-white">
                    <div class="container my-auto">
                        <div class="copyright text-center my-auto">
                            <span>Copyright &copy; Sistem Pakar Diabetes <?= date('Y') ?> -
                                <a href="<?= base_url('/admin/profile') ?>" class="text-primary">Tim Pengembang</a>
                            </span>
                        </div>
                    </div>
                </footer>
                <!-- End of Footer -->

                </div>
                <!-- End of Content Wrapper -->

                </div>
                <!-- End of Page Wrapper -->

                <!-- Scroll to Top Button-->
                <a class="scroll-to-top rounded" href="#page-top">
                    <i class="fas fa-angle-up"></i>
                </a>

                <!-- Bootstrap 4 JavaScript -->
                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

                <!-- Core plugin JavaScript-->
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>

                <!-- Custom scripts for all pages-->
                <script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/js/sb-admin-2.min.js">
                </script>

                <!-- Page level plugins -->
                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

                <script>
// Global Search Functionality
$(document).ready(function() {
    const searchInput = $('#globalSearch');
    const searchResults = $('#searchResults');

    // Sample search data (in real application, this would come from AJAX)
    const searchData = [{
            title: 'Gejala - Sering Haus',
            url: '<?= base_url('/admin/gejala') ?>',
            type: 'Gejala'
        },
        {
            title: 'Penyakit - Diabetes Tipe 1',
            url: '<?= base_url('/admin/penyakit') ?>',
            type: 'Penyakit'
        },
        {
            title: 'Basis Pengetahuan - G001',
            url: '<?= base_url('/admin/basis-pengetahuan') ?>',
            type: 'Basis Pengetahuan'
        },
        {
            title: 'Riwayat Diagnosis - DIA-20231201',
            url: '<?= base_url('/admin/riwayat') ?>',
            type: 'Riwayat'
        },
        {
            title: 'User - Administrator',
            url: '<?= base_url('/admin/users') ?>',
            type: 'User'
        }
    ];

    searchInput.on('input', function() {
        const query = $(this).val().toLowerCase().trim();

        if (query.length === 0) {
            searchResults.hide();
            return;
        }

        const filteredResults = searchData.filter(item =>
            item.title.toLowerCase().includes(query) ||
            item.type.toLowerCase().includes(query)
        );

        displaySearchResults(filteredResults);
    });

    function displaySearchResults(results) {
        searchResults.empty();

        if (results.length === 0) {
            searchResults.append(
                '<div class="search-result-item text-muted">Tidak ada hasil ditemukan</div>'
            );
        } else {
            results.forEach(result => {
                const item = $(
                    `<div class="search-result-item">
                            <div class="font-weight-bold">${result.title}</div>
                            <small class="text-muted">${result.type}</small>
                        </div>`
                );

                item.on('click', function() {
                    window.location.href = result.url;
                });

                searchResults.append(item);
            });
        }

        searchResults.show();
    }

    // Hide search results when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.search-form').length) {
            searchResults.hide();
        }
    });

    // Handle search form submission
    $('.search-form').on('submit', function(e) {
        e.preventDefault();
        const query = searchInput.val().trim();
        if (query) {
            // Redirect to search page or perform search
            alert('Fungsi pencarian untuk: ' + query);
            // window.location.href = '/admin/search?q=' + encodeURIComponent(query);
        }
    });

    // Auto hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert').alert('close');
    }, 5000);

    // Sidebar active state
    const currentPath = window.location.pathname;
    $('.nav-item').removeClass('active');

    if (currentPath.includes('/gejala')) {
        $('.nav-item a[href*="/gejala"]').parent().addClass('active');
    } else if (currentPath.includes('/penyakit')) {
        $('.nav-item a[href*="/penyakit"]').parent().addClass('active');
    } else if (currentPath.includes('/basis-pengetahuan')) {
        $('.nav-item a[href*="/basis-pengetahuan"]').parent().addClass('active');
    } else if (currentPath.includes('/users')) {
        $('.nav-item a[href*="/users"]').parent().addClass('active');
    } else if (currentPath.includes('/riwayat')) {
        $('.nav-item a[href*="/riwayat"]').parent().addClass('active');
    } else if (currentPath.includes('/profile')) {
        $('.nav-item a[href*="/profile"]').parent().addClass('active');
    } else {
        $('.nav-item a[href*="/dashboard"]').parent().addClass('active');
    }

    // Sidebar toggle functionality
    $('#sidebarToggle, #sidebarToggleTop').on('click', function(e) {
        e.preventDefault();
        $('body').toggleClass('sidebar-toggled');
        $('#wrapper').toggleClass('toggled');

        // Adjust topbar margin when sidebar toggled
        if ($('#wrapper').hasClass('toggled')) {
            $('.topbar').css('margin-left', '0');
            $('#sidebarToggle i').removeClass('fa-angle-left').addClass('fa-angle-right');
        } else {
            $('.topbar').css('margin-left', '250px');
            $('#sidebarToggle i').removeClass('fa-angle-right').addClass('fa-angle-left');
        }
    });

    // Close sidebar when clicking on mobile
    $(document).on('click', function(e) {
        if ($(window).width() < 768) {
            if (!$('#sidebar-wrapper').is(e.target) && $('#sidebar-wrapper').has(e.target).length ===
                0 &&
                $('#wrapper').hasClass('toggled')) {
                $('#wrapper').removeClass('toggled');
                $('.topbar').css('margin-left', '0');
            }
        }
    });

    // Handle window resize
    $(window).on('resize', function() {
        if ($(window).width() > 768) {
            $('#wrapper').removeClass('toggled');
            $('.topbar').css('margin-left', '250px');
        } else {
            $('#wrapper').addClass('toggled');
            $('.topbar').css('margin-left', '0');
        }
    });

    // Logout confirmation
    $('#logoutForm').on('submit', function(e) {
        if (!confirm('Apakah Anda yakin ingin logout?')) {
            e.preventDefault();
        }
    });
});
                </script>

                </body>

                </html>