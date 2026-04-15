<?php
// CEK PARAMETER MSG
if (isset($_GET['msg'])) {

    $msg = $_GET['msg'];

    // DEFAULT
    $text = "";
    $icon = "success";

    // KONDISI
    if ($msg == 'tambah') {
        $text = "Tugas berhasil ditambahkan";
    } elseif ($msg == 'edit') {
        $text = "Tugas berhasil diupdate";
    } elseif ($msg == 'hapus') {
        $text = "Tugas berhasil dihapus";
    } elseif ($msg == 'login') {
        $text = "Login berhasil!";
    } elseif ($msg == 'logout') {
        $text = "Berhasil logout!";
    } elseif ($msg == 'gagal') {
        $text = "Username atau password salah!";
        $icon = "error";
    }
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
Swal.fire({
    icon: '<?= $icon ?>',
    title: '<?= $text ?>',
}).then(() => {
    window.history.replaceState(null, null, window.location.pathname);
});
</script>
<?php } ?>