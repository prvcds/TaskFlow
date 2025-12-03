/**
 * TaskFlow - Main JavaScript Application
 * Handles all frontend interactions and API calls
 */

const API_BASE_URL = './api';

// State management
let currentFilter = 'all';
let editingTaskId = null;

// Initialize app when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    initializeApp();
});

/**
 * Initialize the application
 */
function initializeApp() {
    loadTasks();
    setupEventListeners();
}

/**
 * Setup all event listeners
 */
function setupEventListeners() {
    // Form submission
    const form = document.getElementById('task-form');
    form.addEventListener('submit', handleFormSubmit);
    
    // Cancel button
    document.getElementById('cancel-btn').addEventListener('click', resetForm);
    
    // Filter buttons
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            currentFilter = e.target.dataset.filter;
            updateFilterButtons();
            loadTasks();
        });
    });
}

/**
 * Update active filter button
 */
function updateFilterButtons() {
    document.querySelectorAll('.filter-btn').forEach(btn => {
        if (btn.dataset.filter === currentFilter) {
            btn.classList.add('active');
        } else {
            btn.classList.remove('active');
        }
    });
}

/**
 * Load tasks from API
 */
async function loadTasks() {
    const tasksList = document.getElementById('tasks-list');
    tasksList.innerHTML = '<div class="loading">Loading tasks...</div>';
    
    try {
        const response = await fetch(API_BASE_URL);
        const result = await response.json();
        
        if (result.success) {
            let tasks = result.data || [];
            
            // Apply filter
            if (currentFilter !== 'all') {
                tasks = tasks.filter(task => task.status === currentFilter);
            }
            
            displayTasks(tasks);
        } else {
            showError('Failed to load tasks: ' + result.message);
        }
    } catch (error) {
        console.error('Error loading tasks:', error);
        tasksList.innerHTML = '<div class="error">Failed to load tasks. Please try again.</div>';
    }
}

/**
 * Display tasks in the UI
 */
function displayTasks(tasks) {
    const tasksList = document.getElementById('tasks-list');
    
    if (tasks.length === 0) {
        tasksList.innerHTML = `
            <div class="empty-state">
                <h3>No tasks found</h3>
                <p>Create your first task to get started!</p>
            </div>
        `;
        return;
    }
    
    tasksList.innerHTML = tasks.map(task => createTaskCard(task)).join('');
    
    // Add event listeners to action buttons
    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const taskId = parseInt(e.target.closest('.task-card').dataset.taskId);
            editTask(taskId);
        });
    });
    
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const taskId = parseInt(e.target.closest('.task-card').dataset.taskId);
            deleteTask(taskId);
        });
    });
}

/**
 * Create HTML for a task card
 */
function createTaskCard(task) {
    const completedClass = task.status === 'completed' ? 'completed' : '';
    const dueDate = task.due_date ? new Date(task.due_date).toLocaleDateString() : '';
    const createdDate = new Date(task.created_at).toLocaleDateString();
    
    return `
        <div class="task-card ${completedClass}" data-task-id="${task.id}">
            <div class="task-header">
                <h3 class="task-title">${escapeHtml(task.title)}</h3>
                <div class="task-actions">
                    <button class="btn-edit">Edit</button>
                    <button class="btn-delete">Delete</button>
                </div>
            </div>
            ${task.description ? `<div class="task-description">${escapeHtml(task.description)}</div>` : ''}
            <div class="task-meta">
                <span class="task-badge badge-status ${task.status}">${formatStatus(task.status)}</span>
                <span class="task-badge badge-priority ${task.priority}">${formatPriority(task.priority)}</span>
                ${dueDate ? `<span class="task-date">Due: ${dueDate}</span>` : ''}
                <span class="task-date">Created: ${createdDate}</span>
            </div>
        </div>
    `;
}

/**
 * Handle form submission
 */
