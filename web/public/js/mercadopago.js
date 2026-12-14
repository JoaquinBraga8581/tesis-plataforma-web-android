document.querySelectorAll('.btn-comprar').forEach(btn => {
    btn.addEventListener('click', function() {
                if (!window.USER_LOGGED) {
            window.location.href = window.LOGIN_URL;
            return;
        }
        const product = {
            title: this.dataset.nombre,
            quantity: 1,
            unit_price: 1.00,
            description: this.dataset.descripcion,
            picture_url: this.dataset.imagen,
            currency_id: "ARS"
        };
        const payer = {};
        const curso_id = this.dataset.id;

        fetch(window.MERCADO_PAGO_ROUTE, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": window.CSRF_TOKEN
            },
            body: JSON.stringify({
                product: [product],
                payer: payer,
                curso_id: curso_id 
            })
        })
        .then(res => res.json())
        .then(res => {
            console.log(res); 
            if (res.init_point) {
                window.location.href = res.init_point;
            } else {
                alert('Error al crear la preferencia de pago');
            }
        })
        .catch(() => alert('Error al conectar con el servidor'));
    });
});