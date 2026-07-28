<?php
declare(strict_types=1);

$pageTitle = 'Cover Page Generator | BCA Hub Nepal';
$base = '';
require __DIR__ . '/includes/public-header.php';
?>
<main>
    <section class="page-hero">
        <div class="container">
            <span class="badge">Academic Tool</span>
            <h1>Assignment Cover-Page Generator</h1>
            <p>Enter your information, preview the page, and print or save it as a PDF.</p>
        </div>
    </section>

    <section class="section">
        <div class="container cover-layout">
            <section class="tool-card no-print">
                <h2>Cover details</h2>
                <div class="tool-grid">
                    <label>College name<input id="collegeName" value="Tribhuvan University"></label>
                    <label>Campus / College<input id="campusName" placeholder="Your college name"></label>
                    <label>Assignment title<input id="assignmentTitle" placeholder="Assignment title"></label>
                    <label>Subject name<input id="coverSubject" placeholder="Subject name"></label>
                    <label>Subject code<input id="coverCode" placeholder="Subject code"></label>
                    <label>Submitted by<input id="studentName" placeholder="Student full name"></label>
                    <label>Symbol / Roll number<input id="rollNumber" placeholder="Roll number"></label>
                    <label>Semester<input id="coverSemester" placeholder="Semester"></label>
                    <label>Submitted to<input id="teacherName" placeholder="Teacher name"></label>
                    <label>Submission date<input id="submissionDate" type="date"></label>
                </div>
                <button class="btn btn-primary btn-lg" id="printCover">Print / Save PDF</button>
            </section>

            <section class="cover-preview" id="coverPreview">
                <div class="cover-logo">
                    <img src="assets/icons/images/tu-images.png" alt="Tribhuvan University Logo">
                </div>
                <h2 id="previewCollege">Tribhuvan University</h2>
                <h3 id="previewCampus">Your College Name</h3>

                <div class="cover-title">
                    <span>Assignment</span>
                    <h1 id="previewTitle">Assignment Title</h1>
                </div>

                <div class="cover-subject">
                    <strong id="previewSubject">Subject Name</strong>
                    <span id="previewCode">Subject Code</span>
                </div>

                <div class="cover-info-grid">
                    <div>
                        <small>Submitted By</small>
                        <strong id="previewStudent">Student Name</strong>
                        <span id="previewRoll">Roll Number</span>
                        <span id="previewSemester">Semester</span>
                    </div>
                    <div>
                        <small>Submitted To</small>
                        <strong id="previewTeacher">Teacher Name</strong>
                        <span id="previewDate">Submission Date</span>
                    </div>
                </div>


            </section>
        </div>
    </section>
</main>
<script src="assets/js/cover.js"></script>
<?php require __DIR__ . '/includes/public-footer.php'; ?>