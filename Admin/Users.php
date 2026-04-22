<?php
$page_title = "Users - Admin Panel";
include 'check_session.php';
include 'header.php';
include '../layout-start.php';
?>

<?php include 'sidebar.php'; ?>


<div class="main-content" id="mainContent">
    <?php include 'navbar.php'; ?>

    <!-- Users Content -->
    <div class="container-fluid py-4">
        <div class="px-3 px-md-4">
            <!-- Page Header -->
            <div
                class="mb-4 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                <div>
                    <h2 class="text-white fw-bold mb-1">
                        <span class="gradient-text">User Management</span>
                    </h2>
                    <p class="text-secondary mb-0">Manage and monitor all registered users on your platform.</p>
                </div>
                <div class="d-flex gap-2">

                    <button class="btn px-4 py-2 rounded-3 fw-semibold"
                        style="background: linear-gradient(135deg, #ff7a18, #ffb347); color: white; border: none;" onclick="window.location.href='add_user.php'">
                        <i class="fas fa-user-plus me-2"></i>Add User
                    </button>
                </div>
            </div>

           
            <!-- Filters and Search -->
            <div class="dashboard-card rounded-4 p-3 mb-4">
                <div class="row g-3 align-items-center">
                    <div class="col-md-4">
                        <div class="search-box-user">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchUser" placeholder="Search by name, email, or ID...">
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <select class="form-select custom-input" id="filterPlan">
                            <option value="">All Plans</option>
                            <option value="free">Free</option>
                            <option value="premium">Premium</option>
                            <option value="pro">Pro</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <select class="form-select custom-input" id="filterStatus">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <select class="form-select custom-input" id="sortBy">
                            <option value="recent">Recent</option>
                            <option value="name">Name A-Z</option>
                            <option value="activity">Most Active</option>
                            <option value="revenue">Top Revenue</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <div class="view-toggle-user">
                            <button class="view-btn active" id="viewCards">
                                <i class="fas fa-th"></i>
                            </button>
                            <button class="view-btn" id="viewTable">
                                <i class="fas fa-list"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Users Cards View (Default) -->
            <div class="users-cards-view" id="usersCardsContainer">
                <!-- Dynamic Content Load Here -->
            </div>

            <!-- Users Table View -->
            <div class="users-table-view" id="usersTableContainer" style="display: none;">
                <div class="table-container">
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Email</th>
                                <th>Plan</th>
                                <th>Status</th>
                                <th>Joined</th>
                                <th>Activity Placeholder</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody">
                             <!-- Dynamic Content Load Here -->
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4">
                <hr class="border-secondary">
            </div>


            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-4" id="paginationContainer">
                <p class="text-secondary mb-0" id="paginationInfo">Showing 0-0 of 0 users</p>
                <nav>
                    <ul class="pagination mb-0" id="paginationList">
                        <!-- Dynamic Pagination Here -->
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>



