(async () => {
  const a = document.getElementById("downloadsChart"),
    b = document.getElementById("resourceTypesChart");
  if (!a || typeof Chart === "undefined") return;
  const d = await (await fetch("analytics-data.php")).json();
  new Chart(a, {
    type: "line",
    data: {
      labels: d.daily.map((x) => x.day),
      datasets: [
        {
          label: "Downloads",
          data: d.daily.map((x) => x.total),
          tension: 0.3,
          fill: false,
        },
      ],
    },
    options: { responsive: true, plugins: { legend: { display: false } } },
  });
  new Chart(b, {
    type: "doughnut",
    data: {
      labels: d.types.map((x) => x.resource_type.replace("_", " ")),
      datasets: [{ data: d.types.map((x) => x.total) }],
    },
    options: { responsive: true },
  });
})();
