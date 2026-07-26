<?php
declare(strict_types=1);

$pageTitle = 'CGPA Calculator | BCA Hub Nepal';
$base = '';
require __DIR__ . '/includes/public-header.php';
?>
<main>
<section class="page-hero">
    <div class="container">
        <span class="badge">Academic Calculator</span>
        <h1>CGPA Calculator</h1>
        <p>Enter semester GPAs and semester credits to calculate your cumulative GPA.</p>
    </div>
</section>

<section class="section">
    <div class="container calculator-shell">
        <section class="tool-card">
            <div class="calculator-heading">
                <div><h2>Semester results</h2><p>CGPA is calculated using weighted semester credits.</p></div>
                <button class="btn btn-light" id="addSemester">+ Add Semester</button>
            </div>

            <div class="calculator-table" id="cgpaRows">
                <div class="calculator-row cgpa header">
                    <span>Semester</span><span>GPA</span><span>Total Credits</span><span></span>
                </div>
            </div>

            <div class="calculator-result">
                <div><small>Total Credits</small><strong id="cgpaCredits">0</strong></div>
                <div><small>Total Grade Points</small><strong id="cgpaPoints">0.00</strong></div>
                <div class="main-result"><small>Your CGPA</small><strong id="cgpaResult">0.00</strong></div>
            </div>
        </section>
    </div>
</section>
</main>
<script src="assets/js/cgpa.js"></script>
<?php require __DIR__ . '/includes/public-footer.php'; ?>