async function handleFormSubmit(e) {
    e.preventDefault();
    
    const formData = {
        title: document.getElementById('title').value.trim(),
        description: document.getElementById('description').value.trim(),
        status: document.getElementById('status').value,
        priority: document.getElementById('priority').value,
        due_date: document.getElementById('due_date').value || null
    };
    
    // Clear previous errors
    clearErrors();
    
    try {
        let response;
        if (editingTaskId) {
            // Update existing task
            response = await fetch(`${API_BASE_URL}?id=${editingTaskId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            });
        } else {
            // Create new task
            response = await fetch(API_BASE_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            });
        }
        
        const result = await response.json();
        
        if (result.success) {
            resetForm();
            loadTasks();
            showSuccess(editingTaskId ? 'Task updated successfully!' : 'Task created successfully!');
        } else {
            displayErrors(result.errors || {});
            showError(result.message || 'Failed to save task');
        }
    } catch (error) {
        console.error('Error saving task:', error);
        showError('Failed to save task. Please try again.');
    }
}

/**
 * Edit a task
 */
async function editTask(taskId) {
    try {
        const response = await fetch(`${API_BASE_URL}?id=${taskId}`);
        const result = await response.json();
        
        if (result.success) {
            const task = result.data;
            editingTaskId = task.id;
            
            // Populate form
            document.getElementById('task-id').value = task.id;
            document.getElementById('title').value = task.title;
            document.getElementById('description').value = task.description || '';
            document.getElementById('status').value = task.status;
            document.getElementById('priority').value = task.priority;
            document.getElementById('due_date').value = task.due_date || '';
            
            // Update UI
            document.getElementById('form-title').textContent = 'Edit Task';
            document.getElementById('submit-btn').textContent = 'Update Task';
            document.getElementById('cancel-btn').style.display = 'inline-block';
            
            // Scroll to form
            document.querySelector('.task-form-container').scrollIntoView({ behavior: 'smooth' });
        } else {
            showError('Failed to load task for editing');
        }
    } catch (error) {
        console.error('Error loading task:', error);
        showError('Failed to load task. Please try again.');
    }
}

/**
 * Delete a task
 */
async function deleteTask(taskId) {
    if (!confirm('Are you sure you want to delete this task?')) {
        return;
    }
    
    try {
        const response = await fetch(`${API_BASE_URL}?id=${taskId}`, {
            method: 'DELETE'
        });
        
        const result = await response.json();
        
        if (result.success) {
            loadTasks();
            showSuccess('Task deleted successfully!');
            
            // Reset form if editing this task
            if (editingTaskId === taskId) {
                resetForm();
            }
        } else {
            showError('Failed to delete task: ' + result.message);
        }
    } catch (error) {
        console.error('Error deleting task:', error);
        showError('Failed to delete task. Please try again.');
    }
}

/**
 * Reset form to create mode
 */
function resetForm() {
    editingTaskId = null;
    document.getElementById('task-form').reset();
    document.getElementById('task-id').value = '';
    document.getElementById('form-title').textContent = 'Create New Task';
    document.getElementById('submit-btn').textContent = 'Create Task';
    document.getElementById('cancel-btn').style.display = 'none';
    clearErrors();
}

/**
 * Display validation errors
 */
function displayErrors(errors) {
    for (const [field, message] of Object.entries(errors)) {
        const errorElement = document.getElementById(`${field}-error`);
        if (errorElement) {
            errorElement.textContent = message;
        }
    }
}

/**
 * Clear all error messages
 */
function clearErrors() {
    document.querySelectorAll('.error').forEach(el => {
        el.textContent = '';
    });
}

/**
 * Show success message
 */
function showSuccess(message) {
    // Simple alert for now - can be enhanced with a toast notification
    alert(message);
}

/**
 * Show error message
 */
function showError(message) {
    // Simple alert for now - can be enhanced with a toast notification
    alert('Error: ' + message);
}

/**
 * Format status for display
 */
function formatStatus(status) {
    const statusMap = {
        'pending': 'Pending',
        'in_progress': 'In Progress',
        'completed': 'Completed'
    };
    return statusMap[status] || status;
}

/**
 * Format priority for display
 */
function formatPriority(priority) {
    return priority.charAt(0).toUpperCase() + priority.slice(1);
}

/**
 * Escape HTML to prevent XSS
 */
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

