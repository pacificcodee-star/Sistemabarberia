/* Arma el mensaje de WhatsApp con el tipo de consulta elegido; funciona sin librerías. */
(() => {
    'use strict';

    const form = document.getElementById('contacto-form');
    if (!form) {
        return;
    }

    const select = document.getElementById('tipo-consulta');
    const detail = document.getElementById('detalle');
    const message = document.getElementById('mensaje-whatsapp');
    const business = form.dataset.business || 'mi negocio';
    const support = form.dataset.support || 'Turniqo';

    const update = () => {
        const option = select.options[select.selectedIndex];
        const reason = option ? option.textContent.trim() : 'una consulta';
        const extra = detail.value.trim();
        message.value = `Hola ${support}, necesito ayuda con ${business}: ${reason}.${extra ? ` ${extra}` : ''}`;
    };

    select.addEventListener('change', update);
    detail.addEventListener('input', update);
    update();
})();
