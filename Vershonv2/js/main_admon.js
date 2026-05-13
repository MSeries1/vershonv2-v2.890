
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($months); ?>,
            datasets: [{
                label: 'Ventas (MXN)',
                data: <?php echo json_encode($sales); ?>,
                borderColor: '#c92a7e',
                tension: 0.1
            }]
        }
    });
