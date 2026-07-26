<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <a class="brand footer-brand" href="<?= e($base ?? '') ?>index.php">
                <span class="brand-mark">B</span>
                <span><strong>BCA Hub Nepal</strong><small>TU BCA Learning Platform</small></span>
            </a>
            <p>Notes, lab sheets, past questions, calculators, and student tools in one place.</p>
        </div>
        <div>
            <h4>Resources</h4>
            <a href="<?= e($base ?? '') ?>notes.php">Notes</a>
            <a href="<?= e($base ?? '') ?>labsheets.php">Lab Sheets</a>
            <a href="<?= e($base ?? '') ?>past-questions.php">Past Questions</a>
        </div>
        <div>
            <h4>Tools</h4>
            <a href="<?= e($base ?? '') ?>cover-generator.php">Cover Generator</a>
            <a href="<?= e($base ?? '') ?>gpa-calculator.php">GPA Calculator</a>
            <a href="<?= e($base ?? '') ?>cgpa-calculator.php">CGPA Calculator</a>
        </div>
    </div>
    <div class="container copyright">© <?= date('Y') ?> BCA Hub Nepal.</div>
</footer>
<script src="<?= e($base ?? '') ?>assets/js/main.js"></script>
<script src="<?= e($base ?? '') ?>assets/js/dark-mode.js"></script>
<script src="<?= e($base ?? '') ?>assets/js/autocomplete.js"></script>
<script src="<?= e($base ?? '') ?>assets/js/notifications.js"></script>
<script src="<?= e($base ?? '') ?>assets/js/pwa.js"></script>
</body>
</html>
