// js/app.js
// Expense Tracker — Client-Side Logic

const API = 'api/expenses.php';
let editingId = null;

// ── DOM refs ──────────────────────────────────────────────────────────────────
const form       = document.getElementById('expense-form');
const formTitle  = document.getElementById('form-title');
const alertBox   = document.getElementById('alert');
const tbody      = document.getElementById('expense-body');
const totalAmt   = document.getElementById('total-amount');
const totalCount = document.getElementById('total-count');
const avgAmt     = document.getElementById('avg-amount');
const catList    = document.getElementById('category-list');
const btnCancel  = document.getElementById('btn-cancel');

// ── Init ──────────────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', loadAll);

form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const data = getFormData();
    if (editingId) {
        await apiCall('PUT', `${API}?id=${editingId}`, data);
        showAlert('Expense updated!', 'success');
    } else {
        await apiCall('POST', API, data);
        showAlert('Expense added!', 'success');
    }
    resetForm();
    loadAll();
});

btnCancel.addEventListener('click', resetForm);

// ── Load all ──────────────────────────────────────────────────────────────────
async function loadAll() {
    const res = await apiCall('GET', API);
    if (!res) return;
    renderTable(res.expenses);
    renderSummary(res.summary);
    renderCategories(res.categories);
}

// ── Render table ──────────────────────────────────────────────────────────────
function renderTable(expenses) {
    if (!expenses || expenses.length === 0) {
        tbody.innerHTML = `<tr><td colspan="6" class="empty">No expenses yet. Add one above!</td></tr>`;
        return;
    }
    tbody.innerHTML = expenses.map(e => `
        <tr>
            <td>${formatDate(e.expense_date)}</td>
            <td>${esc(e.title)}</td>
            <td><span class="badge">${esc(e.category)}</span></td>
            <td class="amount">&#8369;${formatMoney(e.amount)}</td>
            <td>${e.notes ? esc(e.notes) : '<span style="color:#9ca3af">&#8212;</span>'}</td>
            <td>
                <button class="btn btn-sm btn-secondary" onclick="startEdit(${e.id})">Edit</button>
                <button class="btn btn-sm btn-danger" onclick="deleteExpense(${e.id})" style="margin-left:4px">Delete</button>
            </td>
        </tr>
    `).join('');
}

// ── Render summary ────────────────────────────────────────────────────────────
function renderSummary(s) {
    if (!s) return;
    totalAmt.textContent   = '&#8369;' + formatMoney(s.total_amount);
    totalCount.textContent = s.total_count;
    avgAmt.textContent     = '&#8369;' + formatMoney(s.avg_amount);
}

// ── Render category bars ──────────────────────────────────────────────────────
function renderCategories(cats) {
    if (!cats || cats.length === 0) {
        catList.innerHTML = '<p style="color:#9ca3af;font-size:.85rem">No data yet.</p>';
        return;
    }
    const max = Math.max(...cats.map(c => parseFloat(c.total)));
    catList.innerHTML = cats.map(c => {
        const pct = ((parseFloat(c.total) / max) * 100).toFixed(0);
        return `
            <div style="margin-bottom:10px">
                <div style="display:flex;justify-content:space-between;font-size:.85rem;margin-bottom:3px">
                    <span>${esc(c.category)}</span>
                    <span style="font-weight:600">&#8369;${formatMoney(c.total)}</span>
                </div>
                <div style="background:#e5e7eb;border-radius:4px;height:6px">
                    <div style="background:#2563eb;width:${pct}%;height:6px;border-radius:4px"></div>
                </div>
            </div>`;
    }).join('');
}

// ── Edit ──────────────────────────────────────────────────────────────────────
async function startEdit(id) {
    const expense = await apiCall('GET', `${API}?id=${id}`);
    if (!expense) return;

    editingId = id;
    document.getElementById('f-title').value    = expense.title;
    document.getElementById('f-category').value = expense.category;
    document.getElementById('f-amount').value   = expense.amount;
    document.getElementById('f-date').value     = expense.expense_date;
    document.getElementById('f-notes').value    = expense.notes || '';
    formTitle.textContent   = 'Edit Expense';
    btnCancel.style.display = 'inline-block';
    form.scrollIntoView({ behavior: 'smooth' });
}

// ── Delete ────────────────────────────────────────────────────────────────────
async function deleteExpense(id) {
    if (!confirm('Delete this expense?')) return;
    await apiCall('DELETE', `${API}?id=${id}`);
    showAlert('Expense deleted.', 'success');
    loadAll();
}

// ── Helpers ───────────────────────────────────────────────────────────────────
function getFormData() {
    return {
        title:        document.getElementById('f-title').value.trim(),
        category:     document.getElementById('f-category').value,
        amount:       document.getElementById('f-amount').value,
        expense_date: document.getElementById('f-date').value,
        notes:        document.getElementById('f-notes').value.trim(),
    };
}

function resetForm() {
    editingId = null;
    form.reset();
    formTitle.textContent   = 'Add Expense';
    btnCancel.style.display = 'none';
}

function showAlert(msg, type) {
    alertBox.textContent = msg;
    alertBox.className   = `alert ${type}`;
    setTimeout(() => { alertBox.className = 'alert'; }, 3000);
}

async function apiCall(method, url, body = null) {
    try {
        const opts = { method, headers: { 'Content-Type': 'application/json' } };
        if (body) opts.body = JSON.stringify(body);
        const res  = await fetch(url, opts);
        const data = await res.json();
        if (data.error) { showAlert(data.error, 'error'); return null; }
        return data;
    } catch (err) {
        showAlert('Network error. Is the server running?', 'error');
        return null;
    }
}

function formatMoney(n) {
    return parseFloat(n).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function formatDate(d) {
    return new Date(d + 'T00:00:00').toLocaleDateString('en-PH', {
        year: 'numeric', month: 'short', day: 'numeric'
    });
}

function esc(s) {
    const d = document.createElement('div');
    d.textContent = s;
    return d.innerHTML;
}

async function logout() {
    await fetch('api/auth.php?action=logout', { method: 'POST' });
    window.location.href = 'login.php';
}
