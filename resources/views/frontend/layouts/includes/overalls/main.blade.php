<div class="page-body">
    <!-- Stats Cards -->
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-icon icon-blue">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <div class="stat-value">5,248</div>
                <div class="stat-label">Total Users</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon icon-green">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-content">
                <div class="stat-value">12,876</div>
                <div class="stat-label">Total Orders</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon icon-orange">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-content">
                <div class="stat-value">$86,405</div>
                <div class="stat-label">Total Revenue</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon icon-purple">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-content">
                <div class="stat-value">28.5%</div>
                <div class="stat-label">Conversion Rate</div>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <div x-data="{ activeTab: 'table' }">
        <div class="tabs">
            <div @click="activeTab = 'table'" :class="{ 'tab': true, 'active': activeTab === 'table' }">
                <i class="fas fa-table"></i> Data Table
            </div>
            <div @click="activeTab = 'form'" :class="{ 'tab': true, 'active': activeTab === 'form' }">
                <i class="fas fa-edit"></i> User Form
            </div>
        </div>

        <!-- Table Content -->
        <div x-show="activeTab === 'table'" class="tab-content active">
            <div class="card">
                <h3><i class="fas fa-table me-2"></i> User Management</h3>
                <p>Manage your users with this interactive table</p>

                <div class="table-container">
                    <table>
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Role</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>1</td>
                            <td>John Doe</td>
                            <td>john@example.com</td>
                            <td><span class="badge badge-primary">Active</span></td>
                            <td>Admin</td>
                            <td>
                                <button class="action-btn btn-view">View</button>
                                <button class="action-btn btn-edit">Edit</button>
                                <button class="action-btn btn-delete">Delete</button>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Jane Smith</td>
                            <td>jane@example.com</td>
                            <td><span class="badge badge-primary">Active</span></td>
                            <td>User</td>
                            <td>
                                <button class="action-btn btn-view">View</button>
                                <button class="action-btn btn-edit">Edit</button>
                                <button class="action-btn btn-delete">Delete</button>
                            </td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Robert Johnson</td>
                            <td>robert@example.com</td>
                            <td><span style="background-color: #6c757d; color: white; padding: 4px 8px; border-radius: 10px; font-size: 11px;">Inactive</span></td>
                            <td>Editor</td>
                            <td>
                                <button class="action-btn btn-view">View</button>
                                <button class="action-btn btn-edit">Edit</button>
                                <button class="action-btn btn-delete">Delete</button>
                            </td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>Sarah Williams</td>
                            <td>sarah@example.com</td>
                            <td><span class="badge badge-primary">Active</span></td>
                            <td>User</td>
                            <td>
                                <button class="action-btn btn-view">View</button>
                                <button class="action-btn btn-edit">Edit</button>
                                <button class="action-btn btn-delete">Delete</button>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Form Content -->
        <div x-show="activeTab === 'form'" class="tab-content active" x-cloak>
            <div class="card">
                <h3><i class="fas fa-user-plus me-2"></i> Add New User</h3>
                <p>Create a new user account with the form below</p>

                <form>
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-input" placeholder="Enter full name">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-input" placeholder="Enter email address">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Role</label>
                        <select class="form-select">
                            <option value="">Select a role</option>
                            <option value="admin">Administrator</option>
                            <option value="editor">Editor</option>
                            <option value="user">User</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save"></i> Create User
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="card">
        <h3><i class="fas fa-bell me-2"></i> Recent Activity</h3>
        <ul style="list-style: none;">
            <li style="padding: 10px 0; border-bottom: 1px solid #eee;">
                <i class="fas fa-check-circle" style="color: #34c759; margin-right: 10px;"></i>
                <span>Updated user profile settings</span>
                <span style="float: right; color: #6c757d; font-size: 12px;">2 min ago</span>
            </li>
            <li style="padding: 10px 0; border-bottom: 1px solid #eee;">
                <i class="fas fa-shopping-cart" style="color: #4a6cf7; margin-right: 10px;"></i>
                <span>New order #ORD-1234 placed</span>
                <span style="float: right; color: #6c757d; font-size: 12px;">15 min ago</span>
            </li>
            <li style="padding: 10px 0; border-bottom: 1px solid #eee;">
                <i class="fas fa-user-plus" style="color: #af52de; margin-right: 10px;"></i>
                <span>New customer registered</span>
                <span style="float: right; color: #6c757d; font-size: 12px;">1 hour ago</span>
            </li>
            <li style="padding: 10px 0;">
                <i class="fas fa-chart-line" style="color: #ff9500; margin-right: 10px;"></i>
                <span>Monthly report generated</span>
                <span style="float: right; color: #6c757d; font-size: 12px;">2 hours ago</span>
            </li>
        </ul>
    </div>
</div>
