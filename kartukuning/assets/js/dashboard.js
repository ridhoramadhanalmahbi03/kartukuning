// =====================================
// DASHBOARD.JS
// Sistem Informasi AK-1
// =====================================

document.addEventListener("DOMContentLoaded", () => {

    console.log("Dashboard JS Loaded");

    initChart();

    initCounter();

});


// =====================================
// CHART
// =====================================

function initChart() {

    const canvas = document.getElementById("pengajuanChart");

    if (!canvas) return;

    const ctx = canvas.getContext("2d");

    new Chart(ctx, {

        type: "line",

        data: {

            labels: [

                "Jan",
                "Feb",
                "Mar",
                "Apr",
                "Mei",
                "Jun"

            ],

            datasets: [{

                label: "Pengajuan AK-1",

                data: [

                    12,
                    19,
                    8,
                    15,
                    25,
                    30

                ],

                borderColor: "#2563eb",

                backgroundColor: "rgba(37,99,235,.15)",

                fill: true,

                borderWidth: 3,

                tension: .4,

                pointRadius: 5,

                pointHoverRadius: 8

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            animation: {

                duration: 1200

            },

            plugins: {

                legend: {

                    display: false

                }

            },

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {

                        stepSize: 5

                    }

                }

            }

        }

    });

}



// =====================================
// COUNTER CARD
// =====================================

function initCounter() {

    const numbers = document.querySelectorAll(".card-info h3");

    numbers.forEach(item => {

        const target = Number(item.innerText);

        let current = 0;

        const speed = target / 40;

        const timer = setInterval(() => {

            current += speed;

            if (current >= target) {

                item.innerText = target;

                clearInterval(timer);

            } else {

                item.innerText = Math.floor(current);

            }

        }, 25);

    });

}



// =====================================
// MENU ACTIVE
// =====================================

const menu = document.querySelectorAll(".sidebar-menu a");

menu.forEach(item=>{

    item.addEventListener("click",function(){

        menu.forEach(x=>x.classList.remove("active"));

        this.classList.add("active");

    });

});




// =====================================
// TOGGLE SIDEBAR
// =====================================

const toggle = document.querySelector(".menu-toggle");

const sidebar = document.querySelector(".sidebar");

if(toggle){

    toggle.onclick=function(){

        sidebar.classList.toggle("collapse");

    }

}