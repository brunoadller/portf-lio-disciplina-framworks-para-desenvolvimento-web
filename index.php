<!DOCTYPE html>
<html lang="en">
    <?php include('layouts/header.php')?>
<body>
    <div class="container d-flex flex-column align-items-center justify-content-center min-vh-100">
  <div class="card shadow p-4 w-100" style="max-width: 450px;">
    <h3 class="text-center mb-4 text-primary">Descubra seu Signo</h3>

    <form id="signo-form" method="POST" action="show_zodiac_sign.php">
      <div class="mb-3">
        <label for="data_nascimento" class="form-label fw-semibold">Data de Nascimento</label>
        <input type="date" id="data_nascimento" name="data_nascimento" class="form-control" required>
      </div>

      <div class="d-grid">
        <button type="submit" class="btn btn-primary fw-semibold">Consultar</button>
      </div>
    </form>
  </div>
</div>
<script>
  // Quando a página for carregada, limpa o campo de data
  window.onload = function() {
    document.getElementById('data_nascimento').value = '';
  };
</script>
</body>
</html>