const bindings = {
    collegeName: ["previewCollege", "Tribhuvan University"],
    campusName: ["previewCampus", "Your College Name"],
    assignmentTitle: ["previewTitle", "Assignment Title"],
    coverSubject: ["previewSubject", "Subject Name"],
    coverCode: ["previewCode", "Subject Code"],
    studentName: ["previewStudent", "Student Name"],
    rollNumber: ["previewRoll", "Roll Number"],
    coverSemester: ["previewSemester", "Semester"],
    teacherName: ["previewTeacher", "Teacher Name"],
    submissionDate: ["previewDate", "Submission Date"]
};

Object.entries(bindings).forEach(([inputId, [previewId, fallback]]) => {
    const input = document.getElementById(inputId);
    const preview = document.getElementById(previewId);

    if (!input || !preview) return;

    input.addEventListener("input", () => {
        let value = input.value.trim();

        if (input.type === "date" && value) {
            value = new Date(value + "T00:00:00").toLocaleDateString();
        }

        preview.textContent = value || fallback;
    });
});

document.getElementById("printCover")?.addEventListener("click", () => {
    window.print();
});
