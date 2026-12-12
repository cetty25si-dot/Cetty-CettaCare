(function ($) {
    "use strict";

    // Spinner
    var spinner = function () {
        setTimeout(function () {
            if ($('#spinner').length > 0) {
                $('#spinner').removeClass('show');
            }
        }, 1);
    };
    spinner();

    // Back to top button
    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $('.back-to-top').fadeIn('slow');
        } else {
            $('.back-to-top').fadeOut('slow');
        }
    });

    $('.back-to-top').click(function () {
        $('html, body').animate({ scrollTop: 0 }, 1500, 'easeInOutExpo');
        return false;
    });

    // Sidebar Toggler
    $('.sidebar-toggler').click(function () {
        $('.sidebar, .content').toggleClass("open");
        return false;
    });

    // Progress Bar
    $('.pg-bar').waypoint(function () {
        $('.progress .progress-bar').each(function () {
            $(this).css("width", $(this).attr("aria-valuenow") + '%');
        });
    }, { offset: '80%' });

    // Calendar
    $('#calender').datetimepicker({
        inline: true,
        format: 'L'
    });

    // Testimonials carousel
    $(".testimonial-carousel").owlCarousel({
        autoplay: true,
        smartSpeed: 1000,
        items: 1,
        dots: true,
        loop: true,
        nav: false
    });

    // ==========================================
    // PENGATURAN GRAFIK
    // ==========================================

    Chart.defaults.color = "#64748b";
    Chart.defaults.borderColor = "#dbeafe";

    // Mematikan animasi agar grafik tidak bergerak
    Chart.defaults.animation = false;

    // Palet warna biru
    var blueColors = [
        "rgba(37, 99, 235, 0.85)",
        "rgba(59, 130, 246, 0.80)",
        "rgba(96, 165, 250, 0.75)",
        "rgba(29, 78, 216, 0.75)",
        "rgba(147, 197, 253, 0.85)"
    ];

    // Mengambil data dari dashboard.blade.php
    var dashboardData = window.cettaCareDashboardData || {};

    var kategoriLabels = dashboardData.kategoriLabels || [];
    var kategoriValues = dashboardData.kategoriData || [];

    var statusLabels = dashboardData.statusLabels || [];
    var statusValues = dashboardData.statusData || [];

    // Warna diagram mengikuti jumlah kategori
    var kategoriColors = kategoriLabels.map(function (item, index) {
        return blueColors[index % blueColors.length];
    });

    // Jika belum ada data kategori
    if (kategoriLabels.length === 0) {
        kategoriLabels = ["Belum ada data"];
        kategoriValues = [0];
        kategoriColors = ["rgba(147, 197, 253, 0.85)"];
    }

    // Jika belum ada data status
    if (statusLabels.length === 0) {
        statusLabels = ["Belum ada data"];
        statusValues = [0];
    }

    // ==========================================
    // GRAFIK 1: PENGADUAN BERDASARKAN KATEGORI
    // ==========================================

    var canvas1 = $("#worldwide-sales").get(0);

    if (canvas1) {
        var ctx1 = canvas1.getContext("2d");

        new Chart(ctx1, {
            type: "bar",

            data: {
                labels: kategoriLabels,

                datasets: [{
                    label: "Jumlah Pengaduan",
                    data: kategoriValues,
                    backgroundColor: kategoriColors,
                    borderColor: "#1d4ed8",
                    borderWidth: 1,
                    borderRadius: 5
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: true,
                animation: false,

                plugins: {
                    legend: {
                        labels: {
                            color: "#475569"
                        }
                    }
                },

                scales: {
                    x: {
                        grid: {
                            color: "#eff6ff"
                        }
                    },

                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        },
                        grid: {
                            color: "#dbeafe"
                        }
                    }
                }
            }
        });
    }

    // ==========================================
    // GRAFIK 2: PENGADUAN BERDASARKAN STATUS
    // ==========================================

    var canvas2 = $("#salse-revenue").get(0);

    if (canvas2) {
        var ctx2 = canvas2.getContext("2d");

        new Chart(ctx2, {
            type: "line",

            data: {
                labels: statusLabels,

                datasets: [{
                    label: "Jumlah Pengaduan",
                    data: statusValues,
                    backgroundColor: "rgba(59, 130, 246, 0.20)",
                    borderColor: "#2563eb",
                    borderWidth: 3,
                    pointBackgroundColor: "#1d4ed8",
                    pointBorderColor: "#ffffff",
                    pointRadius: 5,
                    pointHoverRadius: 5,
                    tension: 0.4,
                    fill: true
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: true,
                animation: false,

                plugins: {
                    legend: {
                        labels: {
                            color: "#475569"
                        }
                    }
                },

                scales: {
                    x: {
                        grid: {
                            color: "#eff6ff"
                        }
                    },

                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        },
                        grid: {
                            color: "#dbeafe"
                        }
                    }
                }
            }
        });
    }

    // ==========================================
    // SINGLE LINE CHART
    // ==========================================

    var canvas3 = $("#line-chart").get(0);

    if (canvas3) {
        var ctx3 = canvas3.getContext("2d");

        new Chart(ctx3, {
            type: "line",

            data: {
                labels: [50, 60, 70, 80, 90, 100, 110, 120, 130, 140, 150],

                datasets: [{
                    label: "Sales",
                    fill: false,
                    backgroundColor: "#2563eb",
                    borderColor: "#2563eb",
                    pointBackgroundColor: "#1d4ed8",
                    borderWidth: 3,
                    tension: 0.3,
                    data: [7, 8, 8, 9, 9, 9, 10, 11, 14, 14, 15]
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: true,
                animation: false
            }
        });
    }

    // ==========================================
    // SINGLE BAR CHART
    // ==========================================

    var canvas4 = $("#bar-chart").get(0);

    if (canvas4) {
        var ctx4 = canvas4.getContext("2d");

        new Chart(ctx4, {
            type: "bar",

            data: {
                labels: ["Italy", "France", "Spain", "USA", "Argentina"],

                datasets: [{
                    backgroundColor: blueColors,
                    borderColor: "#1d4ed8",
                    borderWidth: 1,
                    borderRadius: 5,
                    data: [55, 49, 44, 24, 15]
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: true,
                animation: false
            }
        });
    }

    // ==========================================
    // PIE CHART
    // ==========================================

    var canvas5 = $("#pie-chart").get(0);

    if (canvas5) {
        var ctx5 = canvas5.getContext("2d");

        new Chart(ctx5, {
            type: "pie",

            data: {
                labels: ["Italy", "France", "Spain", "USA", "Argentina"],

                datasets: [{
                    backgroundColor: blueColors,
                    borderColor: "#ffffff",
                    borderWidth: 2,
                    data: [55, 49, 44, 24, 15]
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: true,
                animation: false
            }
        });
    }

    // ==========================================
    // DOUGHNUT CHART
    // ==========================================

    var canvas6 = $("#doughnut-chart").get(0);

    if (canvas6) {
        var ctx6 = canvas6.getContext("2d");

        new Chart(ctx6, {
            type: "doughnut",

            data: {
                labels: ["Italy", "France", "Spain", "USA", "Argentina"],

                datasets: [{
                    backgroundColor: blueColors,
                    borderColor: "#ffffff",
                    borderWidth: 2,
                    data: [55, 49, 44, 24, 15]
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: true,
                animation: false
            }
        });
    }

})(jQuery);
