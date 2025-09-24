<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/moment.min.js"></script>
<script src="assets/js/jquery.overlayScrollbars.min.js"></script>
<script src="assets/js/custom-scrollbar.js"></script>
<!-- <script src="assets/js/apexcharts.min.js"></script> -->
<!-- <script src="assets/js/patients.js"></script> -->
<!-- <script src="assets/js/treatment.js"></script> -->
<!-- <script src="assets/js/available-beds.js"></script>
<script src="assets/js/earnings.js"></script> -->
<!-- <script src="assets/js/gender-age.js"></script> -->
<!-- <script src="assets/js/claims.js"></script> -->
<script src="assets/js/custom.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
<script>
    (() => {
        'use strict'

        const forms = document.querySelectorAll('.needs-validation')

        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }

                form.classList.add('was-validated')
            }, false)
        })
    })()
</script>
<script>
    new TomSelect("#tom-select", {
        create: true,
        sortField: {
            field: "text"
        }
    });
</script>