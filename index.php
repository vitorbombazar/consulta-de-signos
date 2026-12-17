
<?php include 'layouts/header.php'; ?>

<section>
    <h2>Descubra seu signo</h2>

    <form action="show_zodiac_sign.php" method="POST">
        <label for="birth_date">
            Informe sua data de nascimento:
        </label>

        <input
            type="date"
            id="birth_date"
            name="birth_date"
            required
        >

        <button type="submit">Consultar signo</button>
    </form>
</section>

<section class="catalogo-signos">
    <h2>Explore as constelações</h2>

    <div class="grade-signos">
        <button type="button" class="card-signo" data-signo="Áries">♈ Áries</button>
        <button type="button" class="card-signo" data-signo="Touro">♉ Touro</button>
        <button type="button" class="card-signo" data-signo="Gêmeos">♊ Gêmeos</button>
        <button type="button" class="card-signo" data-signo="Câncer">♋ Câncer</button>
        <button type="button" class="card-signo" data-signo="Leão">♌ Leão</button>
        <button type="button" class="card-signo" data-signo="Virgem">♍ Virgem</button>
        <button type="button" class="card-signo" data-signo="Libra">♎ Libra</button>
        <button type="button" class="card-signo" data-signo="Escorpião">♏ Escorpião</button>
        <button type="button" class="card-signo" data-signo="Sagitário">♐ Sagitário</button>
        <button type="button" class="card-signo" data-signo="Capricórnio">♑ Capricórnio</button>
        <button type="button" class="card-signo" data-signo="Aquário">♒ Aquário</button>
        <button type="button" class="card-signo" data-signo="Peixes">♓ Peixes</button>
    </div>

    <!-- Painel de informações do signo -->
    <div id="painel-signo" class="painel-signo" hidden>
        <button type="button" id="fechar-painel" class="fechar-painel">
            ×
        </button>

        <div id="painel-simbolo" class="painel-simbolo"></div>

        <h3 id="painel-nome"></h3>

        <p id="painel-periodo"></p>

        <p id="painel-descricao"></p>
    </div>
</section>

<script src="assets/js/signos.js"></script>

<?php include 'layouts/footer.php'; ?>
