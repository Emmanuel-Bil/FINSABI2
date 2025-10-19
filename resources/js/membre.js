document.addEventListener('DOMContentLoaded', function () {
    $('#wizard').steps({
        headerTag: 'legend',
        bodyTag: 'fieldset',
        transitionEffect: 'fade',
        autoFocus: true,
        labels: {
            finish: 'Enregistrer',
            next: 'Suivant',
            previous: 'Précédent'
        },
        onFinished: function () {
            submitMembreForm();
        }
    });

    function submitMembreForm() {
        let form = document.querySelector('#membreWizardForm');
        let formData = new FormData(form);

        fetch(form.action || form.dataset.url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            },
            body: formData
        })
            .then(response => {
                if (!response.ok) throw response;
                return response.json();
            })
            .then(data => {
                alert('✅ ' + data.message);
                window.location.reload();
            })
            .catch(async error => {
                let msg = "Erreur lors de l'enregistrement.";
                if (error.json) {
                    const err = await error.json();
                    if (err.errors) {
                        msg = Object.values(err.errors).join("\n");
                    }
                }
                alert(msg);
            });
    }
});
