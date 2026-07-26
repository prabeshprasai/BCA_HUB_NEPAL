const rows = document.getElementById("gpaRows");
const addButton = document.getElementById("addSubject");
let subjectNumber = 0;

function calculateGpa() {
    let totalCredits = 0;
    let totalPoints = 0;

    document.querySelectorAll(".gpa-data-row").forEach((row) => {
        const credit = Number(row.querySelector(".credit").value) || 0;
        const grade = Number(row.querySelector(".grade").value) || 0;

        totalCredits += credit;
        totalPoints += credit * grade;
    });

    const gpa = totalCredits > 0 ? totalPoints / totalCredits : 0;

    document.getElementById("totalCredits").textContent = totalCredits.toFixed(1);
    document.getElementById("totalPoints").textContent = totalPoints.toFixed(2);
    document.getElementById("gpaResult").textContent = gpa.toFixed(2);
}

function addRow() {
    subjectNumber += 1;

    const row = document.createElement("div");
    row.className = "calculator-row gpa-data-row";
    row.innerHTML = `
        <input type="text" placeholder="Subject ${subjectNumber}">
        <input class="credit" type="number" min="0" step="0.5" placeholder="3">
        <input class="grade" type="number" min="0" max="4" step="0.01" placeholder="4.00">
        <button class="remove-row" type="button">×</button>
    `;

    row.querySelectorAll("input").forEach((input) => {
        input.addEventListener("input", calculateGpa);
    });

    row.querySelector(".remove-row").addEventListener("click", () => {
        row.remove();
        calculateGpa();
    });

    rows.appendChild(row);
}

addButton?.addEventListener("click", addRow);

for (let i = 0; i < 5; i += 1) addRow();
