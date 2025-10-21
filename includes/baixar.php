<!-- Formulário Separado para Download do PDF -->
<form method="POST" action="" id="pdfForm" class="mt-3">
    <input type="hidden" name="name">
    <input type="hidden" name="email">
    <input type="hidden" name="phone">
    <input type="hidden" name="address">
    <input type="hidden" name="objective">
    <input type="hidden" name="education">
    <input type="hidden" name="experience">
    <input type="hidden" name="skills">
    <input type="hidden" name="languages">
    <input type="hidden" name="template">
    <input type="hidden" name="generate_pdf" value="1">
    <div class="card">
        <div class="card-body text-center">
            <button type="submit" class="btn btn-success btn-lg" id="downloadButton" <?php echo !$generated ? 'disabled' : ''; ?>>
                <i class="bi bi-download"></i> Baixar PDF
            </button>
        </div>
    </div>
</form>