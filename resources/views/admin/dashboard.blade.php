@extends('layouts.admin')

@section('content')
<style>
    .bento-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        grid-auto-rows: minmax(120px, auto);
        gap: 1.25rem;
    }

    @media (max-width: 1280px) {
        .bento-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 640px) {
        .bento-grid {
            grid-template-columns: 1fr;
        }
        .bento-card {
            grid-column: span 1 !important;
            grid-row: span 1 !important;
            padding: 1.25rem !important;
        }
    }
</style>

<div class="bento-grid">
    <!-- Main Welcome Card -->
    <div class="bento-card" style="grid-column: span 3; background: var(--primary-gradient); display: flex; justify-content: space-between; align-items: center; overflow: hidden; position: relative;">
        <div style="z-index: 2;">
            <h1 style="font-size: 2.25rem; font-weight: 800; margin-bottom: 0.5rem; letter-spacing: -1px;">System Overview</h1>
            <p style="opacity: 0.9; font-size: 1.1rem;">Store activity is up 12.4% this week. Great job, <span id="welcome-name">Admin</span>!</p>
        </div>
        <div style="z-index: 2;">
            <button style="background: white; color: #6366f1; border: none; padding: 0.8rem 1.5rem; border-radius: 12px; font-weight: 700; cursor: pointer; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                Generate Report
            </button>
        </div>
        <!-- Decorative Circle -->
        <div style="position: absolute; right: -50px; top: -50px; width: 200px; height: 200px; background: rgba(255,255,255,0.1); border-radius: 50%; padding: 20px;">
           <div style="width: 100%; height: 100%; border: 20px solid rgba(255,255,255,0.05); border-radius: 50%;"></div>
        </div>
    </div>

    <!-- Live Status -->
    <div class="bento-card" style="grid-column: span 1; grid-row: span 1; display: flex; flex-direction: column; justify-content: center; align-items: center; border: 1px solid rgba(16, 185, 129, 0.3); background: rgba(16, 185, 129, 0.05);">
        <div style="width: 12px; height: 12px; background: #10b981; border-radius: 50%; box-shadow: 0 0 15px #10b981; margin-bottom: 1rem;"></div>
        <div style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 0.25rem;">Servers Status</div>
        <div style="font-size: 1.5rem; font-weight: 800; color: #10b981;">Operational</div>
    </div>

    <!-- Performance Chart Section -->
    <div class="bento-card" style="grid-column: span 2; grid-row: span 2;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 1rem; font-weight: 700;">Revenue Stream</h3>
            <div style="display: flex; gap: 0.5rem;">
                <span style="width: 8px; height: 8px; border-radius: 50%; background: #6366f1; display: inline-block; margin-top: 5px;"></span>
                <span style="font-size: 0.75rem; color: var(--text-secondary);">Direct Sales</span>
            </div>
        </div>
        <div style="height: 180px; position: relative; margin-top: 1rem;">
            <canvas id="neoChart"></canvas>
        </div>
    </div>

    <!-- Quick Stats Bento -->
    <div class="bento-card" style="grid-column: span 1; grid-row: span 1; display: flex; flex-direction: column; justify-content: center;">
        <div style="color: #a855f7; font-size: 1.25rem; margin-bottom: 0.5rem;"><i class="fa-solid fa-bolt"></i></div>
        <div style="font-size: 1.5rem; font-weight: 800;">1.2k</div>
        <div style="color: var(--text-secondary); font-size: 0.8rem;">Total Orders</div>
    </div>

    <div class="bento-card" style="grid-column: span 1; grid-row: span 1; display: flex; flex-direction: column; justify-content: center;">
        <div style="color: #3b82f6; font-size: 1.25rem; margin-bottom: 0.5rem;"><i class="fa-solid fa-users-viewfinder"></i></div>
        <div style="font-size: 1.5rem; font-weight: 800;">45.2k</div>
        <div style="color: var(--text-secondary); font-size: 0.8rem;">Store Visits</div>
    </div>

    <!-- Activity Log -->
    <div class="bento-card" style="grid-column: span 2; grid-row: span 1;">
        <h3 style="font-size: 1rem; font-weight: 700; margin-bottom: 1.25rem;">Pulse Check</h3>
        <div style="display: flex; gap: 0.75rem; overflow-x: auto; padding-bottom: 0.5rem;">
            <div style="min-width: 150px; background: var(--surface-accent); padding: 1rem; border-radius: 20px;">
                <div style="font-size: 0.75rem; color: #ef4444; margin-bottom: 0.5rem;">Stock Alert</div>
                <div style="font-weight: 600; font-size: 0.9rem;">MacBook Air M3</div>
                <div style="font-size: 0.75rem; color: var(--text-secondary);">Only 2 left</div>
            </div>
            <div style="min-width: 150px; background: var(--surface-accent); padding: 1rem; border-radius: 20px;">
                <div style="font-size: 0.75rem; color: #10b981; margin-bottom: 0.5rem;">New Sale</div>
                <div style="font-weight: 600; font-size: 0.9rem;">iPhone 15 Pro</div>
                <div style="font-size: 0.75rem; color: var(--text-secondary);">Recieved $999</div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions Table Style -->
    <div class="bento-card" style="grid-column: span 4; grid-row: span 2; padding: 1.75rem; overflow-x: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; min-width: 600px;">
            <h3 style="font-size: 1.1rem; font-weight: 700;">Global Transactions</h3>
            <a href="#" style="color: #6366f1; text-decoration: none; font-size: 0.85rem; font-weight: 600;">View Ledger</a>
        </div>
        <table style="width: 100%; border-collapse: separate; border-spacing: 0 0.75rem; margin-top: -0.75rem; min-width: 600px;">
            <thead>
                <tr style="text-align: left; color: var(--text-primary); font-size: 0.85rem; background: rgba(var(--surface-rgba), 0.6); ">
                    <th style="padding: 1rem; border-radius: 12px 0 0 12px;">ID</th>
                    <th style="padding: 1rem;">ENTITY</th>
                    <th style="padding: 1rem;">DATE</th>
                    <th style="padding: 1rem;">AMOUNT</th>
                    <th style="padding: 1rem;">STATUS</th>
                    <th style="padding: 1rem; border-radius: 0 12px 12px 0;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                <tr style="background: rgba(255,255,255,0.02); border-radius: 20px;">
                    <td style="padding: 1.25rem 1rem; border-radius: 16px 0 0 16px; font-weight: 600;">#TX-9901</td>
                    <td style="padding: 1.25rem 1rem; display: flex; align-items: center; gap: 0.75rem;">
                        <div style="width: 32px; height: 32px; border-radius: 50%; background: #c084fc;"></div>
                        <span>Alex Turner</span>
                    </td>
                    <td style="padding: 1.25rem 1rem;">Mar 16, 2026</td>
                    <td style="padding: 1.25rem 1rem; font-weight: 700;">$1,420.00</td>
                    <td style="padding: 1.25rem 1rem;"><span style="color: #10b981; background: rgba(16, 185, 129, 0.1); padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">Settled</span></td>
                    <td style="padding: 1.25rem 1rem; border-radius: 0 16px 16px 0;"><i class="fa-solid fa-ellipsis" style="cursor: pointer;"></i></td>
                </tr>
                <tr style="background: rgba(255,255,255,0.02); border-radius: 20px;">
                    <td style="padding: 1.25rem 1rem; border-radius: 16px 0 0 16px; font-weight: 600;">#TX-9902</td>
                    <td style="padding: 1.25rem 1rem; display: flex; align-items: center; gap: 0.75rem;">
                        <div style="width: 32px; height: 32px; border-radius: 50%; background: #60a5fa;"></div>
                        <span>Emily Blunt</span>
                    </td>
                    <td style="padding: 1.25rem 1rem;">Mar 15, 2026</td>
                    <td style="padding: 1.25rem 1rem; font-weight: 700;">$890.50</td>
                    <td style="padding: 1.25rem 1rem;"><span style="color: #fbbf24; background: rgba(251, 191, 36, 0.1); padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">Escrow</span></td>
                    <td style="padding: 1.25rem 1rem; border-radius: 0 16px 16px 0;"><i class="fa-solid fa-ellipsis" style="cursor: pointer;"></i></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Set user name
    const storedUser = JSON.parse(localStorage.getItem('user'));
    if (storedUser) {
        document.getElementById('welcome-name').innerText = storedUser.name;
    }

    // Modern Chart Function
    let myChart = null;
    window.renderChart = function() {
        const ctx = document.getElementById('neoChart').getContext('2d');
        const accentColor = getComputedStyle(document.body).getPropertyValue('--accent').trim() || '#6366f1';
        
        if (myChart) {
            myChart.destroy();
        }

        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, accentColor + '66'); // 40% opacity
        gradient.addColorStop(1, accentColor + '00'); // 0% opacity

        myChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['01', '02', '03', '04', '05', '06', '07', '08', '09', '10'],
                datasets: [{
                    data: [35, 45, 30, 60, 55, 80, 70, 95, 85, 110],
                    borderColor: accentColor,
                    borderWidth: 4,
                    fill: true,
                    backgroundColor: gradient,
                    tension: 0.4,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: accentColor,
                    pointHoverBorderColor: 'white',
                    pointHoverBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    duration: 1000,
                    easing: 'easeInOutQuart'
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: getComputedStyle(document.body).getPropertyValue('--surface').trim(),
                        titleColor: accentColor,
                        bodyColor: getComputedStyle(document.body).getPropertyValue('--text-primary').trim(),
                        padding: 10,
                        displayColors: false
                    }
                },
                scales: {
                    y: {
                        display: false,
                        grid: { display: false },
                        min: 0,
                        suggestedMax: 150 
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: getComputedStyle(document.body).getPropertyValue('--text-secondary').trim(), font: { size: 10 } }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index',
                }
            }
        });
    }

    // Initial render
    renderChart();
</script>
@endsection
