document.addEventListener('DOMContentLoaded', function () {

    // ── Attendance Today Chart ───────────────────────────────────────────────
    const attendanceCtx = document.getElementById('attendanceChart')?.getContext('2d');
    if (attendanceCtx) {
        const attendanceData = window.attendanceData || { present: 0, absent: 0 };
        const total = attendanceData.present + attendanceData.absent;
        const presentPercent = total > 0 ? Math.round((attendanceData.present / total) * 100) : 0;

        document.getElementById('presentPercent').textContent = presentPercent + '%';

        new Chart(attendanceCtx, {
            type: 'doughnut',
            data: {
                labels: ['Present', 'Absent'],
                datasets: [{
                    data: [attendanceData.present, attendanceData.absent],
                    backgroundColor: ['rgba(40, 167, 69, 0.85)', 'rgba(220, 53, 69, 0.85)'],
                    borderColor: ['rgba(40, 167, 69, 1)', 'rgba(220, 53, 69, 1)'],
                    borderWidth: 1,
                    cutout: '70%'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { font: { size: 13 }, padding: 20, usePointStyle: true } },
                }
            }
        });
    }

    // ── Content Breakdown Chart ──────────────────────────────────────────────
    const contentCtx = document.getElementById('contentChart')?.getContext('2d');
    if (contentCtx) {
        const contentStats = window.contentStats || [0, 0, 0];

        new Chart(contentCtx, {
            type: 'doughnut',
            data: {
                labels: ['Lessons', 'Assignments', 'Exams'],
                datasets: [{
                    data: contentStats,
                    backgroundColor: [
                        'rgba(13, 110, 253, 0.7)',
                        'rgba(255, 193, 7, 0.7)',
                        'rgba(111, 66, 193, 0.7)'
                    ],
                    borderColor: [
                        'rgba(13, 110, 253, 1)',
                        'rgba(255, 193, 7, 1)',
                        'rgba(111, 66, 193, 1)'
                    ],
                    borderWidth: 1,
                    cutout: '65%'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { font: { size: 13 }, padding: 15, boxWidth: 12 } },
                }
            }
        });
    }
});
