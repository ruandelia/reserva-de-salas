(function () {
  function initAuth() {
    if (sessionStorage.getItem('logado')) {
      document.body.classList.add('user-logado');
    } 
  }

  function initModal() {
    var modal = document.getElementById('modal-nova-reserva');
    var abrirBtns = document.querySelectorAll('.abrir-modal-nova-reserva');
    var fecharOverlay = document.getElementById('fechar-modal-nova-reserva');
    var fecharBtn = document.getElementById('fechar-modal-nova-reserva-btn');
    var cancelarBtn = document.getElementById('cancelar-modal-nova-reserva');
    var form = document.getElementById('form-nova-reserva');

    if (!modal || !abrirBtns.length) return;

    function abrirModal() {
      modal.classList.add('modal--aberto');
      modal.setAttribute('aria-hidden', 'false');
      abrirBtns.forEach(function (btn) { btn.setAttribute('aria-expanded', 'true'); });
      document.body.style.overflow = 'hidden';
    }

    function fecharModal() {
      modal.classList.remove('modal--aberto');
      modal.setAttribute('aria-hidden', 'true');
      abrirBtns.forEach(function (btn) { btn.setAttribute('aria-expanded', 'false'); });
      document.body.style.overflow = '';
    }

    abrirBtns.forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        abrirModal();
      });
    });

    fecharOverlay.addEventListener('click', fecharModal);
    if (fecharBtn) fecharBtn.addEventListener('click', fecharModal);
    if (cancelarBtn) cancelarBtn.addEventListener('click', fecharModal);

    modal.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') fecharModal();
    });

    var selectSala = document.getElementById('nova-reserva-sala');
    var inputData = document.getElementById('nova-reserva-data');
    var inputHoraInicio = document.getElementById('nova-reserva-hora-inicio');
    var inputHoraFim = document.getElementById('nova-reserva-hora-fim');
    var urlSalas = modal && modal.getAttribute('data-url-salas');

    function atualizarSalas() {
      if(!selectSala || !urlSalas) return;

      var data = inputData && inputData.value ? inputData.value.trim() : '';
      var hi = inputHoraInicio && inputHoraInicio.value ? inputHoraInicio.value.trim() : '';
      var hf = inputHoraFim && inputHoraFim.value ? inputHoraFim.value.trim() : '';
      var placeholder = "Selecione data e horário primeiro";

      if (data === '' || hi === '' || hf <= hi) {
        selectSala.innerHTML = '<option value="">' + placeholder + '</option>';
        return;
      }

      // Monta a URL com os parâmetros codificados para evitar problemas com caracteres especiais
      var url = urlSalas + '&data=' + encodeURIComponent(data) + '&hora_inicio=' + encodeURIComponent(hi) + '&hora_fim=' + encodeURIComponent(hf);
      fetch(url)
        .then(function (r) { return r.json(); }) // Assume que a resposta é JSON
        .then(function (salas) {

          selectSala.innerHTML = '<option value="">Selecione uma sala</option>';
          salas.forEach(function (sala) {
            var option = document.createElement('option');
            option.value = sala.id;
            option.textContent = sala.nome;
            selectSala.appendChild(option);
          });
        })
        .catch(function () {
          selectSala.innerHTML = '<option value="">' + placeholder + '</option>';
        }); 
    }

    if (inputData) inputData.addEventListener('change', atualizarSalas);
    if (inputHoraInicio) inputHoraInicio.addEventListener('change', atualizarSalas);
    if (inputHoraFim) inputHoraFim.addEventListener('change', atualizarSalas);

    /* if (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        fecharModal();
        form.reset();
      });
    } */
  }

  function init() {
    initAuth();
    initModal();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