<script>
    const API_URL = 'http://localhost:5000/api/admin/users';
    let currentPage = 1;
    let currentLimit = 12;
    let currentView = 'cards'; // 'cards' or 'table'

    $(document).ready(function() {
        loadUsers();

        // Search Input
        $('#searchUser').on('input', debounce(function() {
            currentPage = 1;
            loadUsers();
        }, 500));

        // Filters
        $('#filterPlan, #filterStatus, #sortBy').on('change', function() {
            currentPage = 1;
            loadUsers();
        });

        // View Toggles
        $('#viewCards').on('click', function() {
            currentView = 'cards';
            $(this).addClass('active');
            $('#viewTable').removeClass('active');
            $('#usersCardsContainer').show();
            $('#usersTableContainer').hide();
            loadUsers();
        });

        $('#viewTable').on('click', function() {
            currentView = 'table';
            $(this).addClass('active');
            $('#viewCards').removeClass('active');
            $('#usersCardsContainer').hide();
            $('#usersTableContainer').show();
            loadUsers();
        });
    });

    function loadUsers() {
        const search = $('#searchUser').val();
        const plan = $('#filterPlan').val();
        const status = $('#filterStatus').val();
        const sort = $('#sortBy').val();

        $.ajax({
            url: API_URL,
            type: 'GET',
            data: {
                page: currentPage,
                limit: currentLimit,
                search: search,
                plan: plan,
                status: status,
                sort: sort
            },
            xhrFields: {
                withCredentials: true
            },
            success: function(response) {
                if (response.success) {
                    renderUsers(response.data);
                    renderPagination(response.pagination);
                }
            },
            error: function(err) {
                console.error('Error fetching users:', err);
                if (err.status === 401 || err.status === 403) {
                    // Redirect to login or show unauthorized message
                    alert('Unauthorized access. Please log in as Admin.');
                }
            }
        });
    }

    function renderUsers(users) {
        const cardsContainer = $('#usersCardsContainer');
        const tableBody = $('#usersTableBody');
        
        cardsContainer.empty();
        tableBody.empty();

        if (users.length === 0) {
            const noData = `<div class="col-12 text-center py-5"><h4 class="text-secondary">No users found</h4></div>`;
            cardsContainer.append(noData);
            tableBody.append(`<tr><td colspan="7" class="text-center py-5">No users found</td></tr>`);
            return;
        }

        users.forEach(user => {
            const dateJoined = new Date(user.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
            const avatar = user.profile_picture 
                ? `http://localhost:5000/images/profile_pictures/${user.profile_picture}` 
                : `https://ui-avatars.com/api/?name=${user.username}&background=random`;
            const planClass = user.subscription_plan.toLowerCase();
            const statusClass = user.is_active ? 'active' : 'inactive';
            const statusText = user.is_active ? 'Active' : 'Inactive';
            const listeningHours = parseFloat(user.listening_hours || 0).toFixed(1);

            // Card View
            const cardHtml = `
                <div class="user-card" data-plan="${planClass}" data-status="${statusClass}">
                    <div class="user-card-header">
                        <div class="user-avatar">
                            <img src="${avatar}" alt="User" onerror="this.src='https://ui-avatars.com/api/?name=${user.username}&background=random'">
                            <div class="user-status-badge ${statusClass}"></div>
                        </div>
                        <div class="user-plan-badge ${planClass}">
                            ${planClass === 'premium' ? '<i class="fas fa-crown me-1"></i>' : (planClass === 'pro' ? '<i class="fas fa-star me-1"></i>' : '')}
                            ${user.subscription_plan.charAt(0).toUpperCase() + user.subscription_plan.slice(1)}
                        </div>
                    </div>
                    <div class="user-card-body">
                        <h5 class="user-name">${user.username}</h5>
                        <p class="user-email">${user.email}</p>
                        <div class="user-meta">
                            <span><i class="fas fa-calendar me-1"></i>Joined ${dateJoined}</span>
                            <span><i class="fas fa-map-marker-alt me-1"></i>${user.city || 'N/A'}, ${user.country || 'N/A'}</span>
                        </div>
                        <div class="user-stats-row">
                            <div class="user-stat-item">
                                <div class="stat-value-small">${user.total_playlists || 0}</div>
                                <div class="stat-label-small">Playlists</div>
                            </div>
                            <div class="user-stat-item">
                                <div class="stat-value-small">${user.total_songs || 0}</div>
                                <div class="stat-label-small">Songs</div>
                            </div>
                            <div class="user-stat-item">
                                <div class="stat-value-small">${listeningHours}h</div>
                                <div class="stat-label-small">Listening</div>
                            </div>
                        </div>
                    </div>
                    <div class="user-card-footer">
                        <button class="btn-user-action" onclick="window.location.href='edit_user.php?id=${user.user_id}'">
                            <i class="fas fa-eye me-1"></i>Edit Profile
                        </button>
                        <div class="user-actions-dropdown">
                            <button class="btn-user-more" onclick="deleteUser(${user.user_id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
            cardsContainer.append(cardHtml);

            const tableRow = `
                <tr data-plan="${planClass}" data-status="${statusClass}">
                    <td>
                        <div class="table-user-info">
                            <img src="${avatar}" alt="User" class="table-avatar" onerror="this.src='https://ui-avatars.com/api/?name=${user.username}&background=random'">
                            <div>
                                <div class="table-user-name">${user.username}</div>
                                <div class="table-user-location">${user.city || 'N/A'}, ${user.country || 'N/A'}</div>
                            </div>
                        </div>
                    </td>
                    <td class="text-secondary">${user.email}</td>
                    <td><span class="plan-badge ${planClass}">${planClass === 'premium' ? '<i class="fas fa-crown me-1"></i>' : (planClass === 'pro' ? '<i class="fas fa-star me-1"></i>' : '')}${user.subscription_plan.charAt(0).toUpperCase() + user.subscription_plan.slice(1)}</span></td>
                    <td><span class="status-badge ${statusClass}">${statusText}</span></td>
                    <td class="text-secondary">${dateJoined}</td>
                    <td>
                        <div class="activity-bar">
                            <div class="activity-fill" style="width: ${Math.min((listeningHours / 100) * 100, 100)}%;"></div>
                        </div>
                        <small class="text-secondary">${listeningHours}h listening</small>
                    </td>
                    <td>
                        <div class="table-actions">
                            
                            <button class="table-action-btn" title="Edit" onclick="window.location.href='edit_user.php?id=${user.user_id}'">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="table-action-btn" title="More"  onclick="deleteUser(${user.user_id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
            tableBody.append(tableRow);
        });
    }

    function renderPagination(pagination) {
        const container = $('#paginationList');
        const info = $('#paginationInfo');
        
        container.empty();
        
        const start = (pagination.page - 1) * pagination.limit + 1;
        const end = Math.min(pagination.page * pagination.limit, pagination.total);
        info.text(`Showing ${start}-${end} of ${pagination.total} users`);

        // Prev
        container.append(`
            <li class="page-item ${pagination.page === 1 ? 'disabled' : ''}">
                <a class="page-link" href="javascript:void(0)" onclick="changePage(${pagination.page - 1})">
                    <i class="fas fa-chevron-left"></i>
                </a>
            </li>
        `);

        // Pages
        for (let i = 1; i <= pagination.totalPages; i++) {
            if (i === 1 || i === pagination.totalPages || (i >= pagination.page - 2 && i <= pagination.page + 2)) {
                container.append(`
                    <li class="page-item ${i === pagination.page ? 'active' : ''}">
                        <a class="page-link" href="javascript:void(0)" onclick="changePage(${i})">${i}</a>
                    </li>
                `);
            } else if (i === pagination.page - 3 || i === pagination.page + 3) {
                container.append(`<li class="page-item"><span class="page-link">...</span></li>`);
            }
        }

        // Next
        container.append(`
            <li class="page-item ${pagination.page === pagination.totalPages ? 'disabled' : ''}">
                <a class="page-link" href="javascript:void(0)" onclick="changePage(${pagination.page + 1})">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </li>
        `);
    }

    function changePage(page) {
        if (page < 1) return;
        currentPage = page;
        loadUsers();
    }

    function debounce(func, wait) {
        let timeout;
        return function() {
            const context = this, args = arguments;
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(context, args), wait);
        };
    }

    function deleteUser(userId){
          $.ajax({
            url: `http://localhost:5000/admin/users/${userId}`,
            type: 'DELETE',
            xhrFields: {
                withCredentials: true
            },
            success: function (response) {
                if (response.success) {
                    toast.success(response.message, 'Success');
                    loadUsers();
                } else {
                    toast.error('Failed to load user data.', 'Error');
                }
            },
            error: function (xhr) {
                const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Failed to load user data.';
                toast.error(msg, 'Error');
            }
        });
    }
</script>

<?php include '../musicplayer.php'; ?>
<?php include 'footer.php'; ?>

<P>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Sed numquam fugiat sunt magnam accusantium ipsum cumque, amet libero aliquam deleniti alias eveniet sint, veniam porro explicabo rerum harum, nemo asperiores qui ea nam? Quia libero temporibus hic! Eligendi quam quo ducimus unde rem libero eius minima hic rerum. Porro, voluptatum.</P>
