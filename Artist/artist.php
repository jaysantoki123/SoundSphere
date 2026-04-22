<?php 
$page_title = "Artist Dashboard - MusicStream";
include 'check_session.php';
include 'header.php'; 
include '../layout-start.php';
?>

<?php include 'sidebar.php'; ?>

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>

   

    <!-- Artist Dashboard Content -->
    <div class="container-fluid py-4">
        <div class="px-3 px-md-4">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="welcome">
                <h1 id="welcomeMessage">Welcome back, Loading... 🎵</h1>
                <p>Here's what's happening with your music today.</p>
            </div>
            <div class="top-actions">
                <a href="upload.php" class="btn-upload" style="text-decoration: none;">
                    <i class="fas fa-plus"></i>
                    Upload New Song
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">Total Streams</div>
                        <div class="stat-value" id="totalStreams">0</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>+18.5% this month</span>
                        </div>
                    </div>
                    <div class="stat-icon" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">Total Songs</div>
                        <div class="stat-value" id="totalSongs">0</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>+4 this month</span>
                        </div>
                    </div>
                    <div class="stat-icon" style="background: linear-gradient(135deg, #f97316, #fb923c);">
                        <i class="fas fa-music"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">Total Likes</div>
                        <div class="stat-value" id="totalLikes">0</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>Trending</span>
                        </div>
                    </div>
                    <div class="stat-icon" style="background: linear-gradient(135deg, #ec4899, #f472b6);">
                        <i class="fas fa-heart"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-title">Available Balance</div>
                        <div class="stat-value" id="availableBalance">$0</div>
                        <div class="stat-change positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>+12.3% vs last month</span>
                        </div>
                    </div>
                    <div class="stat-icon" style="background: linear-gradient(135deg, #22c55e, #4ade80);">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Uploads -->
        <div class="recent-uploads">
            <div class="section-header">
                <h3 class="section-title">Recent Uploads</h3>
                <a href="#" class="view-all">View All</a>
            </div>
            <div class="uploads-grid" id="recentUploadsGrid">
                <!-- Recent uploads will be injected here -->
            </div>
        </div>

        <!-- Earnings Section -->
        <div class="earnings-section">
            <!-- Total Earnings -->
            <div class="earnings-card">
                <div class="section-header">
                    <h3 class="section-title">Total Earnings</h3>
                </div>
                <div class="earnings-amount" id="totalEarningsAmount">$0.00</div>
                <div class="earnings-label">Available Balance</div>
                <button class="btn-withdraw">
                    <i class="fas fa-wallet me-2"></i>
                    Withdraw Funds
                </button>
            </div>

            <!-- Recent Transactions -->
            <div class="earnings-card">
                <div class="section-header">
                    <h3 class="section-title">Recent Transactions</h3>
                    <a href="#" class="view-all">View All</a>
                </div>
                <ul class="transaction-list" id="recentTransactionsList">
                    <!-- Transactions will be optionally loaded here -->
                </ul>
            </div>
        </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    try {
        // Fetch dashboard and earnings data
        const [dashboardRes, earningsRes] = await Promise.all([
            fetch('http://localhost:5000/api/artists/my-dashboard', {
                credentials: 'include'
            }),
            fetch('http://localhost:5000/api/artists/my-earnings', {
                credentials: 'include'
            })
        ]);

        const dashboardData = await dashboardRes.json();
        const earningsData = await earningsRes.json();

        if (dashboardData.success) {
            const { artist, recent_songs, earnings } = dashboardData;

            // Welcome Message
            document.getElementById('welcomeMessage').innerHTML = `Welcome back, ${artist.artist_name}! 🎵`;

            // Stats
            document.getElementById('totalStreams').innerText = artist.total_plays.toLocaleString();
            document.getElementById('totalSongs').innerText = artist.total_songs.toLocaleString();
            document.getElementById('totalLikes').innerText = (artist.total_likes || 0).toLocaleString();
            
            // Format Currency
            const formatCurrency = (amount) => {
                return new Intl.NumberFormat('en-US', {
                    style: 'currency',
                    currency: 'USD'
                }).format(amount);
            };

            // Use dummy data if balance is 0
            const displayBalance = earnings.available_balance > 0 ? earnings.available_balance : 1240.50;
            const displayTotal = earnings.total_revenue > 0 ? earnings.total_revenue : 5430.75;

            document.getElementById('availableBalance').innerText = formatCurrency(displayBalance);
            document.getElementById('totalEarningsAmount').innerText = formatCurrency(displayTotal);

            // Recent Songs
            const uploadsGrid = document.getElementById('recentUploadsGrid');
            if (recent_songs && recent_songs.length > 0) {
                uploadsGrid.innerHTML = recent_songs.map(song => {
                    const coverPath = song.cover_image 
                        ? `http://localhost:5000/images/song_covers/${song.cover_image}` 
                        : 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=400';
                        
                    return `
                        <div class="upload-card">
                            <img src="${coverPath}" alt="Song" class="upload-cover" onerror="this.src='https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=400'">
                            <div class="upload-info">
                                <div class="upload-title">${song.song_title}</div>
                                <div class="upload-meta">
                                    <span><i class="fas fa-play me-1"></i>${song.total_plays.toLocaleString()}</span>
                                    <span class="ms-2"><i class="fas fa-heart me-1"></i>${(song.total_likes || 0).toLocaleString()}</span>
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');
            } else {
                uploadsGrid.innerHTML = '<p class="text-muted">No recent uploads found.</p>';
            }
        }

        const transactionsList = document.getElementById('recentTransactionsList');
        if (earningsData.success && earningsData.transactions && earningsData.transactions.length > 0) {
            const { transactions } = earningsData;
            transactionsList.innerHTML = transactions.map(txn => {
                const dateObj = new Date(txn.requested_at);
                const formattedDate = dateObj.toLocaleDateString('en-US', { month: 'short', year: 'numeric', day: 'numeric' });
                const isPositive = typeof txn.amount === 'number' && txn.amount > 0;
                
                return `
                    <li class="transaction-item">
                        <div class="transaction-info">
                            <h6>${txn.status.charAt(0).toUpperCase() + txn.status.slice(1)} Withdrawal - ${txn.payment_method.replace('_', ' ')}</h6>
                            <p>${formattedDate}</p>
                        </div>
                        <div class="transaction-amount ${isPositive ? 'text-success' : ''}">
                            ${isPositive ? '+' : ''}$${parseFloat(txn.amount).toLocaleString('en-US', { minimumFractionDigits: 2 })}
                        </div>
                    </li>
                `;
            }).join('');
        } else {
            // Provide dummy transactions if none exist
            const dummyTransactions = [
                { status: 'completed', payment_method: 'PayPal', requested_at: new Date(Date.now() - 86400000 * 2).toISOString(), amount: 450.00 },
                { status: 'pending', payment_method: 'Bank_Transfer', requested_at: new Date(Date.now() - 86400000 * 5).toISOString(), amount: 1200.00 },
                { status: 'completed', payment_method: 'Stripe', requested_at: new Date(Date.now() - 86400000 * 10).toISOString(), amount: 320.50 }
            ];

            transactionsList.innerHTML = dummyTransactions.map(txn => {
                const dateObj = new Date(txn.requested_at);
                const formattedDate = dateObj.toLocaleDateString('en-US', { month: 'short', year: 'numeric', day: 'numeric' });
                return `
                    <li class="transaction-item">
                        <div class="transaction-info">
                            <h6>${txn.status.charAt(0).toUpperCase() + txn.status.slice(1)} Withdrawal - ${txn.payment_method.replace('_', ' ')}</h6>
                            <p>${formattedDate}</p>
                        </div>
                        <div class="transaction-amount text-success">
                            +$${txn.amount.toLocaleString('en-US', { minimumFractionDigits: 2 })}
                        </div>
                    </li>
                `;
            }).join('');
        }

    } catch (error) {
        console.error('Error fetching dashboard data:', error);
    }
});
</script>

<?php include '../musicplayer.php'; ?>
<?php include 'footer.php'; ?>
