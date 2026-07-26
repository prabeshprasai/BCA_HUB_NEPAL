<?php
declare(strict_types=1);

$pageTitle = 'GPA Calculator | BCA Hub Nepal';
$base = '';
require __DIR__ . '/includes/public-header.php';
?>
<main>
<section class="page-hero">
    <div class="container">
        <span class="badge">Academic Calculator</span>
        <h1>Semester GPA Calculator</h1>
        <p>Add subjects, credits, and grade points to calculate your GPA.</p>
    </div>
</section>

<section class="section">
    <div class="container calculator-shell">
        <section class="tool-card">
            <div class="calculator-heading">
                <div><h2>Subject details</h2><p>GPA = total credit points ÷ total credits</p></div>
                <button class="btn btn-light" id="addSubject">+ Add Subject</button>
            </div>

            <div class="calculator-table" id="gpaRows">
                <div class="calculator-row header">
                    <span>Subject</span><span>Credit</span><span>Grade Point</span><span></span>
                </div>
            </div>

            <div class="calculator-result">
                <div><small>Total Credits</small><strong id="totalCredits">0</strong></div>
                <div><small>Total Credit Points</small><strong id="totalPoints">0.00</strong></div>
                <div class="main-result"><small>Your GPA</small><strong id="gpaResult">0.00</strong></div>
            </div>
        </section>
    </div>
</section>
</main>
<script src="assets/js/gpa.js"></script>
<?php require __DIR__ . '/includes/public-footer.php'; ?>
