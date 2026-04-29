<?php
// Ganti sesuai base URL API kamu
$api_base_url = "https://api.ownize.app"; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Delete Account - Ownize</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.png" />
</head>
<body class="bg-light">
  <div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg p-4" style="max-width: 420px; width: 100%;">
      <h3 class="text-center mb-3">Delete Account</h3>
      
      <p class="text-muted" style="font-size: 14px;">
        Kami menghargai privasi dan kendali penuh Anda atas data pribadi. 
        Jika Anda memilih untuk menghapus akun, seluruh data yang terkait dengan akun ini 
        (termasuk profil, riwayat penggunaan, dan informasi pribadi lainnya) akan dihapus secara permanen dari sistem kami. 
        <br><br>
        Proses ini <strong>tidak dapat dibatalkan</strong>. Setelah akun dihapus, Anda tidak akan dapat mengakses kembali informasi atau layanan terkait.
        <br><br>
        Jika Anda mengalami kesulitan atau memiliki pertanyaan lebih lanjut, silakan hubungi admin kami:
        <br>📧 <a href="mailto:rcaphotoapp@gmail.com">rcaphotoapp@gmail.com</a>
        <br>📱 <a href="https://wa.me/6285156677639" target="_blank">+62 851 566-77639</a>
      </p>

      <!-- Form Login -->
      <form id="deleteForm">
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" id="email" class="form-control" placeholder="Masukkan Email" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" id="password" class="form-control" placeholder="Masukkan password" required>
        </div>
        <button type="submit" class="btn btn-danger w-100">Delete My Account</button>
      </form>

      <!-- Tempat tampilkan pesan -->
      <div id="message" class="mt-3 text-center"></div>
    </div>
  </div>

  <script>
    document.getElementById("deleteForm").addEventListener("submit", async function (e) {
      e.preventDefault();

      const email = document.getElementById("email").value;
      const password = document.getElementById("password").value;
      const messageDiv = document.getElementById("message");

      try {
        // 1. Login untuk mendapatkan token
        let loginResponse = await fetch("<?= $api_base_url ?>/auth/login", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ email, password })
        });

        if (!loginResponse.ok) {
          throw new Error("Login gagal. Cek email/password.");
        }

        let loginData = await loginResponse.json();
        const token = loginData.access_token; // sesuaikan key sesuai response API kamu

        // 2. Konfirmasi sebelum hapus
        if (!confirm("Apakah Anda yakin ingin menghapus akun ini? Proses tidak dapat dibatalkan.")) {
          return;
        }

        // 3. Panggil endpoint DELETE /me
        let deleteResponse = await fetch("<?= $api_base_url ?>/me", {
          method: "DELETE",
          headers: { 
            "Authorization": `Bearer ${token}`,
            "Content-Type": "application/json"
          }
        });

        if (!deleteResponse.ok) {
          throw new Error("Gagal menghapus akun.");
        }

        let deleteData = await deleteResponse.json();
        messageDiv.innerHTML = `<div class="alert alert-success">${deleteData.message}</div>`;

      } catch (err) {
        messageDiv.innerHTML = `<div class="alert alert-danger">${err.message}</div>`;
      }
    });
  </script>
</body>
</html>
