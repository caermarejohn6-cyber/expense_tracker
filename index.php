<?php
require_once 'includes/auth.php';
requireLogin();
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Expense Tracker</title>
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>

<header>
    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="10"/>
        <path d="M12 6v6l4 2"/>
    </svg>
    <h1>Expense Tracker</h1>
    <div class="header-right">
        <span>&#128075; <?= htmlspecialchars($user['full_name']) ?></span>
        <button class="btn btn-secondary btn-sm" onclick="logout()">Logout</button>
    </div>
</header>

<div class="container">

    <!-- Summary Cards -->
    <div class="summary-grid">
        <div class="card">
            <div class="label">Total Spent</div>
            <div class="value" id="total-amount">&#8369;0.00</div>
        </div>
        <div class="card">
            <div class="label">Total Records</div>
            <div class="value" id="total-count">0</div>
        </div>
        <div class="card">
            <div class="label">Average Expense</div>
            <div class="value" id="avg-amount">&#8369;0.00</div>
        </div>
    </div>

    <!-- Add / Edit Form -->
    <div class="panel">
        <h2 id="form-title">Add Expense</h2>
        <div id="alert" class="alert"></div>

        <form id="expense-form" autocomplete="off">
            <div class="form-grid">
                <div>
                    <label for="f-title">Expense Title *</label>
                    <input type="text" id="f-title" placeholder="e.g. Grocery Shopping" required />
                </div>
                <div>
                    <label for="f-category">Category *</label>
                    <select id="f-category" required>
                        <option value="">&#8212; Select Category &#8212;</option>
                        <option value="Food">Food</option>
                        <option value="Transport">Transport</option>
                        <option value="Utilities">Utilities</option>
                        <option value="Education">Education</option>
                        <option value="Entertainment">Entertainment</option>
                        <option value="Health">Health</option>
                        <option value="Clothing">Clothing</option>
                        <option value="Others">Others</option>
                    </select>
                </div>
                <div>
                    <label for="f-amount">Amount (&#8369;) *</label>
                    <input type="number" id="f-amount" placeholder="0.00" step="0.01" min="0.01" required />
                </div>
                <div>
                    <label for="f-date">Date *</label>
                    <input type="date" id="f-date" required />
                </div>
                <div class="full">
                    <label for="f-notes">Notes (optional)</label>
                    <textarea id="f-notes" placeholder="Any additional details..."></textarea>
                </div>
            </div>
            <div class="btn-row">
                <button type="submit" class="btn btn-primary">Save Expense</button>
                <button type="button" class="btn btn-secondary" id="btn-cancel" style="display:none">Cancel</button>
            </div>
        </form>
    </div>

    <!-- Category Breakdown -->
    <div class="panel">
        <h2>Spending by Category</h2>
        <div id="category-list" style="margin-top:12px">
            <p style="color:#9ca3af;font-size:.85rem">No data yet.</p>
        </div>
    </div>

    <!-- Expense Table -->
    <div class="panel">
        <h2>All Expenses</h2>
        <div class="table-wrapper" style="margin-top:12px">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Amount</th>
                        <th>Notes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="expense-body">
                    <tr><td colspan="6" class="empty">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="js/app.js"></script>

</body>
</html>
