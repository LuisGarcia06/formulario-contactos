const form = document.querySelector('form');
const first_name = document.getElementById('first_name').value;

form.addEventListener('submit', function (e) {
    e.preventDefault();
    limpiarError(document.getElementById('first_name'));
    limpiarError(document.getElementById('last_name'));
    limpiarError(document.getElementById('email'));
    limpiarError(document.querySelector('.query-field > div'));
    limpiarError(document.getElementById('message'));
    limpiarError(document.getElementById('consent'));

    const firstName = document.getElementById('first_name').value.trim();
    const lastname = document.getElementById('last_name').value.trim();
    const email = document.getElementById('email').value.trim();
    const querytype = document.querySelector('input[name="query_type"]:checked')?.value;
    const message = document.getElementById('message').value.trim();
    const checkbox = document.getElementById('consent').checked;




    let hasErrors = false;

    if (firstName === '') {
        mostrarError(document.getElementById('first_name'), 'This field is required');
        hasErrors = true;
    }

    if (lastname === '') {
        mostrarError(document.getElementById('last_name'), 'This field is required');
        hasErrors = true
    }

    if (email === '') {
        mostrarError(document.getElementById('email'), 'This field is required');
        hasErrors = true
    } else {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
        if (!emailRegex.test(email)) {
            mostrarError(document.getElementById('email'), 'Please enter a valid email');
            hasErrors = true

        }
    }

    if (!querytype) {
        const queryContainer = document.querySelector('.query-field > div');
        const errorSpan = queryContainer.nextElementSibling;
        errorSpan.textContent = 'Please select a query type';
        hasErrors = true;
    }

    if (message === '') {
        mostrarError(document.getElementById('message'), 'This field is required');
        hasErrors = true
    }

    if (!checkbox) {
        const consentInput = document.getElementById('consent');
        const checkboxField = consentInput.closest('.checkbox-field');
        const errorSpan = checkboxField.querySelector('.error-message');
        errorSpan.textContent = 'To submit this form, please consent to being contacted';
        hasErrors = true;
    }

    if(!hasErrors){
    // Mostrar mensaje de éxito
    const successMessage = document.getElementById('successMessage');
    successMessage.classList.add('show');
    
    // Limpiar el formulario
    form.reset();
    
    // Ocultar mensaje después de 5 segundos
    setTimeout(function() {
        successMessage.classList.remove('show');
    }, 5000);
    
    // NO enviar todavía (para probar)
    // form.submit();
}


})



function mostrarError(input, mensaje) {
    input.classList.add('input-error');


    const errorSpan = input.nextElementSibling;

    errorSpan.textContent = mensaje;

}


function limpiarError(input,) {
    input.classList.remove('input-error');

    const errorSpan = input.nextElementSibling;

    errorSpan.textContent = '';
}


