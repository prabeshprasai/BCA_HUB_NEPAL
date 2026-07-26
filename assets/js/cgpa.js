const rows = document.getElementById("cgpaRows");
const addButton = document.getElementById("addSemester");
let semesterNumber = 0;

function calculateCgpa() {
    let totalCredits = 0;
    let totalPoints = 0;

    document.querySelectorAll(".cgpa-data-row").forEach((row) => {
        const gpa = Number(row.querySelector(".semester-gpa").value) || 0;
        const credits = Number(row.querySelector(".semester-credits").value) || 0;

        totalCredits += credits;
        totalPoints += gpa * credits;
    });

    const cgpa = totalCredits > 0 ? totalPoints / totalCredits : 0;

    document.getElementById("cgpaCredits").textContent = totalCredits.toFixed(1);
    document.getElementById("cgpaPoints").textContent = totalPoints.toFixed(2);
    document.getElementById("cgpaResult").textContent = cgpa.toFixed(2);
}

function addRow() {
    semesterNumber += 1;

    const row = document.createElement("div");
    row.className = "calculator-row cgpa cgpa-data-row";
    row.innerHTML = `
        <input type="text" value="Semester ${semesterNumber}">
        <input class="semester-gpa" type="number" min="0" max="4" step="0.01" placeholder="3.50">
        <input class="semester-credits" type="number" min="0" step="0.5" placeholder="18">
        <button class="remove-row" type="button">×</button>
    `;

    row.querySelectorAll("input").forEach((input) => {
        input.addEventListener("input", calculateCgpa);
    });

    row.querySelector(".remove-row").addEventListener("click", () => {
        row.remove();
        calculateCgpa();
    });

    rows.appendChild(row);
}

addButton?.addEventListener("click", addRow);

for (let i = 0; i < 8; i += 1) addRow();
