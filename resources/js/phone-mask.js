import IMask from 'imask';

document.addEventListener('DOMContentLoaded', function () {
    var form = document.querySelector('#requestForm');

    if (form) {
        var submitButton = form.querySelector('button[type="submit"]');
        var phoneInput = document.getElementById('phone');
        var required = document.querySelectorAll('[required]');

        if (phoneInput) {
            var phoneMask = IMask(phoneInput, {
                mask: '+{7}(000)000-00-00',
                required: true
            });

            phoneInput.addEventListener('blur', function() {
                phoneMask.masked.isComplete ? this.classList.remove('is-invalid', 'border-red-500', 'text-red-500') : this.classList.add('is-invalid', 'border-red-500', 'text-red-500');     
                disabledButton(submitButton);   
            });
        }

        required.forEach(function(input) {
            input.addEventListener('blur', function() {
                if (input.value.trim() === '') {
                    input.classList.add('is-invalid','border-red-500', 'text-red-500');
                } else {
                    input.classList.remove('is-invalid','border-red-500', 'text-red-500');
                }

                disabledButton(submitButton);
            });
        });
    }
});

function disabledButton(submitButton) {
    if (submitButton){
        if (document.querySelectorAll('.is-invalid').length > 0) {
            submitButton.disabled = true;  
        } else {
            submitButton.disabled = false;   
        }
    }
}
