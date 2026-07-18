    </div><!-- /.content-inner -->
</main><!-- /.content-area -->
</div><!-- /.main-wrapper -->

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Custom JS -->
<script src="<?= base_url('assets/js/app.js'); ?>"></script>

<?php if ($this->session->flashdata('success')): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '<?= $this->session->flashdata('success'); ?>',
        showConfirmButton: false,
        timer: 2500,
        background: '#1a1d29',
        color: '#e4e6f0',
        customClass: { popup: 'swal-dark' }
    });
</script>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: '<?= $this->session->flashdata('error'); ?>',
        showConfirmButton: true,
        background: '#1a1d29',
        color: '#e4e6f0',
        customClass: { popup: 'swal-dark' }
    });
</script>
<?php endif; ?>

<?php if ($this->session->flashdata('warning')): ?>
<script>
    Swal.fire({
        icon: 'warning',
        title: 'Perhatian!',
        text: '<?= $this->session->flashdata('warning'); ?>',
        showConfirmButton: true,
        background: '#1a1d29',
        color: '#e4e6f0',
        customClass: { popup: 'swal-dark' }
    });
</script>
<?php endif; ?>

<!-- Notification Polling -->
<script>
$(document).ready(function() {
    function fetchNotifications() {
        $.ajax({
            url: "<?= base_url('notification/get_unread'); ?>",
            type: "GET",
            dataType: "json",
            success: function(response) {
                if(response && response.status === 'success') {
                    if(response.count > 0) {
                        let badgeCount = response.count > 99 ? '99+' : response.count;
                        if($('.notification-badge').length) {
                            $('.notification-badge').text(badgeCount).show();
                        } else {
                            // If badge doesn't exist yet, prepend it to the icon
                            $('.notification-dropdown > button').append('<span class="notification-badge">'+badgeCount+'</span>');
                        }
                    } else {
                        $('.notification-badge').hide();
                    }
                }
            }
        });
    }

    // Hanya polling jika user sudah login (ditandai dengan adanya user dropdown header)
    if($('.user-dropdown').length > 0) {
        setInterval(fetchNotifications, 30000); // 30 detik
    }
});
</script>

<!-- Real-time Clock Script -->
<script>
function updateClock() {
    const clockElement = document.getElementById('realtimeClock');
    if (!clockElement) return;

    const now = new Date();
    const options = { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    };
    
    // Formatting Indonesian style manually or using Locale if available
    try {
        const timeString = now.toLocaleDateString('id-ID', options);
        clockElement.querySelector('span').textContent = timeString;
    } catch (e) {
        clockElement.querySelector('span').textContent = now.toLocaleString();
    }
}

// Initial call
updateClock();
// Update every second
setInterval(updateClock, 1000);
</script>

</body>
</html>
