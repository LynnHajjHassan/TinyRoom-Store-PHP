/*
This file draws the fixed-size administrator graphs with Chart.js.
The fixed chart area prevents the page from becoming very tall or slow.
*/

// This waits until the HTML page is ready.
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    // Stop here when Chart.js or the PHP graph data did not load.
    if (typeof Chart === 'undefined' || !window.tinyRoomCharts) {
        return;
    }

    // This checks if a graph has at least one number larger than zero.
    function hasUsefulData(values) {
        return Array.isArray(values) && values.some(function (value) {
            return Number(value) > 0;
        });
    }

    // This shows an easy message when there is no information to graph yet.
    function showEmptyMessage(canvas, message) {
        if (!canvas) {
            return;
        }

        canvas.hidden = true;
        const messageBox = document.createElement('p');
        messageBox.className = 'chart-empty';
        messageBox.textContent = message;
        canvas.parentElement.appendChild(messageBox);
    }

    const categoryCanvas = document.getElementById('category-chart');
    const categoryData = window.tinyRoomCharts.categories;

    if (categoryCanvas && hasUsefulData(categoryData.values)) {
        // This creates the product category bar graph.
        new Chart(categoryCanvas, {
            type: 'bar',
            data: {
                labels: categoryData.labels,
                datasets: [{
                    label: 'Products',
                    data: categoryData.values,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                resizeDelay: 120,
                animation: { duration: 350 },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    } else {
        showEmptyMessage(categoryCanvas, 'There are no active product records to graph yet.');
    }

    const orderCanvas = document.getElementById('order-chart');
    const orderData = window.tinyRoomCharts.orders;

    if (orderCanvas && hasUsefulData(orderData.values)) {
        // This creates the order status doughnut graph.
        new Chart(orderCanvas, {
            type: 'doughnut',
            data: {
                labels: orderData.labels,
                datasets: [{
                    label: 'Orders',
                    data: orderData.values,
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                resizeDelay: 120,
                animation: { duration: 350 },
                cutout: '58%',
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    } else {
        showEmptyMessage(
            orderCanvas,
            'No orders have been placed yet. A graph will appear after a test checkout.'
        );
    }
});
