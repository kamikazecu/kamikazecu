(function () {
  const montoInput = document.getElementById('montoOriginal');
  const totalCobrado = document.getElementById('totalCobrado');
  const montoEnviado = document.getElementById('montoEnviado');

  if (!montoInput || !totalCobrado || !montoEnviado) return;

  const updatePreview = () => {
    const monto = parseFloat(montoInput.value || '0');
    const cobro = monto + monto * 0.01;
    const envio = monto - monto * 0.01;
    totalCobrado.textContent = cobro.toFixed(2);
    montoEnviado.textContent = envio.toFixed(2);
  };

  montoInput.addEventListener('input', updatePreview);
  updatePreview();
})();
