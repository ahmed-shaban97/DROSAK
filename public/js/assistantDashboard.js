// public/js/dashboard.js

document.addEventListener('DOMContentLoaded', function () {

    // Attendance Chart
    const ctxAttendance = document.getElementById('attendanceChart')?.getContext('2d');
    if (ctxAttendance) {
        const presentGrad = ctxAttendance.createLinearGradient(0, 0, 0, 320);
        presentGrad.addColorStop(0, 'rgba(25, 135, 84, 0.95)');
        presentGrad.addColorStop(1, 'rgba(25, 135, 84, 0.45)');

        const absentGrad = ctxAttendance.createLinearGradient(0, 0, 0, 320);
        absentGrad.addColorStop(0, 'rgba(220, 53, 69, 0.95)');
        absentGrad.addColorStop(1, 'rgba(220, 53, 69, 0.45)');

        new Chart(ctxAttendance, {
            type: 'doughnut',
            data: {
                labels: ['Present', 'Absent'],
                datasets: [{
                    data: [
                        // هتيجي من Blade → لازم نحطها كـ data attribute أو global variable
                        window.attendanceData?.present ?? 0,
                        window.attendanceData?.absent ?? 0
                    ],
                    backgroundColor: [presentGrad, absentGrad],
                    borderWidth: 0,
                    hoverOffset: 24
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, padding: 20, font: { size: 14, weight: 500 } }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15,15,15,0.88)',
                        padding: 12,
                        cornerRadius: 10,
                        displayColors: false
                    }
                },
                animation: { animateScale: true, animateRotate: true }
            },
            plugins: [{
                id: 'centerPercentage',
                afterDatasetsDraw(chart) {
                    const total = chart.data.datasets[0].data.reduce((a, b) => a + b, 0) || 1;
                    const present = chart.data.datasets[0].data[0] || 0;
                    const percent = Math.round((present / total) * 100);
                    document.getElementById('presentPercent').textContent = percent + '%';
                }
            }]
        });
    }

    // Content Breakdown Chart
    const ctxContent = document.getElementById('contentChart')?.getContext('2d');
    if (ctxContent) {
        const grad1 = ctxContent.createLinearGradient(0, 0, 0, 300);
        grad1.addColorStop(0, '#0d6efd'); grad1.addColorStop(1, 'rgba(13,110,253,0.5)');

        const grad2 = ctxContent.createLinearGradient(0, 0, 0, 300);
        grad2.addColorStop(0, '#ffc107'); grad2.addColorStop(1, 'rgba(255,193,7,0.5)');

        const grad3 = ctxContent.createLinearGradient(0, 0, 0, 300);
        grad3.addColorStop(0, '#6f42c1'); grad3.addColorStop(1, 'rgba(111,66,193,0.5)');

        new Chart(ctxContent, {
            type: 'bar',
            data: {
                labels: ['Lesson', 'Assignment', 'Exam'],
                datasets: [{
                    label: 'Count',
                    data: window.contentStats || [0, 0, 0],
                    backgroundColor: [grad1, grad2, grad3],
                    borderRadius: 12,
                    borderSkipped: false,
                    barThickness: 36,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } }
                }
            }
        });
    }
});
